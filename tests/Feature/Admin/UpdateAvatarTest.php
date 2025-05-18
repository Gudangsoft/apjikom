<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class UpdateAvatarTest extends TestCase
{

    use RefreshDatabase;
    
    public function test_admin_update_avatar()
    {
        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);

        $data =[
            'image'=>UploadedFile::fake()->image('avatar.jpg',256,320)
        ];

        $response = $this->postJson(route('admin.update-avatar'),$data);

        $this->assertDatabaseCount('pictures',1);

    }
}
