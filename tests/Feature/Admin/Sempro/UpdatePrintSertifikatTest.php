<?php

namespace Tests\Feature\Admin\Sempro;

use App\Models\Asosiasi;
use App\Models\Sempro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UpdatePrintSertifikatTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_mengubah_status_cetak_sertifikat()
    {
        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);

        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach($admin->id);

        $sempro = Sempro::factory()->create([
            'asosiasi_id'=>$asosiasi->id,
            'tgl_buka'=>now()->format('d-m-Y'),
            'sertifikat_sempro'=>'default',
            'tgl_selesai'=>now()->format('d-m-Y')
        ]);

        $data = [
            'status'=>true
        ];

        $this->assertFalse((bool)$sempro->refresh()->cetak_sertifikat);

        $this->postJson(route('admin.sempro-print-sertifikat',[$sempro]),$data)->assertNoContent();

        $this->assertTrue((bool)$sempro->refresh()->cetak_sertifikat);
        
    }
}
