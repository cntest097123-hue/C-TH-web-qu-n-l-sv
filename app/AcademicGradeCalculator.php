<?php

namespace App;

use App\Enums\LetterGrade;
use InvalidArgumentException;

class AcademicGradeCalculator
{
    public function calculateFinalScore(?float $courseworkScore, ?float $finalExamScore): ?float
    {
        if ($courseworkScore === null || $finalExamScore === null) {
            return null;
        }

        $this->assertValidScore($courseworkScore);
        $this->assertValidScore($finalExamScore);

        return round(($courseworkScore * 0.4) + ($finalExamScore * 0.6), 1, PHP_ROUND_HALF_UP);
    }

    public function hasPassed(?float $finalScore): ?bool
    {
        if ($finalScore === null) {
            return null;
        }

        $this->assertValidScore($finalScore);

        return $finalScore >= 4.0;
    }

    public function convertToLetterGrade(?float $totalScore): ?LetterGrade
    {
        if ($totalScore === null) {
            return null;
        }

        $this->assertValidScore($totalScore);

        return LetterGrade::fromTotalScore($totalScore);
    }

    /**
     * @param  list<array{grade_point: int|float, credits: int|float}>  $courses
     */
    public function calculateWeightedGpa(array $courses): ?float
    {
        if ($courses === []) {
            return null;
        }

        $weightedPoints = 0.0;
        $totalCredits = 0.0;

        foreach ($courses as $course) {
            if (
                ! array_key_exists('grade_point', $course)
                || ! array_key_exists('credits', $course)
                || ! is_numeric($course['grade_point'])
                || ! is_numeric($course['credits'])
            ) {
                throw new InvalidArgumentException('Each course must include a numeric grade point and credit count.');
            }

            $gradePoint = (float) $course['grade_point'];
            $credits = (float) $course['credits'];

            if (! is_finite($gradePoint) || ! is_finite($credits) || $credits < 0) {
                throw new InvalidArgumentException('Grade points and credits must be finite, and credits cannot be negative.');
            }

            $weightedPoints += $gradePoint * $credits;
            $totalCredits += $credits;
        }

        if ($totalCredits === 0.0) {
            return null;
        }

        return round($weightedPoints / $totalCredits, 2, PHP_ROUND_HALF_UP);
    }

    private function assertValidScore(float $score): void
    {
        if (! is_finite($score) || $score < 0 || $score > 10) {
            throw new InvalidArgumentException('Scores must be finite numbers between 0 and 10.');
        }
    }
}
