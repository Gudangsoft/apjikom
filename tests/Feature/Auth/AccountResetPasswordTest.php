<?php

namespace Tests\Feature\Auth;

use App\Models\Account;
use App\Notifications\ResetPasswordAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccountResetPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_akun_bisa_minta_request_password_link()
    {
        Notification::fake();

        $this->seed();

        $account = Account::factory()->create();

        $this->post(route('account.forgot-password'),['email'=>$account->email]);

        Notification::assertSentTo($account,ResetPasswordAccount::class);
    }

    public function test_akun_reset_password_dengan_valid_token()
    {
        Notification::fake();

        $this->seed();

        $account = Account::factory()->create();

        $this->post(route('account.forgot-password'),['email'=>$account->email]);

        Notification::assertSentTo($account,ResetPasswordAccount::class,function($notification)use($account){

            $this->postJson('/reset-password', [
                'token' => $notification->token,
                'email' => $account->email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ])->assertSuccessful();

            return true;
        });
    }

    public function test_akun_bisa_logout_saat_minta_reset_password_posisi_sign_in()
    {
        $this->seed();

        /** @var \Illuminate\Contracts\Auth\Authenticatable $account **/ 
        $account = Account::factory()->create();

        $data = [
            'email'=>$account->email,
            'token'=>'12345'
        ];

        DB::table('password_reset_tokens')->insert([
            'email'=>$data['email'],
            'token'=>Hash::make($data['token'])
        ]);

        $this->actingAs($account,'account');

        $this->get(route('password.reset')."?token=".$data['token']);

        $this->assertGuest('account');

    }

    public function test_akun_minta_reset_password_posisi_sign_in_salah_token()
    {
        $this->seed();

        /** @var \Illuminate\Contracts\Auth\Authenticatable $account **/ 
        $account = Account::factory()->create();

        $data = [
            'email'=>$account->email,
            'token'=>'12345'
        ];

        DB::table('password_reset_tokens')->insert([
            'email'=>$data['email'],
            'token'=>Hash::make($data['token'])
        ]);

        $this->actingAs($account,'account');

        $this->get(route('password.reset')."?token=")->assertRedirect(route('account.dashboard'));

    }
}
