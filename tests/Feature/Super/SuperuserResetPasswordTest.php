<?php

namespace Tests\Feature\Super;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SuperuserResetPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_reset_password()
    {
        $this->seed();

        $this->as_superuser();
        
        $data = [
            'password'=>'Admin1234!',
            'password_confirmation'=>'Admin1234!'
        ];

        $this->postJson(route('super.reset-password'),$data)->assertNoContent(204);
    }
}
