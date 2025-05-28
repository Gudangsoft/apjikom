<?php

namespace Tests\Feature\Admin\Config;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminConfigurationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_hapus_konfigurasi()
    {
        $this->seed();

        $user = User::factory()->roleAdmin()->create();

        $this->actingAs($user);

        $data = [
            'key'=>'default_asosiasi',
            'value'=>Str::ulid()
        ];

        $this->postJson(route('admin.set-config'),$data)->assertStatus(201);

        $this->deleteJson(route('admin.remove-config',['config'=>'default_asosiasi']))->assertStatus(204);

    }

    public function test_admin_simpan_konfigurasi()
    {
        $this->seed();

        $user = User::factory()->roleAdmin()->create();

        $this->actingAs($user);

        $data = [
            'key'=>'default_asosiasi',
            'value'=>Str::ulid()
        ];

        $this->postJson(route('admin.set-config'),$data)->assertStatus(201);

        $this->postJson(route('admin.set-config'),$data)->assertStatus(201);

        $data['value']='changed';

        $this->postJson(route('admin.set-config'),$data)->assertStatus(201);

        $this->assertDatabaseHas('user_configuration',[
            'value'=>'changed'
        ]);

        $this->assertDatabaseCount('user_configuration',1);
    }

    public function test_admin_ambil_konfigurasi()
    {
        $this->withoutExceptionHandling();

        $this->seed();

        $user=User::factory()->roleAdmin()->create();
        
        $this->actingAs($user);

        $data = [
            'key'=>'default_asosiasi',
            'value'=>'asosiasi'
        ];

        $this->postJson(route('admin.set-config'),$data)->assertStatus(201);

        $this->getJson(route('admin.get-config',['config'=>'default_asosiasia']))->assertStatus(202);

        $this->getJson(route('admin.get-config',['config'=>'default_asosiasi']))->assertSee('message');

    }
}
