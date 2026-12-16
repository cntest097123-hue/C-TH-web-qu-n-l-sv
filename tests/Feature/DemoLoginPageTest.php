<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class DemoLoginPageTest extends TestCase
{
    public function test_login_design_renders_without_changing_the_homepage_login_route_contract(): void
    {
        $this->withoutVite();

        $response = $this->get('/login');

        $response->assertOk()
            ->assertSee('MGST')
            ->assertSee('Đăng nhập hệ thống quản lý sinh viên')
            ->assertSee('Tên đăng nhập')
            ->assertSee('Mật khẩu')
            ->assertSee('data-demo-login-form', false)
            ->assertSee('data-login-redirect="'.route('admin.dashboard').'"', false)
            ->assertDontSee('required', false);

        $this->assertFalse(Route::has('login'));
    }
}
