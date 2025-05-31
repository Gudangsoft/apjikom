<?php

namespace Tests\Feature\Admin\Sempro;

use App\Models\Asosiasi;
use App\Models\Sempro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UpdateSistemAbsensiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_mengaktifkan_sistem_absensi()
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
            'status'=>true
        ];

        $this->postJson(route('admin.sempro-absensi-setting',[$sempro]),$data)->assertNoContent();

        $this->assertTrue((bool)$sempro->refresh()->absensi);
    }
}
