<?php

namespace Tests\Feature\Admin;

use App\Http\Requests\SemproRequest;
use App\Models\Asosiasi;
use App\Models\Picture;
use App\Models\Sempro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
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

    // public function test_admin_delete_sempro()
    // {
    //     $sempro = Sempro::factory()->create();

    //     $this->deleteJson(route('admin.sempro.destroy',$sempro))->assertNoContent();

    //     $this->assertDatabaseCount('sempro',1);
    // }

    public function test_admin_upload_brosur()
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */

        $disk = Storage::fake('assets');

        $data =[
            'image'=>UploadedFile::fake()->image('brosur.jpg',1200,900)
        ];

        $sempro= Sempro::factory()->create();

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
        $sempro = Sempro::factory()->create();
        
        $this->validationBypass(['asosiasi_id']);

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

        // $this->markTestIncomplete();

        $asosiasi = Asosiasi::factory()->create();

        $sempro = Sempro::factory(20)->create([
            'asosiasi_id'=>$asosiasi->id
        ]);
        

        $this->getJson(route('admin.sempro.index'))->assertOk();
        
    }

    public function test_filter_list_sempro()
    {
        $this->markTestIncomplete();
        
        $sempro = Sempro::factory(20)->create();

        $data = [
            'startDate'=>'05-06-2025',
            'endDate'=>'10-06-2025'
        ];

        $this->getJson(route('admin.sempro.index'))->dump();
        $this->getJson(route('admin.sempro.index',$data))->dump();

    }

    public function test_admin_bisa_buat_sempro()
    {
        $asosiasi = Asosiasi::factory()->withTipe()->create();

        $data = [
            'judul'=>'judul',
            'asosiasi_id'=>$asosiasi->id,
            'jenis'=>1,
            'tgl_buka'=>'01-01-2025',
            'tgl_selesai'=>'01-02-2025',
            'pemakalah_umum'=>10000,
            'deskripsi'=>'lorem ipsum dolor'
        ];

        $response = $this->postJson(route('admin.sempro.store',$data));

        $this->assertNull($response['message']['deskripsi']);

        $response->assertStatus(202);
    }

    public function test_admin_list_asosiasi()
    {
        Asosiasi::factory(30)->create([
            'tipe_asosiasi_id'=>1
        ]);

        Asosiasi::factory()->create([
            'tipe_asosiasi_id'=>2,
            'nama'=>'tester'
        ]);

        $this->getJson(route('admin.sempro-asosiasi'))->assertJsonCount(15,'message');

        $response = $this->getJson(route('admin.sempro-asosiasi',['q'=>'tester']));

        $response->assertSee('tester');
    }
}
