<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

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

        $this->get(route('super.admin.index'))->assertJsonCount(15,'data');
    }

}
