<?php

namespace Tests\Feature;

use Tests\TestCase;

class StudentScheduleTest extends TestCase
{
    public function test_student_schedule_url_renders_the_student_timetable_and_navigation(): void
    {
        $this->withoutVite();

        $response = $this->get('/student/schedule');

        $response->assertOk()
            ->assertSee('Thời khóa biểu')
            ->assertSee('Xin chào, Sinh viên')
            ->assertSee('Mã lớp')
            ->assertSee('Tên lớp')
            ->assertSee('Niên khóa')
            ->assertSee('Mã sinh viên')
            ->assertSee('Học kỳ')
            ->assertSee('Thứ Hai')
            ->assertSee('Chủ nhật')
            ->assertSee('data-student-schedule-page', false)
            ->assertSee('data-student-timetable-body', false)
            ->assertSee('data-student-timetable-section', false)
            ->assertSee('data-timetable-period="1"', false)
            ->assertSee('data-timetable-period="10"', false)
            ->assertSee('class="student-nav-link is-active" href="'.route('student.schedule').'"', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('Kết quả học tập')
            ->assertSee('href="'.route('student.results').'"', false)
            ->assertDontSee('class="student-nav-link is-active" href="'.route('student.results').'"', false)
            ->assertDontSee('Hiện chưa có lịch học')
            ->assertSee('href="'.route('demo.login').'"', false)
            ->assertDontSee('Quản lý sinh viên');
    }
}
