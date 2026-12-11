<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MeetingController extends Controller
{
    public function index(Request $request): Response
    {
        $student = $request->user()->student;
        $classIds = $student ? $student->classes()->pluck('classes.id') : collect();

        $meetings = Meeting::query()
            ->with([
                'learningClass.program.subject',
                'attendances' => fn ($q) => $q->where('student_id', $student?->id ?? 0),
            ])
            ->whereIn('class_id', $classIds)
            ->where(function ($q) use ($student) {
                $q->whereNull('student_id')
                    ->when($student !== null, fn ($sq) => $sq->orWhere('student_id', $student->id));
            })
            ->orderByDesc('meeting_date')
            ->orderBy('start_time')
            ->paginate(10);

        return Inertia::render('Student/Meetings/Index', [
            'meetings' => $meetings,
        ]);
    }
}
