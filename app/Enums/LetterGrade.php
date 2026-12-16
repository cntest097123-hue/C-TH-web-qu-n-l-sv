<?php

namespace App\Enums;

enum LetterGrade: string
{
    case A = 'A';
    case BPlus = 'B+';
    case B = 'B';
    case CPlus = 'C+';
    case C = 'C';
    case DPlus = 'D+';
    case D = 'D';
    case F = 'F';

    public function gradePoint(): float
    {
        return match ($this) {
            self::A => 4.0,
            self::BPlus => 3.5,
            self::B => 3.0,
            self::CPlus => 2.5,
            self::C => 2.0,
            self::DPlus => 1.5,
            self::D => 1.0,
            self::F => 0.0,
        };
    }

    public static function fromTotalScore(float $totalScore): self
    {
        return match (true) {
            $totalScore >= 8.5 => self::A,
            $totalScore >= 8.0 => self::BPlus,
            $totalScore >= 7.0 => self::B,
            $totalScore >= 6.5 => self::CPlus,
            $totalScore >= 5.5 => self::C,
            $totalScore >= 5.0 => self::DPlus,
            $totalScore >= 4.0 => self::D,
            default => self::F,
        };
    }
}
