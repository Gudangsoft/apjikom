<?php

namespace Tests\Feature\Peserta;

use App\Models\Account;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class UpdateProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_akun_update_name()
    {
        $this->seed();

        $account = Account::factory()->roleAccount()->create();

        $this->actingAs($account,'account');

        $data = [
            'name'=>'John Doe'
        ];

        $this->postJson(route('account.update-name'),$data)->assertCreated();

        $account->refresh();

        $this->assertEquals($data['name'],$account['name']);
    }

    public function test_user_tidak_bisa_update_nama_dari_endpoint_akun()
    {
        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin,'account');

        $data = [
            'name'=>'John Doe'
        ];

        $this->postJson(route('account.update-name'),$data)->assertNotFound();
    }

    public function test_akun_bisa_update_password()
    {
        Notification::fake();

        $this->seed();

        $account = Account::factory()->roleAccount()->create();

        $this->actingAs($account,'account');

        $this->postJson(route('account.reset-password',['email'=>$account->email]));

        Notification::assertSentTo($account,ResetPassword::class);

    }
}
