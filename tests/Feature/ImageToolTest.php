<?php

namespace Tests\Feature;

use App\Facades\Utils;
use App\Models\Image;
use App\Models\User;
use App\Utils\ImageGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageToolTest extends TestCase
{

    use RefreshDatabase;

    public function test_tool_bisa_buat_image_preview()
    {
        $file = UploadedFile::fake()->image('photo.jpg',1200,900);

        $resize = Utils::imagePreview($file->getRealPath(),600);

        [$width,$height]=getimagesizefromstring($resize);

        $this->assertTrue($width==600||$height==600);
    }
    
    public function test_modifikasi_file_image_ke_storage()
    {
        $this->artisan('startup dev');

        $this->actingAs(User::first());

        $disk = Image::disk();

        /** @var App\Models\User $user */

        $user = Auth::user();

        /** From Request */

        $fileRequest = UploadedFile::fake()->image('logo.png',250,250);

        $saveRequest = Utils::saveGraphicToAsset($fileRequest,$user->storagePath());

        $this->assertEquals($user->storagePath().DIRECTORY_SEPARATOR.$fileRequest->hashName(),$saveRequest);

        $disk->assertExists($saveRequest);

        /** Manipulated by GdImage */

        $filename = $fileRequest->getRealPath();

        $crop = Utils::imageThumbnail($filename);

        $saveString = Utils::saveGraphicToAsset($crop,$user->storagePath(),$fileRequest->hashName());
        
        $this->assertEquals($user->storagePath().DIRECTORY_SEPARATOR.$fileRequest->hashName(),$saveString);

        $disk->assertExists($saveString);

        [$width,$height]=getimagesize($disk->path($saveString));

        $this->assertEquals($width,$height);

    }

    public function test_tool_bisa_buat_thumbnail_jpg()
    {

        Storage::fake('assets');
        
        $medium = 'test_1024.jpg';

        $small = 'test_100.jpg';

        /** small image */

        $this->checkDependencies($small);

        $smallThumbnail = Utils::imageThumbnail($this->diskFile($small));

        // Storage::disk('assets')->put('/samples.jpg',$smallThumbnail);

        [$a,$b] = getimagesizefromstring($smallThumbnail);

        $this->assertSame(200,$a);
        $this->assertSame(200,$b);

        /** medium image */
        
        $this->checkDependencies($medium);

        $mediumThumbnail = Utils::imageThumbnail($this->diskFile($medium),'jpg');

        [$width,$height]= getimagesizefromstring($mediumThumbnail);

        $this->assertEquals(200,$width);

        $this->assertEquals(200,$height);
    }

    public function test_tool_bisa_buat_thumbnail_png()
    {
        Storage::fake('assets');
        
        $medium = 'test_1024.png';

        $small = 'test_100.png';

        /** small image */

        $this->checkDependencies($small);

        $smallThumbnail = Utils::imageThumbnail($this->diskFile($small));

        // Storage::disk('assets')->put('/samples.png',$smallThumbnail);

        [$a,$b] = getimagesizefromstring($smallThumbnail);

        $this->assertSame(200,$a);
        $this->assertSame(200,$b);

        /** medium image */

        $this->checkDependencies($medium);

        $mediumThumbnail = Utils::imageThumbnail($this->diskFile($medium),'jpg');

        [$width,$height]= getimagesizefromstring($mediumThumbnail);

        $this->assertEquals(200,$width);

        $this->assertEquals(200,$height);
    }

    public function test_tool_resize_image()
    {
        Storage::fake('assets');

        $large = 'test_3000.jpg';

        $medium = 'test_1024.jpg';

        /** Large image */

        $this->checkDependencies($large);

        $resizeLarge = Utils::imageResizeWidth($this->diskFile($large),900);

        $checkImageLarge = getimagesizefromstring($resizeLarge);

        $this->assertSame(900,$checkImageLarge[0]);

        /** Medium image */

        $this->checkDependencies($medium);

        $resizeMedium = Utils::imageResizeWidth($this->diskFile($medium),1200);

        $this->assertFalse($resizeMedium);

    }

    protected function diskFile($file)
    {
        if(Storage::disk()->exists($file))
        {
            return Storage::disk()->path($file);
        }
    }

    protected function checkDependencies($fileName)
    {
        $disk = Storage::disk();

        $files = [
            ['name' => 'test_1024.jpg', 'width' => 1024, 'height' => 600, 'type' => 'jpeg'],
            ['name' => 'test_100.jpg',  'width' => 100,  'height' => 100, 'type' => 'jpeg'],
            ['name' => 'test_3000.jpg', 'width' => 3000, 'height' => 1200, 'type' => 'jpeg'],
            ['name' => 'test_100.png',  'width' => 100,  'height' => 100, 'type' => 'png'],
            ['name' => 'test_1024.png', 'width' => 1024, 'height' => 600, 'type' => 'png'],
            ['name' => 'test_3000.png', 'width' => 3000, 'height' => 1200, 'type' => 'png'],
        ];
        
        $imageGenerator = new ImageGenerator();
        
        foreach ($files as $file) {
            if (!$disk->exists($file['name']) && $file['name'] === $fileName) {
                $image = match ($file['type']) {
                    'jpeg' => $imageGenerator->jpegImage($file['width'], $file['height']),
                    'png'  => $imageGenerator->pngImage($file['width'], $file['height']),
                };
        
                $disk->put($file['name'], $image);
            }
        }
    }
}
