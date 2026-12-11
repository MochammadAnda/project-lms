<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Meeting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class AttendanceController extends Controller
{
    public function index(): Response
    {
        $meetings = Meeting::query()
            ->with(['learningClass.program.subject'])
            ->withCount('attendances')
            ->where('status', '!=', 'cancelled')
            ->orderByDesc('meeting_date')
            ->orderBy('start_time')
            ->paginate(10);

        return Inertia::render('Admin/Attendances/Index', [
            'meetings' => $meetings,
        ]);
    }

    public function show(Meeting $meeting): Response
    {
        $meeting->load([
            'learningClass.program.subject',
            'learningClass.students' => fn ($q) => $q->orderBy('full_name'),
            'student:id,full_name,education_level,grade_level',
            'attendances',
        ]);

        $attendanceMap = $meeting->attendances->keyBy('student_id');
        $targetStudents = $meeting->student
            ? collect([$meeting->student])
            : $meeting->learningClass->students;

        $students = $targetStudents->map(function ($student) use ($attendanceMap) {
            $record = $attendanceMap->get($student->id);

            return [
                'student_id' => $student->id,
                'full_name' => $student->full_name,
                'education_level' => $student->education_level,
                'grade_level' => $student->grade_level,
                'status' => $record?->status ?? 'hadir',
                'notes' => $record?->notes ?? '',
            ];
        });

        return Inertia::render('Admin/Attendances/Show', [
            'meeting' => $meeting,
            'students' => $students,
        ]);
    }

    public function store(Request $request, Meeting $meeting): RedirectResponse
    {
        $validated = $request->validate([
            'records' => ['required', 'array'],
            'records.*.student_id' => ['required', 'exists:students,id'],
            'records.*.status' => ['required', Rule::in(['hadir', 'izin', 'sakit', 'alpha'])],
            'records.*.notes' => ['nullable', 'string', 'max:500'],
            'mark_completed' => ['boolean'],
        ]);

        DB::transaction(function () use ($validated, $meeting, $request) {
            foreach ($validated['records'] as $record) {
                Attendance::query()->updateOrCreate(
                    [
                        'meeting_id' => $meeting->id,
                        'student_id' => $record['student_id'],
                    ],
                    [
                        'status' => $record['status'],
                        'notes' => $record['notes'] ?? null,
                        'recorded_at' => now(),
                        'recorded_by' => $request->user()->id,
                    ],
                );
            }

            if (! empty($validated['mark_completed'])) {
                $meeting->update(['status' => 'completed']);
            }
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Presensi pertemuan berhasil disimpan.']);

        return to_route('admin.attendances.index');
    }
}
