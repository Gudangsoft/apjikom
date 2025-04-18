<?php

namespace Tests\Feature\Auth;

use App\Models\Peserta;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PesertaResetPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_bisa_minta_request_password_link()
    {
        Notification::fake();

        $this->seed();

        $peserta = Peserta::factory()->rolePeserta()->create();

        $this->post(route('peserta.forgot-password'),['email'=>$peserta->email]);

        Notification::assertSentTo($peserta,ResetPassword::class);
    }

    public function test_peserta_reset_password_dengan_valid_token()
    {
        Notification::fake();

        $this->seed();

        $peserta = Peserta::factory()->rolePeserta()->create();

        $this->post(route('peserta.forgot-password'),['email'=>$peserta->email]);

        Notification::assertSentTo($peserta,ResetPassword::class,function($notification)use($peserta){

            $this->postJson('/reset-password', [
                'token' => $notification->token,
                'email' => $peserta->email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ])->assertSuccessful();

            return true;
        });
    }

    public function test_peserta_bisa_logout_saat_minta_reset_password_posisi_sign_in()
    {
        $this->seed();

        $peserta = Peserta::factory()->rolePeserta()->create();

        $data = [
            'email'=>$peserta->email,
            'token'=>'12345'
        ];

        DB::table('password_reset_tokens')->insert([
            'email'=>$data['email'],
            'token'=>Hash::make($data['token'])
        ]);

        $this->actingAs($peserta,'peserta');

        $this->get(route('password.reset')."?token=".$data['token']);

        $this->assertGuest('peserta');

    }

    public function test_peserta_minta_reset_password_posisi_sign_in_salah_token()
    {
        $this->seed();

        $peserta = Peserta::factory()->rolePeserta()->create();

        $data = [
            'email'=>$peserta->email,
            'token'=>'12345'
        ];

        DB::table('password_reset_tokens')->insert([
            'email'=>$data['email'],
            'token'=>Hash::make($data['token'])
        ]);

        $this->actingAs($peserta,'peserta');

        $this->get(route('password.reset')."?token=")->assertRedirect(route('peserta.dashboard'));

    }
}
