<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class DemoLoginPageTest extends TestCase
{
    public function test_login_page_renders_the_session_authentication_form(): void
    {
        $this->withoutVite();

        $response = $this->get('/login');

        $response->assertOk()
            ->assertSee('MGST')
            ->assertSee('Đăng nhập hệ thống quản lý sinh viên')
            ->assertSee('Tên đăng nhập')
            ->assertSee('Mật khẩu')
            ->assertSee('method="POST"', false)
            ->assertSee('action="'.route('login.store').'"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('required', false);

        $this->assertTrue(Route::has('login'));
        $this->assertTrue(Route::has('login.store'));
    }
}
