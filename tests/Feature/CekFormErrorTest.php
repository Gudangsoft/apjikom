<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CekFormErrorTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_superuser_dengan_username_sembarangan(): void
    {
        $this->artisan('app:startup');

        $this->post(route('super.login.store'),[
            "username"=>"super",
            "password"=>"superuser"
        ])->assertSessionHasErrors(['alert']);
    }
}
