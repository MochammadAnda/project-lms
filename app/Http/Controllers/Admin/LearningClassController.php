<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LearningClass;
use App\Models\Program;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class LearningClassController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $classes = LearningClass::query()
            ->with('program.subject')
            ->withCount('students')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Classes/Index', [
            'classes' => $classes,
            'programs' => Program::query()->with('subject:id,name')->where('is_active', true)->orderBy('name')->get(),
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'program_id' => ['required', 'exists:programs,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:40', Rule::unique('classes', 'code')],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(['active', 'completed', 'inactive'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        LearningClass::query()->create($validated);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Kelas berhasil dibuat.']);

        return back();
    }

    public function show(LearningClass $learningClass): Response
    {
        $learningClass->load([
            'program.subject',
            'students' => fn ($q) => $q->orderBy('full_name'),
        ]);

        $enrolledIds = $learningClass->students->pluck('id');
        $availableStudents = Student::query()
            ->where('status', 'active')
            ->whereNotIn('id', $enrolledIds)
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'education_level', 'grade_level']);

        return Inertia::render('Admin/Classes/Show', [
            'learningClass' => $learningClass,
            'availableStudents' => $availableStudents,
        ]);
    }

    public function update(Request $request, LearningClass $learningClass): RedirectResponse
    {
        $validated = $request->validate([
            'program_id' => ['required', 'exists:programs,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:40', Rule::unique('classes', 'code')->ignore($learningClass->id)],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(['active', 'completed', 'inactive'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $learningClass->update($validated);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Data kelas berhasil diperbarui.']);

        return back();
    }

    public function attachStudent(Request $request, LearningClass $learningClass): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
        ]);

        $learningClass->students()->syncWithoutDetaching([
            $validated['student_id'] => [
                'joined_at' => now()->toDateString(),
                'status' => 'active',
            ],
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Siswa berhasil ditambahkan ke kelas.']);

        return back();
    }

    public function detachStudent(LearningClass $learningClass, Student $student): RedirectResponse
    {
        $learningClass->students()->detach($student->id);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Siswa dikeluarkan dari kelas.']);

        return back();
    }

    public function destroy(LearningClass $learningClass): RedirectResponse
    {
        $learningClass->update(['status' => 'inactive']);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Kelas berhasil dinonaktifkan.']);

        return to_route('admin.classes.index');
    }
}
