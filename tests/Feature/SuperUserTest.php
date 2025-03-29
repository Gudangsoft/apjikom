<?php

namespace Tests\Feature;

use App\Models\Peserta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use function PHPSTORM_META\map;

class SuperUserTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('app:startup');
    }
    
    public function test_pertama_kali_setting_aplikasi_harus_ada_superuser()
    {
        $this->assertDatabaseHas('roles',['name'=>'superuser']);

        $this->assertDatabaseHas('users',['username'=>'superuser']);
    }

    public function test_saat_pertama_kali_dijalankan_superuser_login_dengan_password_superuser()
    {
        $this->post(route('super.login.store'),[
            "username"=>"superuser",
            "password"=>"superuser"
        ])->assertRedirect(route('super.dashboard'));

    }

    public function test_superuser_bisa_create_admin_user()
    {
        $adminuser = [
            'name'=>'Anita',
            'username'=>'admin',
            'password'=>'admin'
        ];

        $this->as_superuser();
        
        $this->postJson(route('super.admin.store'),$adminuser)->assertCreated();

    }

    public function test_superuser_bisa_lihat_list_admin()
    {
        User::factory(20)->roleAdmin()->create();

        $this->as_superuser();

        $this->get(route('super.admin.index'))->assertJsonCount(10,'data');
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

        $this->patchJson(route('super.admin.update',$db->id),$admin)->assertStatus(204);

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

        $this->patchJson(route('super.admin.update',$db->id),$admin)->assertStatus(204);

        $this->assertDatabaseHas('users',$admin);        
    }

    public function test_superuser_list_data_role()
    {
        $this->as_superuser();

        $this->getJson(route('super.role.index'))->assertJsonCount(2,'data');
    }

    public function test_superuser_list_data_group_permission()
    {
        $this->as_superuser();

        $this->getJson(route('super.group.index'))->assertJsonCount(2,'data');
    }

    public function test_superuser_bisa_list_peserta_untuk_permission()
    {
        $this->as_superuser();

        Peserta::factory(5)->rolePeserta()->create();

        $this->getJson(route('peserta.index'))->assertJsonCount(5,'data');
    }

}
