<?php

namespace Tests\Feature\Account\Asosiasi;

use App\Enum\ActivityMember;
use App\Models\Account;
use App\Models\Asosiasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ReactivateMemberTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_minta_perpanjangan_keanggotaan()
    {
        $this->withExceptionHandling();

        $this->seed();

        /** @var \Illuminate\Contracts\Auth\Authenticatable  **/ 
        $account =Account::factory()->create();

        $asosiasi = Asosiasi::factory()->create();

        $this->actingAs($account,'account');

        /** Not Expired */

        $asosiasi->account()->attach($account->id);

        $this->getJson(route('account.asosiasi-reactivate',[$asosiasi]))->assertStatus(202);

        /** Expired */

        $asosiasi->account()->updateExistingPivot($account->id,[
            'validate_at'=>'2024-05-01',
            'valid_until'=>'2024-11-01',
            'joined_at'=>'2024-05-01'
        ]);

        $this->getJson(route('account.asosiasi-reactivate',[$asosiasi]))->assertCreated();

        /** sudah request account request lagi */
        
        $this->getJson(route('account.asosiasi-join',[$asosiasi]))->assertNoContent();
        
        $this->assertDatabaseHas('member_asosiasi',['revalidate_at'=>now()->format('Y-m-d')]);

        $this->assertDatabaseHas('member_activity',['action'=>ActivityMember::WANT_REVALIDATE->value]);

        $this->assertDatabaseHas('activity_log',['action'=>ActivityMember::WANT_REVALIDATE->value,'subject_id'=>$asosiasi->id]);

        $this->assertDatabaseHas('member_notification',['account_id'=>$account->id,'action'=>ActivityMember::WANT_REVALIDATE->value]);
    }
}
