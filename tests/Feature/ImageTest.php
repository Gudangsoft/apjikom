<?php

namespace Tests\Feature;

use App\Models\Asosiasi;
use App\Models\Image;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_save_image_user()
    {
        $this->artisan('startup dev');

        $user = User::first();

        $imageFile = 'random.jpg';

        $this->actingAs($user);

        $fullpath = $user->storagePath().DIRECTORY_SEPARATOR.$imageFile;
        
        $user->savedImage($fullpath);
        $user->savedImage($fullpath);
        $user->savedImage($fullpath);

        $this->assertDatabaseCount('images',3);

    }

    public function test_save_image_asosiasi()
    {
        $this->artisan('startup dev');

        $user = User::first();

        $this->actingAs($user);

        $imageFile = 'random.jpg';

        $asosiasi = Asosiasi::factory()->withTipe()->create();

        $fullpath = $asosiasi->storagePath().DIRECTORY_SEPARATOR.$imageFile;

        $asosiasi->savedImageEditor($fullpath,'deskripsi');

        $this->assertStringContainsString(date('Ymd'),Image::first()->filename);

    }

    public function test_duplikasi_saat_rename()
    {
        $this->artisan('startup dev');

        $user = User::first();

        $this->actingAs($user);

        $image = $user->image()->create([
            'path'=>'random',
            'upload_by'=>$user->id,
            'filename'=>'default'
        ]);

        $imageUser = $user->refresh()
            ->image()
            ->where('id',$image->id)
            ->first();
        $this->assertTrue($imageUser->renameImage('default'));


        $newImage = $user->image()->create([
            'path'=>'random',
            'upload_by'=>$user->id,
            'filename'=>'random'
        ]);

        $renameNewImage = $user->refresh()
            ->image()
            ->where('id',$newImage->id)
            ->first();

        $this->assertFalse($renameNewImage->renameImage('default'));

    }

}
