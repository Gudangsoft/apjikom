<?php

namespace Tests\Feature\Super;

use App\Facades\Utils;
use App\Models\Asosiasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ManageTrashTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->as_superuser();

    }

    public function test_trash_delete_permanent_asosiasi()
    {
        $this->markTestSkipped('Belum perlu');

        Storage::fake('assets');

        $asosiasi = Asosiasi::factory()->withTipe()->create();

        $logo = UploadedFile::fake()->image('logo.jpg',200,200);

        $asosiasi->updateLogo($logo);

        $image1 = UploadedFile::fake()->image('image1.jpg',600,800);
        $image2 = UploadedFile::fake()->image('image1.jpg',600,900);

        Utils::saveGraphicToAsset($image1,$asosiasi->storagePath());
        Utils::saveGraphicToAsset($image2,$asosiasi->storagePath());

        $asosiasi->savedImageEditor($image1->getRealPath());
        $asosiasi->savedImageEditor($image2->getRealPath());

        $asosiasi->refresh()->deleteForce();

    }

}
