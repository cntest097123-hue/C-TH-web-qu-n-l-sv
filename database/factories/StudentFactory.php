<?php

namespace Database\Factories;

use App\Enums\Gender;
use App\Enums\StudentStatus;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->student(),
            'class_id' => SchoolClass::factory(),
            'student_code' => fake()->unique()->numerify('00#####'),
            'full_name' => fake()->name(),
            'date_of_birth' => fake()->date(),
            'gender' => fake()->randomElement(Gender::cases()),
            'email' => fake()->safeEmail(),
            'phone' => fake()->numerify('09########'),
            'address' => fake()->address(),
            'status' => StudentStatus::Studying,
        ];
    }
}
