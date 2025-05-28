<?php

namespace Tests\Feature\Admin;

use App\Facades\Utils;
use App\Models\Asosiasi;
use App\Models\Picture;
use App\Models\Sempro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ManageSemproTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);
    }

    public function test_admin_delete_sempro()
    {
        $asosiasi = Asosiasi::factory()->create();

        $sempro = Sempro::factory()->create([
            'asosiasi_id'=>$asosiasi->id
        ]);;

        $asosiasi->admin()->attach(Auth::user()->id);

        $this->deleteJson(route('admin.sempro.destroy',$sempro))->assertNoContent();

        $this->assertDatabaseCount('sempro',1);
    }

    public function test_admin_upload_sertifikat()
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        
        $disk = Storage::fake('assets');

        [$widthCertificate,$heightCertificate] = Utils::pictureSize('certificate');
        
        $data =[
            'image'=>UploadedFile::fake()->image('sertifikat.png',$widthCertificate,$heightCertificate)
        ];

        $asosiasi=Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $sempro= Sempro::factory()->create([
            'asosiasi_id'=>$asosiasi->id
        ]);

        $response = $this->postJson(route('admin.sempro-upload-sertifikat',[$sempro]),$data);

        $response->assertStatus(202);


    }

    public function test_admin_upload_brosur()
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */

        $disk = Storage::fake('assets');

        $data =[
            'image'=>UploadedFile::fake()->image('brosur.jpg',1200,900)
        ];

        $asosiasi=Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $sempro= Sempro::factory()->create([
            'asosiasi_id'=>$asosiasi->id
        ]);

        $response = $this->postJson(route('admin.sempro-upload-brosur',[$sempro]),$data);

        $response->assertStatus(202);

        $response->assertSee('message');

        $filename = basename($response['message']);

        $preview = Picture::PREVIEW.$filename;

        $disk->assertExists($sempro->storagePath()."/$filename");
        $disk->assertExists($sempro->storagePath()."/$preview");

        $newImage = [
            'image'=>UploadedFile::fake()->image('newImage.jpg',800,900)
        ];

        $update = $this->postJson(route('admin.sempro-upload-brosur',[$sempro]),$newImage);

        $updatedImage = basename($update['message']);

        $newPreview = Picture::PREVIEW.$updatedImage;

        $disk->assertMissing($sempro->storagePath()."/$filename");
        $disk->assertMissing($sempro->storagePath()."/$preview");
        $disk->assertExists($sempro->refresh()->storagePath()."/$updatedImage");
        $disk->assertExists($sempro->refresh()->storagePath()."/$newPreview");

        $this->assertDatabaseCount('pictures',1);

        $this->assertNotNull($sempro->refresh()->brosur);
    }

    public function test_admin_bisa_update_sempro()
    {   
        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $sempro = Sempro::factory()->create([
            'asosiasi_id'=>$asosiasi->id
        ]);

        $deskripsi = [
            'deskripsi'=>'lorem ipsum dolor sit amet'
        ];

        $data = [
            ...$sempro->toArray(),
            ...$deskripsi
        ];

        $this->putJson(route('admin.sempro.update',[$sempro]),$data)->assertNoContent();

        $this->assertDatabaseHas('sempro',$deskripsi);
    }

    public function test_admin_bisa_lihat_list_sempro()
    {
        $this->markTestSkipped('sqlite not support NOW()');

        $asosiasi = Asosiasi::factory()->create();

        Sempro::factory(5)->create([
            'asosiasi_id'=>$asosiasi->id
        ]);

        $asosiasi->admin()->attach(Auth::user()->id);

        /** Buar sempro dari asosiasi lain */

        $asosiasiLain = Asosiasi::factory()->create();

        Sempro::factory(2)->create([
            'asosiasi_id'=>$asosiasiLain->id
        ]);
        
        $this->getJson(route('admin.sempro.index'))->dump();
        
    }

    public function test_admin_bisa_buat_sempro()
    {
        $asosiasi = Asosiasi::factory()->withTipe()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $data = [
            'judul'=>'judul',
            'asosiasi_id'=>$asosiasi->id,
            'jenis'=>1,
            'tgl_buka'=>'01-01-2025',
            'tgl_selesai'=>'01-02-2025',
            'member'=>10000,
            'non_member'=>10000,
            'deskripsi'=>'lorem ipsum dolor'
        ];

        $response = $this->postJson(route('admin.sempro.store',$data));

        $this->assertNull($response['message']['deskripsi']);

        $response->assertStatus(202);
    }
}
