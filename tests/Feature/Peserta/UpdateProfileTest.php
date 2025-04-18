<?php

namespace Tests\Feature\Peserta;

use App\Models\Peserta;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class UpdateProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_update_name()
    {
        $this->seed();

        $peserta = Peserta::factory()->rolePeserta()->create();

        $this->actingAs($peserta,'peserta');

        $data = [
            'name'=>'John Doe'
        ];

        $this->postJson(route('peserta.update-name'),$data)->assertCreated();

        $peserta->refresh();

        $this->assertEquals($data['name'],$peserta['name']);
    }

    public function test_user_tidak_bisa_update_nama_dari_endpoint_peserta()
    {
        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin,'peserta');

        $data = [
            'name'=>'John Doe'
        ];

        $this->postJson(route('peserta.update-name'),$data)->assertNotFound();
    }

    public function test_peserta_bisa_update_password()
    {
        Notification::fake();

        $this->seed();

        $peserta = Peserta::factory()->rolePeserta()->create();

        $this->actingAs($peserta,'peserta');

        $this->postJson(route('peserta.reset-password',['email'=>$peserta->email]));

        Notification::assertSentTo($peserta,ResetPassword::class);

    }
}
