<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminGradesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_grades_url_renders_the_grade_list_and_marks_its_menu_active(): void
    {
        $this->withoutVite();

        $response = $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/grades');

        $response->assertOk()
            ->assertSee('Danh sách điểm sinh viên')
            ->assertSee('Tìm kiếm theo mã sinh viên hoặc họ tên')
            ->assertSee('Tất cả lớp')
            ->assertSee('Tất cả môn học')
            ->assertSee('Tất cả học kỳ')
            ->assertSee('Điểm quá trình')
            ->assertSee('Điểm thi')
            ->assertSee('Điểm tổng kết')
            ->assertSee('data-grades-page', false)
            ->assertSee('data-grade-dialog', false)
            ->assertSee('data-grade-form', false)
            ->assertSee('name="coursework"', false)
            ->assertSee('name="exam"', false)
            ->assertSee('/admin/grades', false)
            ->assertSee('aria-current="page"', false);
    }
}
