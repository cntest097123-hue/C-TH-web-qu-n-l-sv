<?php

namespace Database\Factories;

use App\Models\Grade;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Grade>
 */
class GradeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'subject_id' => Subject::factory(),
            'semester_id' => Semester::factory(),
            'process_score' => fake()->randomFloat(2, 0, 10),
            'final_score' => fake()->randomFloat(2, 0, 10),
        ];
    }

    public function incomplete(): static
    {
        return $this->state(fn (): array => [
            'process_score' => null,
            'final_score' => null,
        ]);
    }
}
