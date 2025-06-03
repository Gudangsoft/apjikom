<?php

namespace Tests\Feature\Admin\Sempro;

use App\Models\Account;
use App\Models\Asosiasi;
use App\Models\Peserta;
use App\Models\Sempro;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PrintSertifikatPesertaTest extends TestCase
{

    use RefreshDatabase;

    public function test_admin_print_sertifikat_peserta()
    {
        $this->seed();

        $asosiasi = Asosiasi::factory()->create();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);

        $john = Account::factory()->create();

        $asosiasi->account()->attach($john->id);

        $sempro = Sempro::factory()->create([
            'asosiasi_id'=>$asosiasi->id,
            'tgl_selesai'=>Carbon::now()->subDays(1)->format('d-m-Y'),
            'sertifikat_sempro'=>'default'
        ]);

        $peserta = Peserta::factory()->verified()->create([
            'sempro_id'=>$sempro->id,
            'account_id'=>$john->id
        ]);

        /** Jika admin tidak punya hak asosiasi jangan */

        $this->get(route('admin.peserta-print-sertifikat',[$peserta]))->assertStatus(401);
        
        // $asosiasi->admin()->attach($admin->id);
        
        // $this->get(route('admin.peserta-print-sertifikat',[$peserta]));
    }
}
