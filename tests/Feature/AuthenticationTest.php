<?php

namespace Tests\Feature;

use App\Http\Requests\AdminRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('app:startup');
    }

    public function test_login_user_dengan_api()
    {
        $admin = [
            'username'=>'admin',
            'password'=>'admin'
        ];

        $doesntExist = [
            'username'=>'admin',
            'password'=>'lo'
        ];

        User::factory()->roleAdmin()->create($admin);

        $this->postJson(route('token.user'),$admin)->assertStatus(201);

        $this->postJson(route('token.user',$doesntExist))->assertStatus(401);

    }
}
