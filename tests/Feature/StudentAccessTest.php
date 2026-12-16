<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_cannot_access_an_admin_route(): void
    {
        $student = User::factory()->student()->create();

        $response = $this->actingAs($student)->get(route('admin.students'));

        $response->assertForbidden();
    }

    public function test_admin_cannot_access_a_student_only_route(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('student.results'));

        $response->assertForbidden();
    }

    public function test_student_results_include_only_the_authenticated_students_records(): void
    {
        $studentUser = User::factory()->student()->create();
        $student = Student::factory()->for($studentUser)->create([
            'student_code' => 'OWN0001',
            'full_name' => 'Own Student',
        ]);
        $otherStudent = Student::factory()->create([
            'student_code' => 'OTHER01',
            'full_name' => 'Other Student',
        ]);
        $subject = Subject::factory()->create();
        $otherSubject = Subject::factory()->create();
        $semester = Semester::factory()->create();

        Grade::factory()->for($student)->for($subject)->for($semester)->create([
            'process_score' => 8.0,
            'final_score' => 9.0,
        ]);
        Grade::factory()->for($otherStudent)->for($otherSubject)->for($semester)->create([
            'process_score' => 7.0,
            'final_score' => 7.0,
        ]);

        $this->withoutVite();
        $response = $this->actingAs($studentUser)->get(route('student.results'));

        $response->assertOk()
            ->assertSee('Own Student')
            ->assertSee('OWN0001')
            ->assertSee($subject->subject_code)
            ->assertDontSee('Other Student')
            ->assertDontSee('OTHER01')
            ->assertDontSee($otherSubject->subject_code);
    }
}
