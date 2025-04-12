<?php

namespace Tests\Feature\Auth;

use App\Models\Peserta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PesertaAuthenticationTest extends TestCase
{

    use RefreshDatabase;

    public function test_peserta_login()
    {
        $this->seed();

        $peserta = Peserta::factory()->rolePeserta()->create([
            "password"=>"peserta"
        ]);

        $data=[
            "email"=>$peserta->email,
            "password"=>"peserta"
        ];

        $this->postJson(route('peserta.login.store'),$data)->assertRedirect(route('peserta.dashboard'));

        $this->assertAuthenticated('peserta');
    }

    public function test_peserta_tidak_bisa_login_dengan_password_salah()
    {
        $this->seed();

        $peserta = Peserta::factory()->rolePeserta()->create([
            "password"=>"peserta"
        ]);

        $data=[
            "email"=>$peserta->email,
            "password"=>"pesert"
        ];

        $this->postJson(route('peserta.login.store'),$data)->assertSessionHasErrors('message');

        $this->assertGuest('peserta');
    }

    public function test_peserta_logout()
    {
        $peserta = Peserta::factory()->rolePeserta()->create();

        $this->actingAs($peserta,'peserta');

        $this->postJson(route('logout'));

        $this->assertGuest('peserta');
    }
}
