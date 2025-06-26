<?php

namespace Tests\Feature\Admin\Asosiasi;

use App\Models\Account;
use App\Models\Asosiasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AccountJoinAsosiasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_join_asosiasi()
    {
        $this->markTestSkipped('belum perlu');

        $this->seed();

        $asosiasi = Asosiasi::factory()->create();

        /** @var \Illuminate\Contracts\Auth\Authenticatable $account **/ 
        $account = Account::factory()->create();

        $this->actingAs($account,'account');

    }
}
