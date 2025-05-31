<?php

namespace Tests\Feature\Account\Sempro;

use App\Models\Account;
use App\Models\Peserta;
use App\Models\Sempro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PrintSertifikatTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_cetak_sertifikat()
    {
        $this->markTestSkipped('templates belum dibuat');

        $this->seed();

        /** @var \Illuminate\Contracts\Auth\Authenticatable $john **/ 
        $john = Account::factory()->create();

        $this->actingAs($john);

        $sempro = Sempro::factory()->create([
            'cetak_sertifikat'=>true
        ]);

        Peserta::factory()->create([
            'account_id'=>$john->id,
            'sempro_id'=>$sempro->id,
            'payment_at'=>now(),
            'payment_validate_at'=>now(),
            'approve_by'=>'default'
        ]);

        $this->getJson(route('account.sempro-sertifikat',[$sempro]))->assertNoContent();
    }
}
