<?php

namespace Tests\Feature\Account\Asosiasi;

use App\Enum\ActivityMember;
use App\Models\Account;
use App\Models\ActivityRecord;
use App\Models\Asosiasi;
use App\Models\MemberActivity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class JoinAsosiasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_gabung_member()
    {
        $this->seed();

        /** @var \Illuminate\Contracts\Auth\Authenticatable  **/ 
        $account =Account::factory()->create();

        $asosiasi = Asosiasi::factory()->create();

        $this->actingAs($account,'account');

        $response = $this->getJson(route('account.asosiasi-join',[$asosiasi]));
        
        $response->assertStatus(201);

        /** sudah jadi member request lagi */

        $response2 = $this->getJson(route('account.asosiasi-join',[$asosiasi]));

        $response2->assertStatus(204);

        $this->assertCount(1,$account->asosiasi);

        $this->assertDatabaseHas('member_activity',['account_id'=>$account->id,'action'=>ActivityMember::WANT_JOIN->value]);

        $this->assertDatabaseHas('activity_log',['subject_id'=>$asosiasi->id,'actor_id'=>$account->id,'action'=>ActivityMember::WANT_JOIN->value]);

        $this->assertDatabaseHas('member_notification',['account_id'=>$account->id,'action'=>ActivityMember::WANT_JOIN->value]);

    }
    
}
