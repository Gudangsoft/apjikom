<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SuperuserAuthenticationTest extends TestCase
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
}
