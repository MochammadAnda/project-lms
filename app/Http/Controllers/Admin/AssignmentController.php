<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\LearningClass;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssignmentController extends Controller
{
    public function index(Request $request): Response
    {
        $classId = $request->query('class_id', '');

        $assignments = Assignment::query()
            ->with(['learningClass:id,name,code'])
            ->withCount('submissions')
            ->when($classId !== '', fn ($q) => $q->where('class_id', $classId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Assignments/Index', [
            'assignments' => $assignments,
            'classes' => LearningClass::query()->where('status', 'active')->orderBy('name')->get(['id', 'name', 'code']),
            'filters' => ['class_id' => (string) $classId],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['nullable', 'string'],
            'due_at' => ['nullable', 'date'],
            'max_score' => ['required', 'integer', 'min:1', 'max:1000'],
            'status' => ['required', Rule::in(['draft', 'published', 'closed'])],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png'],
        ]);

        $attachmentPath = null;
        $attachmentName = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('assignments', 'local');
            $attachmentName = $file->getClientOriginalName();
        }

        Assignment::query()->create([
            'class_id' => $validated['class_id'],
            'created_by' => $request->user()->id,
            'title' => $validated['title'],
            'instructions' => $validated['instructions'] ?? null,
            'due_at' => ! empty($validated['due_at']) ? $validated['due_at'] : null,
            'max_score' => $validated['max_score'],
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'status' => $validated['status'],
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Tugas berhasil dibuat.']);

        return back();
    }

    public function show(Assignment $assignment): Response
    {
        $assignment->load([
            'learningClass.program.subject',
            'submissions.student:id,full_name,education_level,grade_level',
        ]);

        return Inertia::render('Admin/Assignments/Show', [
            'assignment' => $assignment,
        ]);
    }

    public function grade(Request $request, Submission $submission): RedirectResponse
    {
        $maxScore = $submission->assignment->max_score;

        $validated = $request->validate([
            'score' => ['required', 'numeric', 'min:0', "max:{$maxScore}"],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ]);

        $submission->update([
            'score' => $validated['score'],
            'feedback' => $validated['feedback'] ?? null,
            'status' => 'graded',
            'graded_by' => $request->user()->id,
            'graded_at' => now(),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Nilai dan feedback berhasil disimpan.']);

        return back();
    }

    public function downloadSubmission(Submission $submission): StreamedResponse
    {
        if (! $submission->file_path || ! Storage::disk('local')->exists($submission->file_path)) {
            abort(404, 'File pengumpulan tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $submission->file_path,
            $submission->file_name ?? basename($submission->file_path),
        );
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        if ($assignment->attachment_path && Storage::disk('local')->exists($assignment->attachment_path)) {
            Storage::disk('local')->delete($assignment->attachment_path);
        }

        $assignment->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Tugas berhasil dihapus.']);

        return to_route('admin.assignments.index');
    }
}
