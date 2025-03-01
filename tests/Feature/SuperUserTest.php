<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SuperUserTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('app:startup');
    }

    protected function as_superuser(){
        $user= User::factory()->makeOne([
            "name"=>"Superuser",
            "username"=>"superuser",
            "password"=>Hash::make('superuser'),
            "role_id"=>1
        ]);

        $this->actingAs($user);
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
            'name'=>'Admin 1',
            'username'=>'admin',
            'password'=>'admin'
        ];
        
        $this->markTestIncomplete('ngantuk wis an');

        $this->postJson(route('super.admin.store'),$adminuser)->assertSessionHasAll(['info']);

    }

}
