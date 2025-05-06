<?php

namespace Tests\Feature\Admin;

use App\Models\Asosiasi;
use App\Models\Image;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ManageAsosiasiTest extends TestCase
{
    use RefreshDatabase;
    
    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);
    }

    public function test_admin_bisa_merubah_status_asosiasi()
    {
        $asosiasi = Asosiasi::factory()->withTipe()->create();

        $data = [
            'status'=>false
        ];

        $this->postJson(route('admin.asosiasi-status',[$asosiasi->id]),$data)->assertNoContent();

        $this->assertFalse(!!$asosiasi->refresh()->status);
    }

    public function test_admin_bisa_update_logo_asosiasi()
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk=Storage::fake('assets');

        $asosiasi = Asosiasi::factory()->withTipe()->create();

        $data = [
            'image'=>UploadedFile::fake()->image('logo.jpg',250,250)
        ];

        $response = $this->postJson(route('admin.update-logo',[$asosiasi->id]),$data);

        $response->assertStatus(202);

        $filename = basename($response['message']);

        $asosiasi->refresh();

        $disk->assertExists($asosiasi->imagePath()."/$filename");

        $this->assertDatabaseHas('images',['id'=>$asosiasi->takeLogo()->first()->id]);

        /** Jika ada timpa logonya */

        $data['image']=UploadedFile::fake()->image('logoBaru.png',250,250);

        $timpa = $this->postJson(route('admin.update-logo',[$asosiasi->id]),$data);

        $this->assertDatabaseCount('images',1);

        $disk->assertExists($asosiasi->imagePath().DIRECTORY_SEPARATOR.basename($timpa['message']));

        $disk->assertMissing($asosiasi->imagePath()."/$filename");
    }

    public function test_admin_update_asosiasi_upload()
    {

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::fake('assets');

        $asosiasi = Asosiasi::factory()->withTipe()->create();

        $deletedImage = $this->postJson(route('admin.texteditor-upload',['asosiasi',$asosiasi]),[
            'image'=>UploadedFile::fake()->image('photo.jpg',2000,1000)
        ]);

        $image = $this->postJson(route('admin.texteditor-upload',['asosiasi',$asosiasi]),[
            'image'=>UploadedFile::fake()->image('photo.jpg',100,100)
        ]);

        $fileImage = env('APP_URL')."/assets/".$asosiasi->imagePath().DIRECTORY_SEPARATOR.basename($image['message']);

        $raw = $asosiasi->getRawOriginal();

        change_key($raw,'tipe_asosiasi_id','tipe_asosiasi');

        $form = Arr::only($raw,['nama','pemilik','kontak','tipe_asosiasi','kontak']);

        $form['deskripsi']=<<<TEXT
        Pemuda pancasila adalaha suatu organisasi ![Logo pemuda pancasla]($fileImage) dari sesuatu yang sudah dijelaskan sebelumnya bahwa hanya
        segelintir orang yang mampu [Google](https://google.com) dan bisa berinteraksi langsung dengan masyarakat  ![twitboms](http://panter.com/urkd.jpg)
        TEXT;

        $this->putJson(route('admin.asosiasi.update',[$raw['id']]),$form)->assertStatus(204);

        $missing = $asosiasi->imagePath().DIRECTORY_SEPARATOR.basename($deletedImage['message']);

        $disk->assertMissing($missing);

    }

    public function test_admin_bisa_buat_asosiasi()
    {

        $data = Asosiasi::factory()->withTipe()->raw();

        $data['tipe_asosiasi']=$data['tipe_asosiasi_id'];

        $response = $this->postJson(route('admin.asosiasi.store'),$data);

        $response->assertStatus(202);

        $response->assertSee('id');
    }

    public function test_admin_bisa_list_tipe_asosiasi()
    {

        $this->getJson(route('admin.asosiasi-tipe'))->assertJsonCount(2,'data');
    }

    public function test_admin_bisa_list_asosiasi()
    {
        Asosiasi::factory(20)->withTipe()->create();

        $this->getJson(route('admin.asosiasi.index'))->assertJsonCount(10,'data');

        $this->getJson(route('admin.asosiasi.index').'?per_page=20')->assertJsonCount(20,'data');

    }

    public function test_admin_upload_image_di_asosiasi()
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::fake('assets');

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $asosiasi = Asosiasi::factory()->withTipe()->create();

        /** Ganti resolusi jadi besar/kecil */
        $response = $this->postJson(route('admin.texteditor-upload',['asosiasi',$asosiasi]),[
            'image'=>UploadedFile::fake()->image('photo.jpg',2000,1000)
        ])->assertStatus(202)
        ->assertSee('message');

        $this->assertDatabaseCount('images',2);

        $this->assertDatabaseHas('images',['imageable_id'=>Auth::user()->id,'category'=>'user_upload']);

        $path = basename($response['message']);

        $disk->assertExists($asosiasi->imagePath()."/$path");

        $disk->assertExists($user->imagePath()."/$path");
    }

    public function test_admin_bisa_copy_image_ke_asosiasi()
    {

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::fake('assets');

        $fileName = Str::random(10).'.jpg';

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
