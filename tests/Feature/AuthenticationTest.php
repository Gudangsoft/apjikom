<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('app:startup');
    }

    public function test_superuser_bisa_akses_ke_admin_dan_dashboardnya()
    {
        // $this->withoutExceptionHandling();

        $this->as_superuser();

        // $this->get(route('super.dashboard'))->dump();

        // $this->getJson(route('admin.dashboard'))->dd();


    }
}
