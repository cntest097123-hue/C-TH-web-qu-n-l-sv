<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_receives_401_from_the_students_api(): void
    {
        $response = $this->getJson('/api/v1/students');

        $response->assertUnauthorized();
    }

    public function test_student_receives_403_from_the_admin_only_students_api(): void
    {
        $student = User::factory()->student()->create();

        $response = $this->actingAs($student)->getJson('/api/v1/students');

        $response->assertForbidden();
    }

    public function test_admin_receives_student_json_without_account_credentials(): void
    {
        $admin = User::factory()->admin()->create();
        $studentUser = User::factory()->student()->create();
        Student::factory()->for($studentUser)->create([
            'student_code' => 'API0001',
            'full_name' => 'API Student',
        ]);

        $response = $this->actingAs($admin)->getJson('/api/v1/students');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure([
                'data' => [[
                    'id',
                    'student_code',
                    'full_name',
                    'class' => ['code', 'name'],
                    'status',
                ]],
            ])
            ->assertJsonMissingPath('data.0.user_id')
            ->assertJsonMissingPath('data.0.email')
            ->assertSee('API Student');
        $this->assertStringNotContainsString('password', $response->getContent());
    }
}
