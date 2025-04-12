<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TokenUserTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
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
