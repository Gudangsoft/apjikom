<?php

namespace Tests\Feature\Super;

use App\Models\Asosiasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ManageAdminAsosiasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->as_superuser();
    }

    public function test_super_tambah_admin_ke_asosiasi()
    {
        $asosiasi = Asosiasi::factory()->create();

        $admin = User::factory()->roleAdmin()->create();

        $this->getJson(route('super.asosiasi-add-admin',[$asosiasi,$admin]))->assertStatus(201);

        $this->getJson(route('super.asosiasi-add-admin',[$asosiasi,$admin]))->assertStatus(204);
    }

    public function test_super_hapus_admin_ke_asosiasi()
    {
        $asosiasi = Asosiasi::factory()->create();

        $admin = User::factory()->roleAdmin()->create();

        $admin2 = User::factory()->roleAdmin()->create();

        $asosiasi->admin()->attach([$admin->id,$admin2->id]);

        $this->deleteJson(route('super.asosiasi-remove-admin',[$asosiasi,$admin]))->assertStatus(204);

        $this->assertCount(1,$asosiasi->admin);

    }
}
