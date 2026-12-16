<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    public function schedule(Request $request): View
    {
        $student = $this->currentStudent($request);

        return view('student.schedule', [
            'student' => $student,
            'studentPageData' => $this->studentPageData($student),
        ]);
    }

    public function results(Request $request): View
    {
        $student = $this->currentStudent($request);

        return view('student.results', [
            'student' => $student,
            'studentPageData' => $this->studentPageData($student),
        ]);
    }

    private function currentStudent(Request $request): Student
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        return $user->student()->with('schoolClass')->firstOrFail();
    }

    /**
     * @return array{
     *     students: list<array{id: string, name: string, class: string}>,
     *     classes: list<array{code: string, name: string, course: string}>,
     *     subjects: list<array{code: string, name: string, credits: int}>,
     *     schedules: list<array{code: string, classCode: string, subjectCode: string, day: string, startPeriod: int, endPeriod: int, room: string, semester: string}>,
     *     grades: list<array{studentId: string, subjectCode: string, semester: string, coursework: ?float, exam: ?float, totalScore: ?float, letterGrade: ?string, isPassed: ?bool, gradePoint: ?float}>
     * }
     */
    private function studentPageData(Student $student): array
    {
        $schoolClass = $student->schoolClass;
        abort_if($schoolClass === null, 404);

        $schedules = Schedule::query()
            ->whereBelongsTo($schoolClass, 'schoolClass')
            ->with(['subject', 'semester'])
            ->orderBy('day_of_week')
            ->orderBy('start_period')
            ->get();

        $grades = $student->grades()
            ->with(['subject', 'semester'])
            ->get();

        $subjects = $schedules->pluck('subject')
            ->merge($grades->pluck('subject'))
            ->unique('id')
            ->values()
            ->map(fn ($subject): array => [
                'code' => $subject->subject_code,
                'name' => $subject->subject_name,
                'credits' => $subject->credits,
            ]);

        return [
            'students' => [[
                'id' => $student->student_code,
                'name' => $student->full_name,
                'class' => $schoolClass->class_code,
            ]],
            'classes' => [[
                'code' => $schoolClass->class_code,
                'name' => $schoolClass->class_name,
                'course' => $schoolClass->cohort ?? '—',
            ]],
            'subjects' => $subjects->all(),
            'schedules' => $schedules->map(fn (Schedule $schedule): array => [
                'code' => (string) $schedule->id,
                'classCode' => $schoolClass->class_code,
                'subjectCode' => $schedule->subject->subject_code,
                'day' => $schedule->day_of_week === 8 ? 'Chủ nhật' : 'Thứ '.$schedule->day_of_week,
                'startPeriod' => $schedule->start_period,
                'endPeriod' => $schedule->end_period,
                'room' => $schedule->room,
                'semester' => $schedule->semester->name,
            ])->all(),
            'grades' => $grades->map(fn ($grade): array => [
                'studentId' => $student->student_code,
                'subjectCode' => $grade->subject->subject_code,
                'semester' => $grade->semester->name,
                'coursework' => $grade->process_score === null ? null : (float) $grade->process_score,
                'exam' => $grade->final_score === null ? null : (float) $grade->final_score,
                'totalScore' => $grade->total_score === null ? null : (float) $grade->total_score,
                'letterGrade' => $grade->letter_grade?->value,
                'isPassed' => $grade->is_passed,
                'gradePoint' => $grade->letter_grade?->gradePoint(),
            ])->all(),
        ];
    }
}
