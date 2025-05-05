<?php

namespace Tests\Feature\Admin;

use App\Models\Asosiasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ManageSemproTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);
    }

    public function test_admin_list_asosiasi()
    {
        Asosiasi::factory(30)->create([
            'tipe_asosiasi_id'=>1
        ]);

        Asosiasi::factory()->create([
            'tipe_asosiasi_id'=>2,
            'nama'=>'tester'
        ]);

        $this->getJson(route('admin.sempro-asosiasi'))->assertJsonCount(15,'message');

        $response = $this->getJson(route('admin.sempro-asosiasi',['q'=>'tester']));

        $response->assertSee('tester');
    }
}
