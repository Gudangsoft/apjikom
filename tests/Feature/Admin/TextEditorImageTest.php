<?php

namespace Tests\Feature\Admin;

use App\Models\Asosiasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class TextEditorImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_upload_image_dari_texteditor()
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::fake('assets');

        $this->artisan('startup dev');

        $this->actingAs(User::first());

        $data = [
            'image'=>UploadedFile::fake()->image('photo.jpg',200,200)
        ];

        $asosiasi = Asosiasi::factory()->withTipe()->create();

        $this->post(route('admin.texteditor-upload',['asosiasi',Str::ulid()]),$data)->assertNotFound();

        $this->post(route('admin.texteditor-upload',['asosiasi',$asosiasi->id]),$data)->assertStatus(202);
    }

    public function test_admin_copy_image_dari_text_editor_acak()
    {
        $this->artisan('startup dev');

        $this->actingAs(User::first());

        $asosiasi = Asosiasi::factory()->withTipe()->create();

        $this->getJson(route('admin.texteditor-copy',['ada',Str::ulid(),Str::ulid()]))->assertNotFound();

        $this->getJson(route('admin.texteditor-copy',['asosiasi',Str::ulid(),Str::ulid()]))->assertNotFound();

        $this->getJson(route('admin.texteditor-copy',['asosiasi',$asosiasi->id,Str::ulid()]))->assertNotFound();
    }

    public function test_admin_copy_image_dari_texteditor()
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::fake('assets');
        
        $fileName = Str::random(10).'.jpg';

        $this->artisan('startup dev');

        $this->actingAs(User::first());
        
        /** @var App\Models\User */
        $user = Auth::user();
        
        $userPathFile = $user->imagePath()."/$fileName";
        
        $disk->putFileAs($user->imagePath(),UploadedFile::fake()->image($fileName,2000,100),$fileName);
        
        $image = $user->savedImage($userPathFile)->image()->first();
        
        $adminLain = User::factory()->roleAdmin()->create();
        
        $imageLain = $adminLain->savedImage($userPathFile)->image()->first();
        
        $asosiasi = Asosiasi::factory()->withTipe()->create();
        
        $this->getJson(route('admin.texteditor-copy',['asosiasi',$asosiasi,$imageLain]))->assertStatus(401);
        
        $this->getJson(route('admin.texteditor-copy',['asosiasi',$asosiasi,$image]))->assertStatus(202);
        
        $disk->assertExists($asosiasi->imagePath()."/$fileName");
    }
}
