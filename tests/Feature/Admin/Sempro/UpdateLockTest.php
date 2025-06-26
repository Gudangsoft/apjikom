<?php

namespace Tests\Feature\Admin\Sempro;

use App\Models\Asosiasi;
use App\Models\Sempro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UpdateLockTest extends TestCase
{

    use RefreshDatabase;

    public function test_admin_kunci_sempro()
    {
        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $asosisasi = Asosiasi::factory()->create();

        $asosisasi->admin()->attach($admin->id);

        $sempro = Sempro::factory()->create([
            'asosiasi_id'=>$asosisasi->id,
            'tgl_buka'=>now()->subDays(7)->format('d-m-Y'),
            'tgl_selesai'=>now()->addDays(30)->format('d-m-Y')
        ]);

        $this->actingAs($admin);

        $data = [
            'lock'=>false
        ];

        $this->postJson(route('admin.sempro-lock',[$sempro->id]),$data)->assertNoContent();

        $this->assertFalse(!!$sempro->refresh()->kunci_sempro);
    }
}
