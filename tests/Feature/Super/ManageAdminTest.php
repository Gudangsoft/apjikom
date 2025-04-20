<?php

namespace Tests\Feature\Super;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ManageAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        User::factory()->super()->create();
    }

    public function test_superuser_bisa_create_admin_user()
    {

        $adminuser = [
            'name'=>'Anita',
            'username'=>'admin',        
        ];

        $this->as_superuser();
        
        $this->postJson(route('super.admins.store'),$adminuser)->assertCreated();

    }

    public function test_superuser_bisa_lihat_list_admin()
    {
        User::factory(20)->roleAdmin()->create();

        $this->as_superuser();

        $this->get(route('super.admins.index'))->assertJsonCount(10,'data');
    }

    public function test_superuser_bisa_update_data_admin()
    {
        $admin = [
            'name'=>'admin',
            'username'=>'admin'
        ];

        $db = User::factory()->roleAdmin()->create($admin);
        
        $admin['username']='adminchanged';

        $this->as_superuser();

        $this->patchJson(route('super.admins.update',$db->id),$admin)->assertStatus(204);

        $this->assertDatabaseHas('users',$admin);
    }

    public function test_superuser_update_hanya_namanya()
    {
        $admin = [
            'name'=>'admin',
            'username'=>'admin'
        ];

        $db = User::factory()->roleAdmin()->create($admin);

        unset($admin['username']);

        $this->as_superuser();

        $this->patchJson(route('super.admins.update',$db->id),$admin)->assertStatus(204);

        $this->assertDatabaseHas('users',$admin);        
    }

    public function test_superuser_bisa_reset_pasword_admin()
    {
        $admin = User::factory()->roleAdmin()->create();

        $data = [
            'user'=>$admin->id,
            'password'=>'administrator'
        ];

        $this->as_superuser();
        
        $this->postJson(route('super.reset-password-user'),$data)->assertStatus(204);

        $admin->refresh();

        $this->assertTrue(Hash::check($data['password'],$admin->password));
    }
}
