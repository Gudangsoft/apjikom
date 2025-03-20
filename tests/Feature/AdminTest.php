<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function userAdmin(){
        $this->artisan('app:startup');

        $roleAdmin = (new Role)->typeRole('admin')->getId();

        $admin = [
            'username'=>'admin',
            'password'=>'admin',
            'role_id'=>$roleAdmin
        ];

        $admin['name']='admin user';

        return User::create($admin);
        
    }

    public function test_admin_bisa_masuk_ke_sistem()
    {
        $this->userAdmin();

        $admin = [
            'username'=>'admin',
            'password'=>'admin'
        ];


        $this->post(route('admin.login.store'),$admin)->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_tidak_bisa_akses_ke_superuser_dashboard()
    {
        $this->userAdmin();

        $admin = [
            'username'=>'admin',
            'password'=>'admin'
        ];
        
        $this->post(route('super.login.store',$admin))->assertSessionHasErrors(['message'=>__('auth.failed')]);

        $this->assertFalse(Auth::check());
    }

    public function test_admin_bisa_buat_akun_peserta()
    {
        $admin = $this->userAdmin();

        $peserta = [
            'name'=>'john doe',
            'email'=>'johndoe@mail.com'
        ];

        $this->actingAs($admin);

        $this->postJson(route('admin.peserta.store'),$peserta)->assertCreated();

        $this->assertDatabaseHas('peserta',$peserta);
    }
}
