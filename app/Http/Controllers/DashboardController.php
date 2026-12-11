<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\LearningClass;
use App\Models\LearningMaterial;
use App\Models\Meeting;
use App\Models\Student;
use App\Models\Submission;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        if ($user->isAdmin() || $user->isTutor()) {
            $todayMeetings = Meeting::query()
                ->with('learningClass.program.subject')
                ->whereDate('meeting_date', now()->toDateString())
                ->where('status', '!=', 'cancelled')
                ->orderBy('start_time')
                ->get()
                ->map(fn (Meeting $m) => [
                    'id' => $m->id,
                    'class_name' => $m->learningClass->name,
                    'subject_name' => $m->learningClass->program->subject->name,
                    'meeting_date' => $m->meeting_date->toDateString(),
                    'start_time' => substr($m->start_time, 0, 5),
                    'end_time' => substr($m->end_time, 0, 5),
                    'method' => $m->method,
                    'status' => $m->status,
                ]);

            return Inertia::render('Dashboard', [
                'role' => $user->role->value,
                'adminStats' => [
                    'activeStudents' => Student::query()->where('status', 'active')->count(),
                    'activeClasses' => LearningClass::query()->where('status', 'active')->count(),
                    'unrecordedMeetings' => Meeting::query()
                        ->where('status', '!=', 'cancelled')
                        ->whereDate('meeting_date', '<=', now()->toDateString())
                        ->whereDoesntHave('attendances')
                        ->count(),
                    'ungradedSubmissions' => Submission::query()->where('status', '!=', 'graded')->count(),
                ],
                'todayMeetings' => $todayMeetings,
            ]);
        }

        $student = $user->student;
        $enrolledClasses = $student
            ? $student->classes()->with('program.subject')->where('classes.status', 'active')->get()
            : collect();
        $classIds = $enrolledClasses->pluck('id');

        $upcomingMeetings = Meeting::query()
            ->with('learningClass.program.subject')
            ->whereIn('class_id', $classIds)
            ->where(function ($q) use ($student) {
                $q->whereNull('student_id')
                    ->when($student !== null, fn ($sq) => $sq->orWhere('student_id', $student->id));
            })
            ->whereDate('meeting_date', '>=', now()->toDateString())
            ->where('status', '!=', 'cancelled')
            ->orderBy('meeting_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get()
            ->map(fn (Meeting $m) => [
                'id' => $m->id,
                'class_name' => $m->learningClass->name,
                'subject_name' => $m->learningClass->program->subject->name,
                'meeting_date' => $m->meeting_date->toDateString(),
                'start_time' => substr($m->start_time, 0, 5),
                'end_time' => substr($m->end_time, 0, 5),
                'method' => $m->method,
                'status' => $m->status,
            ]);

        $activeAssignments = Assignment::query()
            ->with('learningClass:id,name')
            ->whereIn('class_id', $classIds)
            ->where('status', 'published')
            ->whereDoesntHave('submissions', fn ($q) => $q->where('student_id', $student?->id ?? 0))
            ->orderBy('due_at')
            ->limit(5)
            ->get()
            ->map(fn (Assignment $a) => [
                'id' => $a->id,
                'title' => $a->title,
                'class_name' => $a->learningClass->name,
                'due_at' => $a->due_at?->format('d M Y H:i'),
            ]);

        $recentGrades = Submission::query()
            ->with('assignment:id,title')
            ->where('student_id', $student?->id ?? 0)
            ->where('status', 'graded')
            ->latest('graded_at')
            ->limit(5)
            ->get()
            ->map(fn (Submission $s) => [
                'id' => $s->id,
                'title' => $s->assignment->title,
                'score' => $s->score,
                'feedback' => $s->feedback,
            ]);

        $totalAttendances = $student ? Attendance::query()->where('student_id', $student->id)->count() : 0;
        $presentAttendances = $student
            ? Attendance::query()->where('student_id', $student->id)->where('status', 'hadir')->count()
            : 0;
        $attendanceRate = $totalAttendances > 0 ? (int) round(($presentAttendances / $totalAttendances) * 100) : null;

        $avgScore = $student
            ? Submission::query()->where('student_id', $student->id)->where('status', 'graded')->avg('score')
            : null;

        $recentMaterials = LearningMaterial::query()
            ->with('learningClass:id,name')
            ->whereIn('class_id', $classIds)
            ->where('is_published', true)
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (LearningMaterial $m) => [
                'id' => $m->id,
                'title' => $m->title,
                'class_name' => $m->learningClass->name,
                'type' => $m->type,
            ]);

        return Inertia::render('Dashboard', [
            'role' => $user->role->value,
            'studentProfile' => $student ? [
                'id' => $student->id,
                'full_name' => $student->full_name,
                'education_level' => $student->education_level,
                'grade_level' => $student->grade_level,
            ] : null,
            'studentStats' => [
                'enrolledClasses' => $enrolledClasses->count(),
                'activeAssignments' => $activeAssignments->count(),
                'attendanceRate' => $attendanceRate,
                'averageScore' => $avgScore !== null ? round((float) $avgScore, 1) : null,
            ],
            'upcomingMeetings' => $upcomingMeetings,
            'enrolledClasses' => $enrolledClasses->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'program_name' => $c->program->name,
                'subject_name' => $c->program->subject->name,
            ]),
            'recentMaterials' => $recentMaterials,
            'activeAssignments' => $activeAssignments,
            'recentGrades' => $recentGrades,
        ]);
    }
}
