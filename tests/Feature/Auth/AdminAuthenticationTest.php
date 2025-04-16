<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function userAdmin()
    {
        $this->seed();

        $admin = User::factory()->roleAdmin()->create([
            'password'=>'admin'
        ]);

        return ['username'=>$admin->username,'password'=>'admin'];
    }

    public function test_admin_login()
    {
        $this->withoutExceptionHandling();

        $admin = $this->userAdmin();

        $this->post(route('admin.login.store'),$admin)->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_admin_tidak_bisa_akses_ke_superuser_dashboard()
    {
        $this->userAdmin();

        $admin = [
            'username'=>'admin',
            'password'=>'admin'
        ];
        
        $this->post(route('super.login.store',$admin))->assertSessionHasErrors(['message'=>__('auth.failed')]);

        $this->assertGuest();
    }
}
