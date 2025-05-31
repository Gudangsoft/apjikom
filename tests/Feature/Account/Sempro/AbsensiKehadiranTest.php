<?php

namespace Tests\Feature\Account\Sempro;

use App\Models\Account;
use App\Models\Peserta;
use App\Models\Sempro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AbsensiKehadiranTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        /** @var \Illuminate\Contracts\Auth\Authenticatable $john **/ 
        $john = Account::factory()->create();

        $this->actingAs($john);
    }

    public function test_absensi_peserta_dengan_absensi_manual()
    {

        $sempro = Sempro::factory()->create([
            'absensi'=>true,
            'absensi_manual'=>true
        ]);

        $peserta = Peserta::factory()->verified()->create([
            'account_id'=>Auth::user()->id,
            'sempro_id'=>$sempro->id,
        ]);

        $this->getJson(route('account.sempro-absen',[$sempro]))->assertCreated();

        $this->assertNotNull($peserta->refresh()->absen_at);
    }

    public function test_absensi_peserta_dengan_absensi_otomatis()
    {

        $sempro = Sempro::factory()->create([
            'absensi'=>true,
            'absensi_open_at'=>now(),
            'absensi_close_at'=>now()->addMinutes(20)
        ]);

        $peserta = Peserta::factory()->verified()->create([
            'account_id'=>Auth::user()->id,
            'sempro_id'=>$sempro->id,
        ]);

        $this->getJson(route('account.sempro-absen',[$sempro]))->assertCreated();

        $this->assertNotNull($peserta->refresh()->absen_at);

    }
}
