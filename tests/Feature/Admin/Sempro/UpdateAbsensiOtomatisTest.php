<?php

namespace Tests\Feature\Admin\Sempro;

use App\Models\Asosiasi;
use App\Models\Sempro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UpdateAbsensiOtomatisTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_mengaktifkan_sistem_absensi_otomatis()
    {
        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $asosisasi = Asosiasi::factory()->create();

        $asosisasi->admin()->attach($admin->id);

        $sempro = Sempro::factory()->create([
            'asosiasi_id'=>$asosisasi->id,
            'absensi'=>true
        ]);

        $this->actingAs($admin);

        $data = [
            'open_at'=>now('Asia/Jakarta')->format('Y-m-d H:i'),
            'close_at'=>now('Asia/Jakarta')->addMinutes(20)->format('Y-m-d H:i')
        ];

        $this->postJson(route('admin.sempro-absensi-otomatis',[$sempro]),$data)->assertNoContent();

        $this->assertDatabaseHas('sempro',[
            'id'=>$sempro->id,
            'absensi_open_at'=>$data['open_at'],
            'absensi_close_at'=>$data['close_at']
        ]);
    }
}
