<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProgramController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $subjectId = $request->query('subject_id', '');

        $programs = Program::query()
            ->with('subject:id,name')
            ->withCount('classes')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($subjectId !== '', fn ($q) => $q->where('subject_id', $subjectId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Programs/Index', [
            'programs' => $programs,
            'subjects' => Subject::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'filters' => [
                'search' => $search,
                'subject_id' => (string) $subjectId,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'name' => ['required', 'string', 'max:255'],
            'education_level' => ['required', Rule::in(['SD', 'SMP', 'SMA', 'Lainnya'])],
            'grade_level' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
            'learning_target' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        Program::query()->create([
            ...$validated,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Program belajar berhasil ditambahkan.']);

        return back();
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'name' => ['required', 'string', 'max:255'],
            'education_level' => ['required', Rule::in(['SD', 'SMP', 'SMA', 'Lainnya'])],
            'grade_level' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
            'learning_target' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        $program->update($validated);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Program belajar berhasil diperbarui.']);

        return back();
    }

    public function destroy(Program $program): RedirectResponse
    {
        if ($program->classes()->exists()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Program tidak dapat dihapus karena sudah memiliki kelas.']);

            return back();
        }

        $program->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Program belajar berhasil dihapus.']);

        return back();
    }
}
