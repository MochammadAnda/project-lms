<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Submission;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProgressController extends Controller
{
    public function index(Request $request): Response
    {
        $student = $request->user()->student;

        if (! $student) {
            return Inertia::render('Student/Progress/Index', [
                'attendanceSummary' => [
                    'total' => 0,
                    'hadir' => 0,
                    'izin' => 0,
                    'sakit' => 0,
                    'alpha' => 0,
                    'rate' => null,
                ],
                'recentAttendances' => [],
                'gradedSubmissions' => [],
                'averageScore' => null,
            ]);
        }

        $attendances = Attendance::query()
            ->with(['meeting.learningClass.program.subject'])
            ->where('student_id', $student->id)
            ->latest('recorded_at')
            ->get();

        $total = $attendances->count();
        $hadir = $attendances->where('status', 'hadir')->count();
        $izin = $attendances->where('status', 'izin')->count();
        $sakit = $attendances->where('status', 'sakit')->count();
        $alpha = $attendances->where('status', 'alpha')->count();

        $submissions = Submission::query()
            ->with(['assignment.learningClass.program.subject'])
            ->where('student_id', $student->id)
            ->where('status', 'graded')
            ->latest('graded_at')
            ->get();

        $averageScore = $submissions->isNotEmpty()
            ? round((float) $submissions->avg('score'), 1)
            : null;

        return Inertia::render('Student/Progress/Index', [
            'attendanceSummary' => [
                'total' => $total,
                'hadir' => $hadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'alpha' => $alpha,
                'rate' => $total > 0 ? (int) round(($hadir / $total) * 100) : null,
            ],
            'recentAttendances' => $attendances->take(15)->map(fn (Attendance $a) => [
                'id' => $a->id,
                'status' => $a->status,
                'notes' => $a->notes,
                'meeting_date' => $a->meeting->meeting_date->toDateString(),
                'class_name' => $a->meeting->learningClass->name,
                'subject_name' => $a->meeting->learningClass->program->subject->name,
            ])->values(),
            'gradedSubmissions' => $submissions->map(fn (Submission $s) => [
                'id' => $s->id,
                'assignment_id' => $s->assignment_id,
                'assignment_title' => $s->assignment->title,
                'max_score' => $s->assignment->max_score,
                'score' => $s->score,
                'feedback' => $s->feedback,
                'graded_at' => $s->graded_at?->format('d M Y'),
                'class_name' => $s->assignment->learningClass->name,
                'subject_name' => $s->assignment->learningClass->program->subject->name,
            ])->values(),
            'averageScore' => $averageScore,
        ]);
    }
}
