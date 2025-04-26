<?php

namespace App\Utils;

use GdImage;

class ImageGenerator{

    public function createImage($width=null,$height=null) :GdImage
    {
        $width =$width ?? $this->randomSize();
        $height =$height ?? $this->randomSize();

        // Colors
        $bg = 'cccccc';
        $color = '000000';
        
        $text = "{$width}x{$height}";
        
        // Convert hex color to RGB
        $hex2rgb = function ($hex) {
            $hex = ltrim($hex, '#');
            if (strlen($hex) === 3) {
                $hex = preg_replace('/(.)/', '$1$1', $hex);
            }
            return [
                hexdec(substr($hex, 0, 2)),
                hexdec(substr($hex, 2, 2)),
                hexdec(substr($hex, 4, 2)),
            ];
        };
        
        // Create image
        $image = @imagecreatetruecolor($width, $height);
        
        // Colors
        [$r1, $g1, $b1] = $hex2rgb($bg);
        $bgColor = imagecolorallocate($image, $r1, $g1, $b1);
        imagefill($image, 0, 0, $bgColor);
        
        [$r2, $g2, $b2] = $hex2rgb($color);
        $textColor = imagecolorallocate($image, $r2, $g2, $b2);
        
        // Text position
        $fontSize = 5;
        $textWidth = imagefontwidth($fontSize) * strlen($text);
        $textHeight = imagefontheight($fontSize);
        $x = (int) round(($width - $textWidth) / 2);
        $y = (int) round(($height - $textHeight) / 2);
        
        imagestring($image, $fontSize, $x, $y, $text, $textColor);

        return $image;
                        
    }

    protected function generateResult($width=null,$height=null,string $format = 'png')
    {
        $image = $this->createImage($width,$height);

        ob_start();
        match (strtolower($format)) {
            'jpeg', 'jpg' => imagejpeg($image),
            'png'         => imagepng($image),
            'gif'         => imagegif($image),
            default       => throw new \InvalidArgumentException("Unsupported format: $format"),
        };
        $imageData = ob_get_clean();
        imagedestroy($image);

        return $imageData;

    }

    public function jpegImage($width=null,$height=null):string
    {
        return $this->generateResult($width,$height,'jpg');
    }

    public function pngImage($width=null,$height=null):string
    {
        return $this->generateResult($width,$height);
    }

    protected function randomSize()
    {
        return rand(200,600);
    }
}