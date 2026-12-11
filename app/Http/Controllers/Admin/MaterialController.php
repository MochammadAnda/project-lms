<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\LearningClass;
use App\Models\LearningMaterial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class MaterialController extends Controller
{
    public function index(Request $request): Response
    {
        $classId = $request->query('class_id', '');

        $materials = LearningMaterial::query()
            ->with(['learningClass:id,name,code', 'chapter:id,title'])
            ->when($classId !== '', fn ($q) => $q->where('class_id', $classId))
            ->orderBy('sort_order')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Materials/Index', [
            'materials' => $materials,
            'classes' => LearningClass::query()->where('status', 'active')->orderBy('name')->get(['id', 'name', 'code']),
            'chapters' => Chapter::query()->orderBy('sort_order')->get(['id', 'class_id', 'title']),
            'filters' => ['class_id' => (string) $classId],
        ]);
    }

    public function storeChapter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'title' => ['required', 'string', 'max:255'],
            'sort_order' => ['integer', 'min:0'],
        ]);

        Chapter::query()->create($validated);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Bab/topik berhasil ditambahkan.']);

        return back();
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'chapter_id' => ['nullable', 'exists:chapters,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', Rule::in(['file', 'video_link', 'external_link', 'text'])],
            'file' => [
                'nullable',
                'required_if:type,file',
                'file',
                'max:10240',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,webp',
            ],
            'external_url' => ['nullable', 'required_if:type,video_link,external_link', 'url', 'max:500'],
            'content' => ['nullable', 'required_if:type,text', 'string'],
            'sort_order' => ['integer', 'min:0'],
            'is_published' => ['boolean'],
        ]);

        $filePath = null;
        $fileName = null;
        $fileSize = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('materials', 'local');
            $fileName = $file->getClientOriginalName();
            $fileSize = $file->getSize();
        }

        LearningMaterial::query()->create([
            'class_id' => $validated['class_id'],
            'chapter_id' => ! empty($validated['chapter_id']) ? $validated['chapter_id'] : null,
            'created_by' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'],
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_size' => $fileSize,
            'external_url' => $validated['external_url'] ?? null,
            'content' => $validated['content'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_published' => $validated['is_published'] ?? true,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Materi pembelajaran berhasil ditambahkan.']);

        return back();
    }

    public function togglePublish(LearningMaterial $material): RedirectResponse
    {
        $material->update([
            'is_published' => ! $material->is_published,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Status publikasi materi diperbarui.']);

        return back();
    }

    public function destroy(LearningMaterial $material): RedirectResponse
    {
        if ($material->file_path && Storage::disk('local')->exists($material->file_path)) {
            Storage::disk('local')->delete($material->file_path);
        }

        $material->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Materi berhasil dihapus.']);

        return back();
    }
}
