<?php

namespace Tests\Feature\Admin\Member;

use App\Enum\ActivityMember;
use App\Models\Account;
use App\Models\Asosiasi;
use App\Models\MemberActivity;
use App\Models\MemberNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApproveMemberTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_bisa_menyetujui_member_untuk_join_asosiasi()
    {
        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);

        $asosiasi = Asosiasi::factory()->create([
            'keanggotaan'=>24
        ]);

        $asosiasi->admin()->attach($admin->id);

        $account = Account::factory()->create();

        $account->asosiasi()->attach([$asosiasi->id]);

        $asosiasi->memberNotification()->create([
            'account_id'=>$account->id,
            'action'=>ActivityMember::WANT_JOIN->value,
        ]);

        $this->getJson(route('admin.member-approve',[$asosiasi,$account]))->assertStatus(201);
        
        $this->getJson(route('admin.member-approve',[$asosiasi,$account]))->assertStatus(204);

        $this->assertDatabaseHas('member_asosiasi',[
            'account_id'=>$account->id,
            'valid_until'=>now()->addMonths($asosiasi->keanggotaan)->format('Y-m-d')
        ]);

        $this->assertCount(1,$asosiasi->memberActive()->get());

        $this->assertDatabaseHas('member_activity',[
            'subject_id'=>$asosiasi->id,
            'account_id'=>$account->id,
            'action'=>ActivityMember::JOIN_ASOSIASI->value
        ]);

        $this->assertDatabaseEmpty('member_notification');
    }
}
