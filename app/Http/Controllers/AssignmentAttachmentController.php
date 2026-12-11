<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssignmentAttachmentController extends Controller
{
    public function __invoke(Request $request, Assignment $assignment): StreamedResponse
    {
        $user = $request->user();

        if (! $user->isAdmin() && ! $user->isTutor()) {
            $student = $user->student;
            $isAllowed = $student
                && $assignment->status !== 'draft'
                && $student->classes()->where('classes.id', $assignment->class_id)->exists();

            if (! $isAllowed) {
                abort(403, 'Anda tidak memiliki akses ke lampiran tugas ini.');
            }
        }

        if (! $assignment->attachment_path || ! Storage::disk('local')->exists($assignment->attachment_path)) {
            abort(404, 'File lampiran tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $assignment->attachment_path,
            $assignment->attachment_name ?? basename($assignment->attachment_path),
        );
    }
}
