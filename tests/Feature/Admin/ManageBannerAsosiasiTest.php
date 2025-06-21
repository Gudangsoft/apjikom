<?php

namespace Tests\Feature\Admin;

use App\Facades\Utils;
use App\Http\Requests\BannerRequest;
use App\Models\Asosiasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class ManageBannerAsosiasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp():void
    {
        parent::setUp();

        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);
    }

    public function test_admin_tambah_banner()
    {

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::fake('assets');

        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $data = [
            'image'=>UploadedFile::fake()->image('banner.png',1400,800),
            'caption'=>fake()->words(3,true),
            'url'=>fake()->url(),
            'url_text'=>fake()->words(5,true)
        ];

        $this->postJson(route('admin.banner-asosiasi.store',[$asosiasi]),$data)->assertStatus(201);

        $disk->assertExists($asosiasi->refresh()->banner()->first()->image);
        
    }

    public function test_admin_hapus_banner()
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::fake('assets');

        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $image = UploadedFile::fake()->image('banner.jpg',100,100);

        $path = Utils::saveGraphicToAsset($image,$asosiasi->storagePath());

        $banner = $asosiasi->banner()->create([
            'image'=>$path,
            'link'=>$disk->url($path),
            'url_text'=>fake()->words(5,true)
        ]);

        $disk->assertExists($banner->image);

        $this->deleteJson(route('admin.banner-asosiasi.destroy',[$banner]))->assertNoContent();

        $disk->assertMissing($banner->image);

        $this->assertDatabaseEmpty('web_banner');
    }

    public function test_admin_update_banner()
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::fake('assets');
        
        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $banner = $asosiasi->banner()->create([
            'link'=>'default',
            'image'=>'default'
        ]);

        $data = [
            'url'=>fake()->url(),
            'url_text'=>fake()->words(3,true),
            'caption'=>fake()->words(5,true)
        ];

        $this->putJson(route('admin.banner-asosiasi.update',[$banner]),$data)->assertNoContent();

        $this->assertDatabaseHas('web_banner',$data);

    }

    public function test_url_optional_wajib()
    {

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::fake('assets');
        
        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $banner = $asosiasi->banner()->create([
            'link'=>'default',
            'image'=>'default'
        ]);

        $data = [
            // 'url'=>fake()->url(),
            'url_text'=>fake()->words(3,true),
            'caption'=>fake()->words(5,true)
        ];

        $this->putJson(route('admin.banner-asosiasi.update',[$banner]),$data)->assertJsonValidationErrorFor('url');

    }
}
