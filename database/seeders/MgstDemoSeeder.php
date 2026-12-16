<?php

namespace Database\Seeders;

use App\Enums\Gender;
use App\Enums\Role;
use App\Models\Grade;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class MgstDemoSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('mgst.seeding.admin_password');
        $studentPassword = config('mgst.seeding.student_password');

        if (! is_string($adminPassword) || mb_strlen($adminPassword) < 12
            || ! is_string($studentPassword) || mb_strlen($studentPassword) < 12) {
            throw new RuntimeException(
                'Set MGST_SEED_ADMIN_PASSWORD and MGST_SEED_STUDENT_PASSWORD to values of at least 12 characters before seeding.',
            );
        }

        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'MGST Administrator',
                'email' => 'admin@example.test',
                'password' => $adminPassword,
                'role' => Role::Admin,
                'is_active' => true,
            ],
        );

        $studentUser = User::firstOrCreate(
            ['username' => '0020468'],
            [
                'name' => 'MGST Student',
                'email' => 'student@example.test',
                'password' => $studentPassword,
                'role' => Role::Student,
                'is_active' => true,
            ],
        );

        if (! $admin->isAdmin() || ! $studentUser->isStudent()) {
            throw new RuntimeException('The seeded usernames are already assigned to incompatible account roles.');
        }

        $schoolClass = SchoolClass::firstOrCreate(
            ['class_code' => '68PM1'],
            ['class_name' => 'Công nghệ thông tin 1', 'cohort' => '68'],
        );

        $student = Student::firstOrCreate(
            ['student_code' => '0020468'],
            [
                'user_id' => $studentUser->id,
                'class_id' => $schoolClass->id,
                'full_name' => 'Sinh viên MGST',
                'gender' => Gender::Other,
                'email' => 'student@example.test',
            ],
        );

        if ($student->user_id !== $studentUser->id) {
            throw new RuntimeException('The seeded student code is already linked to a different account.');
        }

        $subject = Subject::firstOrCreate(
            ['subject_code' => 'MGST101'],
            ['subject_name' => 'Nhập môn MGST', 'credits' => 3],
        );
        $semester = Semester::firstOrCreate(
            ['academic_year' => '2026-2027', 'term_no' => 1],
            [
                'name' => 'Học kỳ 1 năm học 2026-2027',
                'start_date' => '2026-09-01',
                'end_date' => '2027-01-31',
            ],
        );

        Schedule::firstOrCreate(
            [
                'class_id' => $schoolClass->id,
                'subject_id' => $subject->id,
                'semester_id' => $semester->id,
                'day_of_week' => 2,
                'start_period' => 1,
                'end_period' => 3,
            ],
            ['teacher_name' => null, 'room' => 'A101'],
        );

        Grade::firstOrCreate(
            [
                'student_id' => $student->id,
                'subject_id' => $subject->id,
                'semester_id' => $semester->id,
            ],
            ['process_score' => 8.5, 'final_score' => 9.0],
        );
    }
}
