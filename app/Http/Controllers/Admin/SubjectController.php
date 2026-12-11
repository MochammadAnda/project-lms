<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class SubjectController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));

        $subjects = Subject::query()
            ->withCount('programs')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Subjects/Index', [
            'subjects' => $subjects,
            'filters' => ['search' => $search],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30', Rule::unique('subjects', 'code')],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        Subject::query()->create([
            'name' => $validated['name'],
            'code' => $validated['code'] ?: null,
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Mata pelajaran berhasil ditambahkan.']);

        return back();
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30', Rule::unique('subjects', 'code')->ignore($subject->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        $subject->update([
            'name' => $validated['name'],
            'code' => $validated['code'] ?: null,
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Mata pelajaran berhasil diperbarui.']);

        return back();
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        if ($subject->programs()->exists()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Mata pelajaran tidak dapat dihapus karena masih digunakan oleh program.']);

            return back();
        }

        $subject->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Mata pelajaran berhasil dihapus.']);

        return back();
    }
}
