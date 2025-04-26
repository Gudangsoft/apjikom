<?php

namespace Tests\Unit;

use App\Utils\ImageGenerator;
use PHPUnit\Framework\TestCase;

class ImageGeneratorTest extends TestCase
{
    public function test_size_image()
    {
        $image = new ImageGenerator;

        $imageJpeg = $image->jpegImage(200,400);
        $imagePng = $image->pngImage();

        $this->assertSame($this->detectImageType($imageJpeg),'jpeg');
        $this->assertSame($this->detectImageType($imagePng),'png');

    }

    protected function detectImageType(string $binary): ?string
    {
        $hex = bin2hex(substr($binary, 0, 12));
        
        return match (true) {
            str_starts_with($hex, '89504e470d0a1a0a') => 'png',
            str_starts_with($hex, 'ffd8ffe0'),
            str_starts_with($hex, 'ffd8ffe1'),
            str_starts_with($hex, 'ffd8ffdb'),
            str_starts_with($hex, 'ffd8ffee'),
            str_starts_with($hex, 'ffd8ffef') => 'jpeg',
            str_starts_with($hex, '474946383761') => 'gif87a',
            str_starts_with($hex, '474946383961') => 'gif89a',
            str_starts_with($hex, '424d')         => 'bmp',
            str_starts_with($hex, '52494646') && strpos($hex, '57454250') === 16 => 'webp',
            str_starts_with($hex, '49492a00')     => 'tiff (le)',
            str_starts_with($hex, '4d4d002a')     => 'tiff (be)',
            str_starts_with($hex, '00000100')     => 'ico',
            default => null,
        };
    }

}
