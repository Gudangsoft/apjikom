<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ManagePesertaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_bisa_buat_akun_peserta()
    {

        $this->markTestSkipped();

        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);

        $peserta = [
            'name'=>'john doe',
            'email'=>'johndoe@mail.com'
        ];

        $this->postJson(route('admin.pesertas.store'),$peserta)->assertCreated();

        $this->assertDatabaseHas('peserta',$peserta);
    }
}
