<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudentRequest;
use App\Http\Requests\Admin\UpdateStudentRequest;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class StudentController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $educationLevel = (string) $request->query('education_level', '');
        $status = (string) $request->query('status', '');

        $students = Student::query()
            ->with(['user:id,email,is_active', 'guardians:id,name,phone'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($educationLevel !== '', fn ($q) => $q->where('education_level', $educationLevel))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Students/Index', [
            'students' => $students,
            'filters' => [
                'search' => $search,
                'education_level' => $educationLevel,
                'status' => $status,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Students/Create');
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (! empty($data['create_account'])) {
            if (empty($data['email'])) {
                throw ValidationException::withMessages([
                    'email' => 'Email wajib diisi jika ingin membuat akun login siswa.',
                ]);
            }

            if (User::query()->where('email', $data['email'])->exists()) {
                throw ValidationException::withMessages([
                    'email' => 'Email sudah terdaftar pada akun pengguna lain.',
                ]);
            }
        }

        DB::transaction(function () use ($data) {
            $userId = null;

            if (! empty($data['create_account'])) {
                $user = User::query()->create([
                    'name' => $data['full_name'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['account_password']),
                    'role' => UserRole::Student,
                    'is_active' => $data['status'] === 'active',
                    'email_verified_at' => now(),
                ]);
                $userId = $user->id;
            }

            $student = Student::query()->create([
                'user_id' => $userId,
                'full_name' => $data['full_name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'],
                'birth_date' => $data['birth_date'] ?? null,
                'gender' => $data['gender'] ?? null,
                'address' => $data['address'] ?? null,
                'education_level' => $data['education_level'],
                'grade_level' => $data['grade_level'],
                'school_name' => $data['school_name'] ?? null,
                'status' => $data['status'],
                'notes' => $data['notes'] ?? null,
            ]);

            if (! empty($data['guardian_name']) && ! empty($data['guardian_phone'])) {
                $guardian = Guardian::query()->firstOrCreate(
                    ['phone' => $data['guardian_phone']],
                    [
                        'name' => $data['guardian_name'],
                        'email' => $data['guardian_email'] ?? null,
                    ],
                );

                $student->guardians()->syncWithoutDetaching([
                    $guardian->id => ['relationship' => $data['guardian_relationship'] ?: 'Wali'],
                ]);
            }
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Data siswa berhasil ditambahkan.']);

        return to_route('admin.students.index');
    }

    public function show(Student $student): Response
    {
        $student->load([
            'user:id,name,email,is_active',
            'guardians',
            'classes.program.subject',
        ]);

        return Inertia::render('Admin/Students/Show', [
            'student' => $student,
        ]);
    }

    public function edit(Student $student): Response
    {
        $student->load(['user:id,email,is_active', 'guardians']);

        return Inertia::render('Admin/Students/Edit', [
            'student' => $student,
        ]);
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $student) {
            $student->update([
                'full_name' => $data['full_name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'],
                'birth_date' => $data['birth_date'] ?? null,
                'gender' => $data['gender'] ?? null,
                'address' => $data['address'] ?? null,
                'education_level' => $data['education_level'],
                'grade_level' => $data['grade_level'],
                'school_name' => $data['school_name'] ?? null,
                'status' => $data['status'],
                'notes' => $data['notes'] ?? null,
            ]);

            if (! empty($data['guardian_name']) && ! empty($data['guardian_phone'])) {
                $guardian = Guardian::query()->updateOrCreate(
                    ['phone' => $data['guardian_phone']],
                    [
                        'name' => $data['guardian_name'],
                        'email' => $data['guardian_email'] ?? null,
                    ],
                );

                $student->guardians()->sync([
                    $guardian->id => ['relationship' => $data['guardian_relationship'] ?: 'Wali'],
                ]);
            }
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Data siswa berhasil diperbarui.']);

        return to_route('admin.students.show', $student);
    }

    public function toggleAccount(Student $student): RedirectResponse
    {
        if (! $student->user) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Siswa belum memiliki akun login.']);

            return back();
        }

        $student->user->update([
            'is_active' => ! $student->user->is_active,
        ]);

        $message = $student->user->is_active
            ? 'Akun siswa berhasil diaktifkan.'
            : 'Akun siswa berhasil dinonaktifkan.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return back();
    }

    public function createAccount(Request $request, Student $student): RedirectResponse
    {
        if ($student->user_id !== null) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Siswa sudah memiliki akun login.']);

            return back();
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        DB::transaction(function () use ($student, $validated) {
            $user = User::query()->create([
                'name' => $student->full_name,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => UserRole::Student,
                'is_active' => $student->status === 'active',
                'email_verified_at' => now(),
            ]);

            $student->update([
                'user_id' => $user->id,
                'email' => $student->email ?: $validated['email'],
            ]);
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Akun login siswa berhasil dibuat.']);

        return back();
    }

    public function resetPassword(Request $request, Student $student): RedirectResponse
    {
        if (! $student->user) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Siswa belum memiliki akun login.']);

            return back();
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $student->user->update([
            'password' => Hash::make($validated['password']),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Password akun siswa berhasil direset.']);

        return back();
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->update(['status' => 'inactive']);
        if ($student->user) {
            $student->user->update(['is_active' => false]);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Siswa berhasil dinonaktifkan.']);

        return to_route('admin.students.index');
    }
}
