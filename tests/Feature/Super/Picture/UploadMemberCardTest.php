<?php

namespace Tests\Feature\Super\Picture;

use App\Facades\Utils;
use App\Models\Asosiasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadMemberCardTest extends TestCase
{
    use RefreshDatabase;

    public function test_superuser_bisa_update_kartu_anggota()
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::fake('assets');

        $this->seed();

        $this->as_superuser();

        $asosiasi = Asosiasi::factory()->create();

        [$width,$height]=Utils::pictureSize('membercard');

        $image = [
            'image'=>UploadedFile::fake()->image('image.jpg',$width,$height)
        ];

        $response= $this->post(route('super.upload-membercard',[$asosiasi]),$image);

        $response->assertStatus(202);

        $filename = basename($response['message']);

        $asosiasi->refresh();

        $disk->assertExists($asosiasi->storagePath()."/$filename");

        $this->assertDatabaseHas('pictures',['picturable_id'=>$asosiasi->id]);

        /** Jika ada timpa logonya */

        $data['image']=UploadedFile::fake()->image('logoBaru.png',$width,$height);

        $timpa = $this->postJson(route('super.upload-membercard',[$asosiasi->id]),$data);

        $this->assertDatabaseCount('pictures',1);

        $disk->assertExists($asosiasi->storagePath().DIRECTORY_SEPARATOR.basename($timpa['message']));

        $disk->assertMissing($asosiasi->storagePath()."/$filename");
    }
}
