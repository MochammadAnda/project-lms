<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LearningClass;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ClassController extends Controller
{
    public function index(Request $request): Response
    {
        $student = $request->user()->student;

        $classes = $student
            ? $student->classes()->with('program.subject')->withCount('students')->get()
            : collect();

        return Inertia::render('Student/Classes/Index', [
            'classes' => $classes,
        ]);
    }

    public function show(Request $request, LearningClass $learningClass): Response
    {
        $student = $request->user()->student;

        if (! $student || ! $learningClass->students()->where('students.id', $student->id)->exists()) {
            abort(403, 'Anda tidak terdaftar pada kelas ini.');
        }

        $learningClass->load(['program.subject']);

        return Inertia::render('Student/Classes/Show', [
            'learningClass' => $learningClass,
        ]);
    }
}
