<?php

namespace Tests\Feature\Admin\Member;

use App\Enum\ActivityMember;
use App\Models\Account;
use App\Models\Asosiasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApproveReactivateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_bisa_perpanjang_anggota()
    {
        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);

        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach($admin->id);

        $account = Account::factory()->create();

        $account->asosiasi()->attach($asosiasi->id,[
            'revalidate_at'=>'2024-12-01',
            'valid_until'=>'2024-11-01',
            'validate_at'=>'2024-01-01',
            'joined_at'=>'2024-01-01'
        ]);

        $asosiasi->memberNotification()->create([
            'account_id'=>$account->id,
            'action'=>ActivityMember::WANT_REVALIDATE->value
        ]);

        $this->getJson(route('admin.member-approve-reactivate',[$asosiasi,$account]))->assertStatus(201);

        $this->assertDatabaseHas('member_activity',[
            'subject_id'=>$asosiasi->id,
            'account_id'=>$account->id,
            'action'=>ActivityMember::RENEW_MEMBER->value
        ]);

        $this->getJson(route('admin.member-approve-reactivate',[$asosiasi,$account]))->assertStatus(200);

        $asosiasi->refresh();

        $this->assertDatabaseHas('member_asosiasi',[
            'revalidate_at'=>null,
            'account_id'=>$account->id,
            'validate_at'=>now()->format('Y-m-d'),
            'valid_until'=>now()->addMonths($asosiasi->keanggotaan)->format('Y-m-d')
        ]);

        $this->assertDatabaseEmpty('member_notification');
    }
}
