<?php

namespace App\Services;

use App\Models\LearningClass;
use App\Models\Meeting;
use Illuminate\Validation\ValidationException;

class MeetingScheduleService
{
    /**
     * Validate that a meeting does not overlap with existing meetings for the tutor or target student(s).
     *
     * @throws ValidationException
     */
    public function ensureNoConflict(
        int $classId,
        ?int $tutorId,
        string $meetingDate,
        string $startTime,
        string $endTime,
        ?int $ignoreMeetingId = null,
        ?int $studentId = null,
    ): void {
        if ($tutorId !== null) {
            $tutorConflict = Meeting::query()
                ->where('tutor_id', $tutorId)
                ->whereDate('meeting_date', $meetingDate)
                ->where('status', '!=', 'cancelled')
                ->when($ignoreMeetingId !== null, fn ($q) => $q->where('id', '!=', $ignoreMeetingId))
                ->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime)
                ->with('learningClass:id,name')
                ->first();

            if ($tutorConflict) {
                throw ValidationException::withMessages([
                    'start_time' => "Bentrok jadwal tutor pada {$meetingDate} dengan kelas \"{$tutorConflict->learningClass->name}\" ({$tutorConflict->start_time} - {$tutorConflict->end_time}).",
                ]);
            }
        }

        $targetStudentIds = $studentId !== null
            ? collect([$studentId])
            : LearningClass::query()->findOrFail($classId)->students()->pluck('students.id');

        if ($targetStudentIds->isNotEmpty()) {
            $studentConflict = Meeting::query()
                ->whereDate('meeting_date', $meetingDate)
                ->where('status', '!=', 'cancelled')
                ->when($ignoreMeetingId !== null, fn ($q) => $q->where('id', '!=', $ignoreMeetingId))
                ->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime)
                ->where(function ($query) use ($targetStudentIds) {
                    $query->whereIn('student_id', $targetStudentIds)
                        ->orWhere(function ($q) use ($targetStudentIds) {
                            $q->whereNull('student_id')
                                ->whereHas('learningClass.students', fn ($sq) => $sq->whereIn('students.id', $targetStudentIds));
                        });
                })
                ->with('learningClass:id,name')
                ->first();

            if ($studentConflict) {
                throw ValidationException::withMessages([
                    'start_time' => "Bentrok jadwal siswa pada {$meetingDate} dengan kelas \"{$studentConflict->learningClass->name}\" ({$studentConflict->start_time} - {$studentConflict->end_time}).",
                ]);
            }
        }
    }
}
