<?php

namespace Tests\Feature;

use App\Enums\LetterGrade;
use App\Models\Grade;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradeCalculationTest extends TestCase
{
    use RefreshDatabase;

    public function test_saving_complete_scores_persists_the_calculated_results(): void
    {
        $grade = Grade::factory()->create([
            'process_score' => 5.0,
            'final_score' => 6.1,
        ]);

        $this->assertSame('5.70', $grade->fresh()->total_score);
        $this->assertSame(LetterGrade::C, $grade->fresh()->letter_grade);
        $this->assertSame(true, $grade->fresh()->is_passed);
    }

    public function test_saving_an_incomplete_grade_keeps_derived_values_null(): void
    {
        $grade = Grade::factory()->incomplete()->create();

        $this->assertSame(null, $grade->fresh()->total_score);
        $this->assertSame(null, $grade->fresh()->letter_grade);
        $this->assertSame(null, $grade->fresh()->is_passed);
    }
}
