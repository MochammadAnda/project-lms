<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => null,
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('0812########'),
            'birth_date' => fake()->dateTimeBetween('-18 years', '-7 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['L', 'P']),
            'address' => fake()->address(),
            'education_level' => fake()->randomElement(['SD', 'SMP', 'SMA']),
            'grade_level' => (string) fake()->numberBetween(1, 12),
            'school_name' => 'SMP/SMA Nusantara',
            'status' => 'active',
            'notes' => null,
        ];
    }
}
