<?php

namespace App\Http\Controllers;

use App\Models\LearningMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MaterialDownloadController extends Controller
{
    public function __invoke(Request $request, LearningMaterial $material): StreamedResponse
    {
        $user = $request->user();

        if (! $user->isAdmin() && ! $user->isTutor()) {
            $student = $user->student;
            $isEnrolled = $student
                && $material->is_published
                && $student->classes()->where('classes.id', $material->class_id)->exists();

            if (! $isEnrolled) {
                abort(403, 'Anda tidak memiliki akses ke materi ini.');
            }
        }

        if (! $material->file_path || ! Storage::disk('local')->exists($material->file_path)) {
            abort(404, 'File materi tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $material->file_path,
            $material->file_name ?? basename($material->file_path),
        );
    }
}
