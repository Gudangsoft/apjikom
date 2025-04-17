<?php

namespace Tests\Feature\Auth;

use App\Models\Peserta;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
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
}
