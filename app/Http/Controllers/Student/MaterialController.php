<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LearningMaterial;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MaterialController extends Controller
{
    public function index(Request $request): Response
    {
        $student = $request->user()->student;
        $classIds = $student ? $student->classes()->pluck('classes.id') : collect();

        $materials = LearningMaterial::query()
            ->with(['learningClass:id,name,code', 'chapter:id,title'])
            ->whereIn('class_id', $classIds)
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->latest()
            ->paginate(12);

        return Inertia::render('Student/Materials/Index', [
            'materials' => $materials,
        ]);
    }
}
