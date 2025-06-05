<?php

namespace Tests\Feature\Account\Sempro;

use App\Models\Account;
use App\Models\Asosiasi;
use App\Models\Peserta;
use App\Models\Sempro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class JoinSemproTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        /** @var \Illuminate\Contracts\Auth\Authenticatable $account **/ 
        $account = Account::factory()->create();

        $this->actingAs($account);
    }

    public function test_member_bisa_join_sempro()
    {
        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->account()->attach(Auth::user()->id,[
            'validate_at'=>today(),
            'valid_until'=>today()->addMonths(1)
        ]);

        $sempro = Sempro::factory()->create([
            'asosiasi_id'=>$asosiasi->id,
            'tgl_buka'=>now()->format('d-m-Y'),
            'tgl_selesai'=>now()->addMonths(5)->format('d-m-Y'),
            'member'=>10000,
            'non_member'=>50000
        ]);

        $this->getJson(route('account.sempro-join',[$sempro->id]))->assertCreated();

        $this->getJson(route('account.sempro-join',[$sempro->id]))->assertNoContent();

        $this->assertDatabaseHas('peserta',[
            'account_id'=>Auth::user()->id,
            'sempro_id'=>$sempro->id,
            'is_member'=>1,
            'amount'=>10000
        ]);
    }

    public function test_non_member_bisa_join_sempro()
    {
        $asosiasi = Asosiasi::factory()->create();

        $sempro = Sempro::factory()->create([
            'asosiasi_id'=>$asosiasi->id,
            'tgl_buka'=>now()->format('d-m-Y'),
            'tgl_selesai'=>now()->addMonths(5)->format('d-m-Y'),
            'member'=>10000,
            'non_member'=>50000
        ]);

        $this->getJson(route('account.sempro-join',[$sempro->id]))->assertCreated();

        $this->getJson(route('account.sempro-join',[$sempro->id]))->assertNoContent();

        $this->assertDatabaseHas('peserta',[
            'account_id'=>Auth::user()->id,
            'sempro_id'=>$sempro->id,
            'is_member'=>0,
            'amount'=>50000
        ]);
        
    }

    public function test_member_join_sempro_yang_sudah_penuh()
    {
        $asosiasi = Asosiasi::factory()->create();

        $sempro = Sempro::factory()->create([
            'asosiasi_id'=>$asosiasi->id,
            'tgl_buka'=>now()->format('d-m-Y'),
            'tgl_selesai'=>now()->addMonths(5)->format('d-m-Y'),
            'member'=>10000,
            'non_member'=>50000,
            'kouta'=>1
        ]);

        Peserta::factory()->verified()->create([
            'account_id'=>Account::factory()->create()->id,
            'sempro_id'=>$sempro->id
        ]);

        $this->getJson(route('account.sempro-join',[$sempro->id]))->assertStatus(202);
    }

    public function test_member_join_sempro_yang_terkunci()
    {
        $asosiasi = Asosiasi::factory()->create();

        $sempro = Sempro::factory()->create([
            'asosiasi_id'=>$asosiasi->id,
            'kunci_sempro'=>true,
            'tgl_buka'=>now()->format('d-m-Y'),
            'tgl_selesai'=>now()->addMonths(5)->format('d-m-Y')
        ]);

        $this->getJson(route('account.sempro-join',[$sempro->id]))->assertStatus(202);
    }

    public function test_member_join_sempro_yang_expired()
    {
        $asosiasi = Asosiasi::factory()->create();

        $sempro = Sempro::factory()->create([
            'asosiasi_id'=>$asosiasi->id,
            'tgl_buka'=>now()->subYears(1)->subMonths(2)->format('d-m-Y'),
            'tgl_selesai'=>now()->subYears(1)->format('d-m-Y')
        ]);

        $this->getJson(route('account.sempro-join',[$sempro->id]))->assertStatus(202);
    }
}
