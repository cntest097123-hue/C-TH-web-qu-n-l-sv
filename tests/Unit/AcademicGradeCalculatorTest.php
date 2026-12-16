<?php

namespace Tests\Unit;

use App\AcademicGradeCalculator;
use App\Enums\LetterGrade;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AcademicGradeCalculatorTest extends TestCase
{
    public function test_final_score_uses_the_40_60_weights_and_rounds_to_one_decimal(): void
    {
        $calculator = new AcademicGradeCalculator;

        $finalScore = $calculator->calculateFinalScore(5.0, 6.1);

        $this->assertSame(5.7, $finalScore);
    }

    public function test_final_score_is_null_when_either_component_is_missing(): void
    {
        $calculator = new AcademicGradeCalculator;

        $missingCourseworkScore = $calculator->calculateFinalScore(null, 7.0);
        $missingFinalExamScore = $calculator->calculateFinalScore(7.0, null);

        $this->assertSame(null, $missingCourseworkScore);
        $this->assertSame(null, $missingFinalExamScore);
    }

    public function test_pass_status_is_null_for_missing_score_and_uses_four_as_the_threshold(): void
    {
        $calculator = new AcademicGradeCalculator;

        $missingScoreStatus = $calculator->hasPassed(null);
        $passingScoreStatus = $calculator->hasPassed(4.0);
        $failingScoreStatus = $calculator->hasPassed(3.9);

        $this->assertSame(null, $missingScoreStatus);
        $this->assertSame(true, $passingScoreStatus);
        $this->assertSame(false, $failingScoreStatus);
    }

    public function test_gpa_uses_course_credits_as_weights(): void
    {
        $calculator = new AcademicGradeCalculator;

        $gpa = $calculator->calculateWeightedGpa([
            ['grade_point' => 3.0, 'credits' => 2],
            ['grade_point' => 4.0, 'credits' => 1],
        ]);

        $this->assertSame(3.33, $gpa);
    }

    #[DataProvider('letterGradeBoundaries')]
    public function test_total_score_converts_to_the_agreed_letter_grade(float $score, LetterGrade $grade): void
    {
        $calculator = new AcademicGradeCalculator;

        $actualGrade = $calculator->convertToLetterGrade($score);

        $this->assertSame($grade, $actualGrade);
    }

    public static function letterGradeBoundaries(): array
    {
        return [
            'A lower boundary' => [8.5, LetterGrade::A],
            'B plus upper range' => [8.4, LetterGrade::BPlus],
            'B lower boundary' => [7.0, LetterGrade::B],
            'C plus lower boundary' => [6.5, LetterGrade::CPlus],
            'C lower boundary' => [5.5, LetterGrade::C],
            'D plus lower boundary' => [5.0, LetterGrade::DPlus],
            'D lower boundary' => [4.0, LetterGrade::D],
            'F below passing' => [3.9, LetterGrade::F],
        ];
    }

    public function test_letter_grade_is_null_when_total_score_is_missing(): void
    {
        $calculator = new AcademicGradeCalculator;

        $letterGrade = $calculator->convertToLetterGrade(null);

        $this->assertSame(null, $letterGrade);
    }

    public function test_gpa_is_null_when_there_are_no_graded_courses(): void
    {
        $calculator = new AcademicGradeCalculator;

        $gpa = $calculator->calculateWeightedGpa([]);

        $this->assertSame(null, $gpa);
    }

    public function test_gpa_rejects_negative_credit_counts(): void
    {
        $calculator = new AcademicGradeCalculator;

        $this->expectException(InvalidArgumentException::class);

        $calculator->calculateWeightedGpa([
            ['grade_point' => 3.0, 'credits' => -1],
        ]);
    }
}
