<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LearningClass;
use App\Models\Meeting;
use App\Services\MeetingScheduleService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class MeetingController extends Controller
{
    public function __construct(private readonly MeetingScheduleService $scheduleService) {}

    public function index(Request $request): Response
    {
        $classId = $request->query('class_id', '');
        $status = (string) $request->query('status', '');
        $date = (string) $request->query('date', '');

        $meetings = Meeting::query()
            ->with(['learningClass.program.subject', 'student:id,full_name', 'tutor:id,name'])
            ->withCount('attendances')
            ->when($classId !== '', fn ($q) => $q->where('class_id', $classId))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($date !== '', fn ($q) => $q->whereDate('meeting_date', $date))
            ->orderByDesc('meeting_date')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        $classes = LearningClass::query()
            ->with(['students' => fn ($q) => $q->orderBy('full_name')->select('students.id', 'students.full_name')])
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return Inertia::render('Admin/Meetings/Index', [
            'meetings' => $meetings,
            'classes' => $classes,
            'filters' => [
                'class_id' => (string) $classId,
                'status' => $status,
                'date' => $date,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'student_id' => ['nullable', 'exists:students,id'],
            'meeting_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'method' => ['required', Rule::in(['online', 'offline'])],
            'location_or_link' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['scheduled', 'completed', 'cancelled', 'rescheduled'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $tutorId = $request->user()->id;
        $studentId = ! empty($validated['student_id']) ? (int) $validated['student_id'] : null;

        if ($validated['status'] !== 'cancelled') {
            $this->scheduleService->ensureNoConflict(
                (int) $validated['class_id'],
                $tutorId,
                $validated['meeting_date'],
                $validated['start_time'],
                $validated['end_time'],
                null,
                $studentId,
            );
        }

        Meeting::query()->create([
            ...$validated,
            'student_id' => $studentId,
            'tutor_id' => $tutorId,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Jadwal pertemuan berhasil ditambahkan.']);

        return back();
    }

    public function storeBatch(Request $request): RedirectResponse
    {
        $mode = (string) $request->input('mode', 'weekly');

        if ($mode === 'custom') {
            $validated = $request->validate([
                'class_id' => ['required', 'exists:classes,id'],
                'student_id' => ['nullable', 'exists:students,id'],
                'mode' => ['required', Rule::in(['weekly', 'custom'])],
                'custom_slots' => ['required', 'array', 'min:1', 'max:30'],
                'custom_slots.*.meeting_date' => ['required', 'date'],
                'custom_slots.*.start_time' => ['required', 'date_format:H:i'],
                'custom_slots.*.end_time' => ['required', 'date_format:H:i', 'after:custom_slots.*.start_time'],
                'method' => ['required', Rule::in(['online', 'offline'])],
                'location_or_link' => ['nullable', 'string', 'max:255'],
            ]);

            $slots = $validated['custom_slots'];
        } else {
            $validated = $request->validate([
                'class_id' => ['required', 'exists:classes,id'],
                'student_id' => ['nullable', 'exists:students,id'],
                'start_date' => ['required', 'date'],
                'total_meetings' => ['required', 'integer', 'min:1', 'max:30'],
                'day_schedules' => ['required', 'array', 'min:1'],
                'day_schedules.*.day' => ['required', 'integer', 'between:1,7'],
                'day_schedules.*.start_time' => ['required', 'date_format:H:i'],
                'day_schedules.*.end_time' => ['required', 'date_format:H:i', 'after:day_schedules.*.start_time'],
                'method' => ['required', Rule::in(['online', 'offline'])],
                'location_or_link' => ['nullable', 'string', 'max:255'],
            ]);

            $dayMap = collect($validated['day_schedules'])->keyBy(fn ($item) => (int) $item['day']);
            $cursor = Carbon::parse($validated['start_date']);
            $slots = [];

            while (count($slots) < (int) $validated['total_meetings']) {
                $schedule = $dayMap->get($cursor->dayOfWeekIso);
                if ($schedule) {
                    $slots[] = [
                        'meeting_date' => $cursor->toDateString(),
                        'start_time' => $schedule['start_time'],
                        'end_time' => $schedule['end_time'],
                    ];
                }
                $cursor->addDay();
            }
        }

        $tutorId = $request->user()->id;
        $studentId = ! empty($validated['student_id']) ? (int) $validated['student_id'] : null;

        DB::transaction(function () use ($slots, $validated, $tutorId, $studentId) {
            foreach ($slots as $slot) {
                $this->scheduleService->ensureNoConflict(
                    (int) $validated['class_id'],
                    $tutorId,
                    $slot['meeting_date'],
                    $slot['start_time'],
                    $slot['end_time'],
                    null,
                    $studentId,
                );

                Meeting::query()->create([
                    'class_id' => $validated['class_id'],
                    'student_id' => $studentId,
                    'tutor_id' => $tutorId,
                    'meeting_date' => $slot['meeting_date'],
                    'start_time' => $slot['start_time'],
                    'end_time' => $slot['end_time'],
                    'method' => $validated['method'],
                    'location_or_link' => $validated['location_or_link'] ?? null,
                    'status' => 'scheduled',
                ]);
            }
        });

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => count($slots).' jadwal pertemuan berhasil dibuat.',
        ]);

        return back();
    }

    public function update(Request $request, Meeting $meeting): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'student_id' => ['nullable', 'exists:students,id'],
            'meeting_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'method' => ['required', Rule::in(['online', 'offline'])],
            'location_or_link' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['scheduled', 'completed', 'cancelled', 'rescheduled'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $studentId = ! empty($validated['student_id']) ? (int) $validated['student_id'] : null;

        if ($validated['status'] !== 'cancelled') {
            $this->scheduleService->ensureNoConflict(
                (int) $validated['class_id'],
                $meeting->tutor_id ?? $request->user()->id,
                $validated['meeting_date'],
                $validated['start_time'],
                $validated['end_time'],
                $meeting->id,
                $studentId,
            );
        }

        $meeting->update([
            ...$validated,
            'student_id' => $studentId,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Jadwal pertemuan berhasil diperbarui.']);

        return back();
    }

    public function destroy(Meeting $meeting): RedirectResponse
    {
        $meeting->update(['status' => 'cancelled']);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Pertemuan berhasil dibatalkan.']);

        return back();
    }
}
