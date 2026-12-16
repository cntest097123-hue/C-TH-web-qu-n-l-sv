<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminResultsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_results_url_renders_the_results_table_and_marks_its_menu_active(): void
    {
        $this->withoutVite();

        $response = $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/results');

        $response->assertOk()
            ->assertSee('Tra cứu kết quả học tập')
            ->assertSee('Tìm kiếm theo mã sinh viên hoặc họ tên')
            ->assertSee('Tất cả lớp')
            ->assertSee('Tất cả môn học')
            ->assertSee('Tất cả học kỳ')
            ->assertSee('Tổng số sinh viên')
            ->assertSee('Số sinh viên đạt')
            ->assertSee('Số sinh viên chưa đạt')
            ->assertSee('Điểm trung bình')
            ->assertSee('Xếp loại')
            ->assertSee('data-results-page', false)
            ->assertSee('data-results-reset', false)
            ->assertSee('data-results-rows', false)
            ->assertSee('/admin/results', false)
            ->assertSee('aria-current="page"', false);
    }
}
