<?php

namespace Tests\Feature\Admin;

use App\Exceptions\DevException;
use App\Facades\Utils;
use App\Models\Asosiasi;
use App\Models\Image;
use App\Models\TipeAsosiasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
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

    public function test_admin_update_asosiasi()
    {

        $asosiasi = Asosiasi::factory()->withTipe()->create()->getRawOriginal();

        $asosiasi['nama']="Pemuda pancasila";

        change_key($asosiasi,'tipe_asosiasi_id','tipe_asosiasi');

        $form = Arr::only($asosiasi,['nama','pemilik','kontak','tipe_asosiasi','kontak']);

        $this->putJson(route('admin.asosiasi.update',[$asosiasi['id']]),$form);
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
        Storage::fake('assets');

        $asosiasi = Asosiasi::factory()->withTipe()->create();

        $response = $this->postJson(route('admin.asosiasi-image',[$asosiasi]),[
            'image'=>UploadedFile::fake()->image('photo.jpg')
        ])->assertStatus(202)
        ->assertSee('message');

        $this->assertDatabaseCount('images',2);

        $this->assertDatabaseHas('images',['imageable_id'=>Auth::user()->id]);

        $path = basename($response['message']);

        Storage::disk('assets')->assertExists($asosiasi->imagePath()."/$path");

        Storage::disk('assets')->assertExists(Auth::user()?->imagePath()."/$path");
    }

    public function test_admin_bisa_copy_image_ke_asosiasi()
    {

        Storage::fake('assets');

        $fileName = Str::random(10).'.jpg';

        $userPathFile = auth()->user()->imagePath()."/$fileName";

        // Storage::disk('assets')->put($userPathFile,fake()->image(null));

        // Storage::disk('assets')->assertExists($userPathFile);

        $image = auth()->user()->savedImage($userPathFile)->image()->first();

        $adminLain = User::factory()->roleAdmin()->create();

        $imageLain = $adminLain->savedImage($userPathFile)->image()->first();

        $asosiasi = Asosiasi::factory()->withTipe()->create();

        $this->getJson(route('admin.asosiasi-image-copy',[$asosiasi,$imageLain]))->assertStatus(401);
        $this->getJson(route('admin.asosiasi-image-copy',[$asosiasi,$image]))->assertStatus(202);

        Storage::disk('assets')->assertExists($asosiasi->imagePath()."/$fileName");
        
    }
}
