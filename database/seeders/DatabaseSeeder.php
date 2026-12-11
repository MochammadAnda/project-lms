<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@lms.test'],
            [
                'name' => 'Admin Utama',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $studentUser = User::query()->firstOrCreate(
            ['email' => 'siswa@lms.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => UserRole::Student,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $student = Student::query()->firstOrCreate(
            ['user_id' => $studentUser->id],
            [
                'full_name' => 'Budi Santoso',
                'email' => 'siswa@lms.test',
                'phone' => '081234567890',
                'gender' => 'L',
                'education_level' => 'SMP',
                'grade_level' => '8',
                'school_name' => 'SMPN 1 Jakarta',
                'status' => 'active',
            ],
        );

        $guardian = Guardian::query()->firstOrCreate(
            ['phone' => '081298765432'],
            [
                'name' => 'Ibu Siti Aminah',
                'email' => 'siti@example.com',
            ],
        );

        $student->guardians()->syncWithoutDetaching([
            $guardian->id => ['relationship' => 'Ibu'],
        ]);
    }
}
