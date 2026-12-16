<?php

namespace App\Models;

use App\AcademicGradeCalculator;
use App\Enums\LetterGrade;
use Database\Factories\GradeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    /** @use HasFactory<GradeFactory> */
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
        'semester_id',
        'process_score',
        'final_score',
        'total_score',
        'letter_grade',
        'is_passed',
    ];

    protected function casts(): array
    {
        return [
            'process_score' => 'decimal:2',
            'final_score' => 'decimal:2',
            'total_score' => 'decimal:2',
            'letter_grade' => LetterGrade::class,
            'is_passed' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Grade $grade): void {
            $calculator = new AcademicGradeCalculator;
            $processScore = $grade->process_score === null ? null : (float) $grade->process_score;
            $finalScore = $grade->final_score === null ? null : (float) $grade->final_score;
            $totalScore = $calculator->calculateFinalScore($processScore, $finalScore);

            $grade->total_score = $totalScore;
            $grade->letter_grade = $calculator->convertToLetterGrade($totalScore);
            $grade->is_passed = $calculator->hasPassed($totalScore);
        });
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }
}
