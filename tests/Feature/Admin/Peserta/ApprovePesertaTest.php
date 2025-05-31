<?php

namespace Tests\Feature\Admin\Peserta;

use App\Models\Account;
use App\Models\Asosiasi;
use App\Models\Peserta;
use App\Models\Sempro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApprovePesertaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_verifikasi_peserta()
    {
        $this->seed();

        $asosiasi = Asosiasi::factory()->create();

        $sempro = Sempro::factory()->create([
            'asosiasi_id'=>$asosiasi->id
        ]);

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);

        $asosiasi->admin()->attach($admin->id);

        $john = Account::factory()->create();

        Peserta::factory()->create([
            'sempro_id'=>$sempro->id,
            'account_id'=>$john->id,
            'payment_at'=>now()
        ]);

        $this->getJson(route('admin.peserta-approve',[$sempro,$john]))->assertNoContent();


    }
}
