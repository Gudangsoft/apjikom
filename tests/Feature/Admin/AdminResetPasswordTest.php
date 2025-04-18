<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AdminResetPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_reset_password()
    {
        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);

        $data = [
            'password'=>'Admin1234!',
            'password_confirmation'=>'Admin1234!'
        ];

        $this->postJson(route('admin.reset-password'),$data)->assertNoContent(204);
    }
}
