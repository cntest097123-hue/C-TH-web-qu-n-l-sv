<?php

namespace Database\Factories;

use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Schedule>
 */
class ScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startPeriod = fake()->randomElement([1, 4, 7, 10]);

        return [
            'class_id' => SchoolClass::factory(),
            'subject_id' => Subject::factory(),
            'semester_id' => Semester::factory(),
            'teacher_name' => fake()->name(),
            'day_of_week' => fake()->numberBetween(2, 8),
            'start_period' => $startPeriod,
            'end_period' => fake()->numberBetween($startPeriod, min($startPeriod + 2, 12)),
            'room' => fake()->bothify('A###'),
        ];
    }
}
