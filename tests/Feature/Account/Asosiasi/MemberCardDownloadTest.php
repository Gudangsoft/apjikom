<?php

namespace Tests\Feature\Account\Asosiasi;

use App\Models\Account;
use App\Models\Asosiasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MemberCardDownloadTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_download_kartu_anggota()
    {
        $this->seed();

        /** @var \Illuminate\Contracts\Auth\Authenticatable $john **/ 
        $john = Account::factory()->withDetail()->create();

        $this->actingAs($john);

        $asosiasi = Asosiasi::factory()->create([
            'kartu_anggota'=>'default'
        ]);

        $asosiasi->account()->attach($john->id,[
            'joined_at'=>now(),
            'validate_at'=>now(),
            'valid_until'=>now()->addMonths(2)
        ]);

        Pdf::shouldReceive('setPaper')
        ->once()
        ->with('a4', 'landscape')
        ->andReturnSelf();

        Pdf::shouldReceive('loadView')->once()->andReturnSelf();

        Pdf::shouldReceive('download')
            ->once()
            ->with('membercard.pdf')
            ->andReturn(response('PDF content'));

        $this->getJson(route('account.asosiasi-membercard-download',[$asosiasi]));
    }
}
