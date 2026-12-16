<?php

namespace Database\Factories;

use App\Models\Semester;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Semester>
 */
class SemesterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startYear = fake()->unique()->numberBetween(2020, 2050);

        return [
            'name' => 'Học kỳ 1 năm học '.$startYear.'-'.($startYear + 1),
            'academic_year' => $startYear.'-'.($startYear + 1),
            'term_no' => 1,
            'start_date' => null,
            'end_date' => null,
        ];
    }
}
