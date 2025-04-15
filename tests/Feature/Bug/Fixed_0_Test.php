<?php

namespace Tests\Feature\Bug;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class Fixed_0_Test extends TestCase
{
    public function test_bug_1()
    {
        $loginSuper = route('super.login.create');

        $loginAdmin = route('admin.login.create');

        $this->get(route('super.dashboard'))->assertRedirect($loginSuper);

        $this->get(route('admin.dashboard'))->assertRedirect($loginAdmin);

        $this->getJson(route('super.admins.index'))->assertStatus(401)->assertJson(['message'=>__('auth.failed')]);

    }
}
