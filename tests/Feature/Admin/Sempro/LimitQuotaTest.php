<?php

namespace Tests\Feature\Admin\Sempro;

use App\Models\Asosiasi;
use App\Models\Sempro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class LimitQuotaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_bisa_membatasi_jumlah_peserta()
    {
        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $asosisasi = Asosiasi::factory()->create();

        $asosisasi->admin()->attach($admin->id);

        $sempro = Sempro::factory()->create([
            'asosiasi_id'=>$asosisasi->id
        ]);

        $this->actingAs($admin);

        $data = [
            'limit'=>10
        ];

        $this->postJson(route('admin.sempro-quota',[$sempro->id]),$data)->assertNoContent();

        $this->assertEquals($sempro->refresh()->kouta,10);

    }
}
