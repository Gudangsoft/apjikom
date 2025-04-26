<?php

namespace Tests\Feature\Admin;

use App\Models\Asosiasi;
use App\Models\Image;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ManageImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_list_library()
    {
        $this->seed();

        $admin = User::factory()->roleAdmin()->withImages(30)->create();

        $this->actingAs($admin);

        $response = $this->getJson(route('admin.libraries.index'));

        $response->assertJsonCount(10,'data');


    }

}
