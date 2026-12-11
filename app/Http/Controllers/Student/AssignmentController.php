<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AssignmentController extends Controller
{
    public function index(Request $request): Response
    {
        $student = $request->user()->student;
        $classIds = $student ? $student->classes()->pluck('classes.id') : collect();

        $assignments = Assignment::query()
            ->with([
                'learningClass:id,name,code',
                'submissions' => fn ($q) => $q->where('student_id', $student?->id ?? 0),
            ])
            ->whereIn('class_id', $classIds)
            ->where('status', '!=', 'draft')
            ->latest()
            ->paginate(10);

        return Inertia::render('Student/Assignments/Index', [
            'assignments' => $assignments,
        ]);
    }

    public function show(Request $request, Assignment $assignment): Response
    {
        $student = $request->user()->student;

        if (! $student || $assignment->status === 'draft' || ! $student->classes()->where('classes.id', $assignment->class_id)->exists()) {
            abort(403, 'Anda tidak memiliki akses ke tugas ini.');
        }

        $assignment->load('learningClass.program.subject');
        $submission = Submission::query()
            ->where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        return Inertia::render('Student/Assignments/Show', [
            'assignment' => $assignment,
            'submission' => $submission,
        ]);
    }

    public function submit(Request $request, Assignment $assignment): RedirectResponse
    {
        $student = $request->user()->student;

        if (! $student || $assignment->status === 'draft' || ! $student->classes()->where('classes.id', $assignment->class_id)->exists()) {
            abort(403, 'Anda tidak memiliki akses ke tugas ini.');
        }

        if ($assignment->status === 'closed') {
            throw ValidationException::withMessages([
                'answer_text' => 'Tugas ini sudah ditutup dan tidak menerima pengumpulan.',
            ]);
        }

        if ($assignment->due_at && now()->greaterThan($assignment->due_at)) {
            throw ValidationException::withMessages([
                'answer_text' => 'Tenggat waktu pengumpulan tugas telah lewat.',
            ]);
        }

        $validated = $request->validate([
            'answer_text' => ['nullable', 'string', 'max:10000'],
            'file' => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,jpg,jpeg,png,zip'],
        ]);

        if (empty($validated['answer_text']) && ! $request->hasFile('file')) {
            throw ValidationException::withMessages([
                'answer_text' => 'Isi jawaban teks atau unggah file jawaban.',
            ]);
        }

        $existing = Submission::query()
            ->where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        $filePath = $existing?->file_path;
        $fileName = $existing?->file_name;

        if ($request->hasFile('file')) {
            if ($filePath && Storage::disk('local')->exists($filePath)) {
                Storage::disk('local')->delete($filePath);
            }
            $file = $request->file('file');
            $filePath = $file->store('submissions', 'local');
            $fileName = $file->getClientOriginalName();
        }

        Submission::query()->updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'student_id' => $student->id,
            ],
            [
                'answer_text' => $validated['answer_text'] ?? $existing?->answer_text,
                'file_path' => $filePath,
                'file_name' => $fileName,
                'submitted_at' => now(),
                'status' => 'submitted',
            ],
        );

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Tugas berhasil dikumpulkan.']);

        return back();
    }
}
