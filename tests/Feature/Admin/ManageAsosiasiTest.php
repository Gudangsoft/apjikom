<?php

namespace Tests\Feature\Admin;


use App\Models\Asosiasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ManageAsosiasiTest extends TestCase
{
    use RefreshDatabase;
    
    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);
    }

    public function test_admin_bisa_list_asosiasi_yang_dikelolanya()
    {
        Asosiasi::factory(2)->withTipe()->create();

        $asosiasi = Asosiasi::first();

        $admin  = Auth::user();

        $asosiasi->admin()->attach([$admin->id]);

        $this->getJson(route('admin.asosiasi.index'))->assertJsonCount(1,'data');

    }
}
