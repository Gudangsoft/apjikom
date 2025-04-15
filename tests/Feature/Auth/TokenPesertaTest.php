<?php

namespace Tests\Feature\Auth;

use App\Models\Peserta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TokenPesertaTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_user_dengan_api()
    {
        $this->seed();

        $admin = [
            'email'=>'johndoe@mail.com',
            'password'=>'admin'
        ];

        $doesntExist = [
            'username'=>'admin',
            'password'=>'lo'
        ];

        Peserta::factory()->rolePeserta()->create($admin);

        $this->postJson(route('token.peserta'),$admin)->assertStatus(201);

        $this->postJson(route('token.user',$doesntExist))->assertStatus(401);

    }
}
