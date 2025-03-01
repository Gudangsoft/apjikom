<?php

namespace Tests\Feature;

use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_buat_tiga_roles_default(): void
    {
        $this->seed(RoleSeeder::class);

        $this->assertDatabaseCount('roles',3);

        $this->assertDatabaseHas('roles',['name'=>'superuser']);
    }
}
