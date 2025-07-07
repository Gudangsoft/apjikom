<?php

namespace Tests\Feature\Sempro;

use App\Models\Account;
use App\Models\Peserta;
use App\Models\Sempro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AbsensiViaImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        /** @var \Illuminate\Contracts\Auth\Authenticatable $john **/ 
        $john = Account::factory()->create();

        $this->actingAs($john);
    }

    public function test_absensi_via_image_upload()
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::fake('assets');

        $sempro = Sempro::factory()->create([
            'absensi'=>true,
            'absensi_manual'=>true
        ]);

        $peserta = Peserta::factory()->verified()->create([
            'account_id'=>Auth::user()->id,
            'sempro_id'=>$sempro->id,
        ]);

        $data = [
            'image'=>UploadedFile::fake()->image('picture.jpg',100,100)
        ];

        $response = $this->postJson(route('account.sempro-absen-image',[$sempro]),$data);
        
        $response->assertStatus(201);

        $response = $this->postJson(route('account.sempro-absen-image',[$sempro]),$data);

        $image = $sempro->picture->first();

        $disk->assertExists($image['path']);

        $this->assertCount(1,$peserta->absensi);
    }
}
