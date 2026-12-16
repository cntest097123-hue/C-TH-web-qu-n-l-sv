<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentResultsTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_results_page_renders_with_results_navigation_active(): void
    {
        $this->withoutVite();
        $studentUser = User::factory()->student()->create();
        Student::factory()->for($studentUser)->create();

        $response = $this->actingAs($studentUser)->get(route('student.results'));

        $response->assertOk()
            ->assertSee('Kết quả học tập')
            ->assertSee('data-student-results-page', false)
            ->assertSee('Lọc kết quả theo học kỳ')
            ->assertSee('GPA học kỳ')
            ->assertSee('Tín chỉ đạt')
            ->assertSee('Mã môn')
            ->assertSee('Điểm quá trình')
            ->assertSee('Điểm thi')
            ->assertSee('Điểm tổng kết')
            ->assertSee('Điểm chữ')
            ->assertSee('Chưa có kết quả học tập')
            ->assertSee('href="'.route('student.schedule').'"', false)
            ->assertSee('class="student-nav-link is-active" href="'.route('student.results').'"', false)
            ->assertDontSee('class="student-nav-link is-active" href="'.route('student.schedule').'"', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('data-student-results-rows', false)
            ->assertSee('action="'.route('logout').'"', false);
    }
}
