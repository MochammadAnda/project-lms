<?php

use App\Models\Assignment;
use App\Models\LearningClass;
use App\Models\LearningMaterial;
use App\Models\Meeting;
use App\Models\Program;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('student cannot access admin routes and inactive user is logged out', function () {
    $studentUser = User::factory()->student()->create();
    $this->actingAs($studentUser)
        ->get(route('admin.students.index'))
        ->assertForbidden();

    $inactiveUser = User::factory()->student()->inactive()->create();
    $this->actingAs($inactiveUser)
        ->get(route('dashboard'))
        ->assertRedirect(route('login'));
});

test('admin can create student with guardian and login account', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.students.store'), [
        'full_name' => 'Andi Wijaya',
        'email' => 'andi@example.com',
        'phone' => '081234567899',
        'education_level' => 'SMA',
        'grade_level' => '11',
        'status' => 'active',
        'create_account' => true,
        'account_password' => 'secret123',
        'guardian_name' => 'Bapak Wijaya',
        'guardian_phone' => '081299988877',
        'guardian_relationship' => 'Ayah',
    ]);

    $response->assertRedirect(route('admin.students.index'));
    $this->assertDatabaseHas('students', ['full_name' => 'Andi Wijaya']);
    $this->assertDatabaseHas('users', ['email' => 'andi@example.com', 'role' => 'student']);
    $this->assertDatabaseHas('guardians', ['phone' => '081299988877']);
});

test('admin can create subject, program, class, and enroll student', function () {
    $admin = User::factory()->admin()->create();
    $student = Student::factory()->create();

    $this->actingAs($admin)->post(route('admin.subjects.store'), [
        'name' => 'Matematika',
        'code' => 'MTK',
        'is_active' => true,
    ])->assertRedirect();

    $subject = Subject::query()->firstOrFail();

    $this->actingAs($admin)->post(route('admin.programs.store'), [
        'subject_id' => $subject->id,
        'name' => 'Persiapan UTBK',
        'education_level' => 'SMA',
        'is_active' => true,
    ])->assertRedirect();

    $program = Program::query()->firstOrFail();

    $this->actingAs($admin)->post(route('admin.classes.store'), [
        'program_id' => $program->id,
        'name' => 'Private UTBK A',
        'code' => 'UTBK-01',
        'status' => 'active',
    ])->assertRedirect();

    $learningClass = LearningClass::query()->firstOrFail();

    $this->actingAs($admin)->post(route('admin.classes.students.attach', $learningClass), [
        'student_id' => $student->id,
    ])->assertRedirect();

    $this->assertDatabaseHas('class_students', [
        'class_id' => $learningClass->id,
        'student_id' => $student->id,
    ]);
});

test('meeting schedule prevents overlapping tutor or student schedules', function () {
    $admin = User::factory()->admin()->create();
    $subject = Subject::query()->create(['name' => 'Fisika', 'is_active' => true]);
    $program = Program::query()->create([
        'subject_id' => $subject->id,
        'name' => 'Fisika SMA',
        'education_level' => 'SMA',
        'is_active' => true,
    ]);
    $classA = LearningClass::query()->create([
        'program_id' => $program->id,
        'name' => 'Kelas A',
        'code' => 'FIS-A',
        'status' => 'active',
    ]);
    $classB = LearningClass::query()->create([
        'program_id' => $program->id,
        'name' => 'Kelas B',
        'code' => 'FIS-B',
        'status' => 'active',
    ]);

    $this->actingAs($admin)->post(route('admin.meetings.store'), [
        'class_id' => $classA->id,
        'meeting_date' => '2026-12-20',
        'start_time' => '15:00',
        'end_time' => '16:30',
        'method' => 'online',
        'status' => 'scheduled',
    ])->assertSessionHasNoErrors();

    $this->actingAs($admin)->post(route('admin.meetings.store'), [
        'class_id' => $classB->id,
        'meeting_date' => '2026-12-20',
        'start_time' => '16:00',
        'end_time' => '17:30',
        'method' => 'online',
        'status' => 'scheduled',
    ])->assertSessionHasErrors('start_time');
});

test('admin can record attendance for a meeting', function () {
    $admin = User::factory()->admin()->create();
    $student = Student::factory()->create();
    $subject = Subject::query()->create(['name' => 'Kimia', 'is_active' => true]);
    $program = Program::query()->create([
        'subject_id' => $subject->id,
        'name' => 'Kimia SMA',
        'education_level' => 'SMA',
        'is_active' => true,
    ]);
    $learningClass = LearningClass::query()->create([
        'program_id' => $program->id,
        'name' => 'Kimia 1',
        'code' => 'KIM-1',
        'status' => 'active',
    ]);
    $learningClass->students()->attach($student->id, ['status' => 'active']);

    $meeting = Meeting::query()->create([
        'class_id' => $learningClass->id,
        'tutor_id' => $admin->id,
        'meeting_date' => '2026-12-11',
        'start_time' => '14:00',
        'end_time' => '15:30',
        'method' => 'offline',
        'status' => 'scheduled',
    ]);

    $this->actingAs($admin)->post(route('admin.attendances.store', $meeting), [
        'records' => [
            ['student_id' => $student->id, 'status' => 'hadir', 'notes' => 'Aktif bertanya'],
        ],
        'mark_completed' => true,
    ])->assertRedirect(route('admin.attendances.index'));

    $this->assertDatabaseHas('attendances', [
        'meeting_id' => $meeting->id,
        'student_id' => $student->id,
        'status' => 'hadir',
    ]);
    expect($meeting->fresh()->status)->toBe('completed');
});

test('student can only download materials from enrolled classes', function () {
    Storage::fake('local');

    $admin = User::factory()->admin()->create();
    $enrolledUser = User::factory()->student()->create();
    $enrolledStudent = Student::factory()->create(['user_id' => $enrolledUser->id]);

    $otherUser = User::factory()->student()->create();
    Student::factory()->create(['user_id' => $otherUser->id]);

    $subject = Subject::query()->create(['name' => 'Biologi', 'is_active' => true]);
    $program = Program::query()->create([
        'subject_id' => $subject->id,
        'name' => 'Biologi SMP',
        'education_level' => 'SMP',
        'is_active' => true,
    ]);
    $learningClass = LearningClass::query()->create([
        'program_id' => $program->id,
        'name' => 'Biologi Private',
        'code' => 'BIO-1',
        'status' => 'active',
    ]);
    $learningClass->students()->attach($enrolledStudent->id, ['status' => 'active']);

    $this->actingAs($admin)->post(route('admin.materials.store'), [
        'class_id' => $learningClass->id,
        'title' => 'Modul Sel',
        'type' => 'file',
        'file' => UploadedFile::fake()->create('modul-sel.pdf', 100, 'application/pdf'),
        'is_published' => true,
    ])->assertRedirect()->assertSessionHasNoErrors();

    $material = LearningMaterial::query()->firstOrFail();

    $this->actingAs($otherUser)
        ->get(route('materials.download', $material))
        ->assertForbidden();

    $this->actingAs($enrolledUser)
        ->get(route('materials.download', $material))
        ->assertOk();
});

test('student can submit assignment before deadline and admin can grade it', function () {
    $admin = User::factory()->admin()->create();
    $studentUser = User::factory()->student()->create();
    $student = Student::factory()->create(['user_id' => $studentUser->id]);

    $subject = Subject::query()->create(['name' => 'Bahasa Inggris', 'is_active' => true]);
    $program = Program::query()->create([
        'subject_id' => $subject->id,
        'name' => 'Grammar Dasar',
        'education_level' => 'SMP',
        'is_active' => true,
    ]);
    $learningClass = LearningClass::query()->create([
        'program_id' => $program->id,
        'name' => 'English 1',
        'code' => 'ENG-1',
        'status' => 'active',
    ]);
    $learningClass->students()->attach($student->id, ['status' => 'active']);

    $assignment = Assignment::query()->create([
        'class_id' => $learningClass->id,
        'created_by' => $admin->id,
        'title' => 'Latihan Tenses',
        'due_at' => now()->addDays(2),
        'max_score' => 100,
        'status' => 'published',
    ]);

    $this->actingAs($studentUser)->post(route('student.assignments.submit', $assignment), [
        'answer_text' => 'I have finished my homework.',
    ])->assertSessionHasNoErrors();

    $submission = Submission::query()->firstOrFail();

    $this->actingAs($admin)->post(route('admin.submissions.grade', $submission), [
        'score' => 95,
        'feedback' => 'Bagus sekali!',
    ])->assertSessionHasNoErrors();

    expect($submission->fresh()->score)->toBe(95.0);
    expect($submission->fresh()->status)->toBe('graded');

    $lateAssignment = Assignment::query()->create([
        'class_id' => $learningClass->id,
        'created_by' => $admin->id,
        'title' => 'Tugas Terlambat',
        'due_at' => now()->subHour(),
        'max_score' => 100,
        'status' => 'published',
    ]);

    $this->actingAs($studentUser)->post(route('student.assignments.submit', $lateAssignment), [
        'answer_text' => 'Telat mengumpulkan',
    ])->assertSessionHasErrors('answer_text');
});

test('public registration is disabled and admin can create account and reset password for student', function () {
    $this->get('/register')->assertNotFound();

    $admin = User::factory()->admin()->create();
    $student = Student::factory()->create(['user_id' => null, 'email' => 'baru@example.com']);

    $this->actingAs($admin)->post(route('admin.students.create-account', $student), [
        'email' => 'baru@example.com',
        'password' => 'password123',
    ])->assertSessionHasNoErrors();

    $student->refresh();
    expect($student->user_id)->not->toBeNull();

    $this->actingAs($admin)->post(route('admin.students.reset-password', $student), [
        'password' => 'newpassword123',
        'password_confirmation' => 'newpassword123',
    ])->assertSessionHasNoErrors();
});

test('enrolled student can download assignment attachment and view progress page', function () {
    Storage::fake('local');

    $admin = User::factory()->admin()->create();
    $studentUser = User::factory()->student()->create();
    $student = Student::factory()->create(['user_id' => $studentUser->id]);
    $otherUser = User::factory()->student()->create();
    Student::factory()->create(['user_id' => $otherUser->id]);

    $subject = Subject::query()->create(['name' => 'Ekonomi', 'is_active' => true]);
    $program = Program::query()->create([
        'subject_id' => $subject->id,
        'name' => 'Ekonomi SMA',
        'education_level' => 'SMA',
        'is_active' => true,
    ]);
    $learningClass = LearningClass::query()->create([
        'program_id' => $program->id,
        'name' => 'Ekonomi 1',
        'code' => 'EKO-1',
        'status' => 'active',
    ]);
    $learningClass->students()->attach($student->id, ['status' => 'active']);

    $this->actingAs($admin)->post(route('admin.assignments.store'), [
        'class_id' => $learningClass->id,
        'title' => 'Latihan Soal',
        'max_score' => 100,
        'status' => 'published',
        'attachment' => UploadedFile::fake()->create('soal.pdf', 50, 'application/pdf'),
    ])->assertSessionHasNoErrors();

    $assignment = Assignment::query()->firstOrFail();

    $this->actingAs($otherUser)
        ->get(route('assignments.attachment', $assignment))
        ->assertForbidden();

    $this->actingAs($studentUser)
        ->get(route('assignments.attachment', $assignment))
        ->assertOk();

    $this->actingAs($studentUser)
        ->get(route('student.progress.index'))
        ->assertOk();
});

test('admin can generate varied weekly and custom meetings including single-student sessions', function () {
    $admin = User::factory()->admin()->create();
    $studentUserA = User::factory()->student()->create();
    $studentA = Student::factory()->create(['user_id' => $studentUserA->id]);
    $studentUserB = User::factory()->student()->create();
    $studentB = Student::factory()->create(['user_id' => $studentUserB->id]);

    $subject = Subject::query()->create(['name' => 'Geografi', 'is_active' => true]);
    $program = Program::query()->create([
        'subject_id' => $subject->id,
        'name' => 'Geografi SMA',
        'education_level' => 'SMA',
        'is_active' => true,
    ]);
    $learningClass = LearningClass::query()->create([
        'program_id' => $program->id,
        'name' => 'Geo 1',
        'code' => 'GEO-1',
        'status' => 'active',
    ]);
    $learningClass->students()->attach([$studentA->id, $studentB->id], ['status' => 'active']);

    // Weekly mode with varied times per day for student A only
    $this->actingAs($admin)->post(route('admin.meetings.batch'), [
        'class_id' => $learningClass->id,
        'student_id' => $studentA->id,
        'mode' => 'weekly',
        'start_date' => '2026-12-14',
        'total_meetings' => 4,
        'day_schedules' => [
            ['day' => 1, 'start_time' => '15:00', 'end_time' => '16:30'],
            ['day' => 4, 'start_time' => '18:30', 'end_time' => '20:00'],
        ],
        'method' => 'online',
    ])->assertSessionHasNoErrors();

    expect(Meeting::query()->where('class_id', $learningClass->id)->where('student_id', $studentA->id)->count())->toBe(4);

    // Custom slots mode for student B only
    $this->actingAs($admin)->post(route('admin.meetings.batch'), [
        'class_id' => $learningClass->id,
        'student_id' => $studentB->id,
        'mode' => 'custom',
        'custom_slots' => [
            ['meeting_date' => '2026-12-28', 'start_time' => '10:00', 'end_time' => '11:30'],
            ['meeting_date' => '2026-12-30', 'start_time' => '14:00', 'end_time' => '15:30'],
        ],
        'method' => 'offline',
    ])->assertSessionHasNoErrors();

    expect(Meeting::query()->where('student_id', $studentB->id)->count())->toBe(2);

    // Student B should only see their 2 meetings, not Student A's 4 meetings
    $this->actingAs($studentUserB)
        ->get(route('student.meetings.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->has('meetings.data', 2));
});
