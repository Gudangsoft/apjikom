<?php

namespace App\Utils;

use App\Exceptions\DevException;
use GdImage;

class ImageTool{

    /**
     * 
     * Only support
     * -jpg or jpeg
     * -png
     * 
     * $filename adalah fullpath dari lokasi file/gambar
     * 
     */

    public function resizeImage(string $filename,int $boxSize=100):string|false
    {
        [$originalWidth, $originalHeight, $imageType] = getimagesize($filename);

        $aspectRatio = $originalWidth/$originalHeight;

        if($originalWidth <= $boxSize && $originalHeight <=$boxSize)
        {
            $newWidth = $originalWidth;
            $newHeight = $originalHeight;
        }else{
            
            if($originalWidth > $originalHeight)
            {
                $newWidth =$boxSize;
                $newHeight = $boxSize/$aspectRatio;
            }else{
                $newHeight = $boxSize;
                $newWidth = $boxSize*$aspectRatio;
            }

            if($newWidth > $boxSize)
            {
                $newWidth=$boxSize;
                $newHeight = $boxSize/$aspectRatio;
            }
            
            if($newHeight>$boxSize)
            {
                $newHeight = $boxSize;
                $newWidth = $boxSize*$aspectRatio;
            }
        }

        // Create new blank canvas
        $newImage = imagecreatetruecolor($newWidth, $newHeight);

        if($imageType==='png')
        {
            // Enable transparency
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            
            // Fill with transparent background
            $transparent = imagecolorallocatealpha($newImage, 0, 0, 0, 127);
            imagefill($newImage, 0, 0, $transparent);
        }else{
            $white = imagecolorallocate($newImage, 255, 255, 255);
            imagefill($newImage, 0, 0, $white);
        }

        $sourceImage = $this->createFrom($filename);
        
        // Center the resized image on canvas
        $x = $originalWidth < $newWidth ? ($newWidth-$originalWidth)/2:0;
        $y = $originalHeight < $newHeight ? ($newHeight-$originalHeight)/2:0;

        imagecopyresampled(
            $newImage,
            $sourceImage,
            $x, $y, 0, 0,
            $newWidth,
            $newHeight,
            $originalWidth,
            $originalHeight
        );

        $result = $this->imageToString($newImage,$imageType);

        imagedestroy($sourceImage);
        imagedestroy($newImage);

        return $result;
    }

    public function resizeWidth(string $filename,int $maxWidth=1200) : string|false
    {
        [$origWidth, $origHeight,$imageType] = getimagesize($filename);

        if($origWidth<=$maxWidth)
        {
            return false;
        }

        // Calculate new dimensions while preserving aspect ratio
        $newWidth = $maxWidth;
        $newHeight = intval(($maxWidth / $origWidth) * $origHeight);

        // Create new blank canvas
        $newImage = imagecreatetruecolor($newWidth, $newHeight);

        // Always fill with white first
        $white = imagecolorallocate($newImage, 255, 255, 255);
        imagefill($newImage, 0, 0, $white);

        $sourceImage = $this->createFrom($filename);

        // Copy and resize
        imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

        $result = $this->imageToString($newImage,$imageType);

        imagedestroy($sourceImage);
        imagedestroy($newImage);

        return $result;

    }

    public function cropThumbnail(string $filename):string
    {
        [$origWidth, $origHeight,$imageType] = getimagesize($filename);

        $cropWidth = 200;
        $cropHeight = 200;

        // Center crop area
        $x = max(0, ($origWidth - $cropWidth) / 2);
        $y = max(0, ($origHeight - $cropHeight) / 2);

        $src = $this->createFrom($filename);

        $dst = imagecreatetruecolor($cropWidth,$cropHeight);

        // Always fill with white first
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);

        // Calculate where to place the src image in the center if smaller
        $dstX = $origWidth < $cropWidth ? ($cropWidth - $origWidth) / 2 : 0;
        $dstY = $origHeight < $cropHeight ? ($cropHeight - $origHeight) / 2 : 0;

        // Copy (and crop if needed)
        imagecopy(
            $dst,
            $src,
            $dstX, $dstY,   // dst x, y (center if smaller)
            $x, $y,         // src x, y (crop start)
            min($cropWidth, $origWidth),
            min($cropHeight, $origHeight)
        );

        $result = $this->imageToString($dst,$imageType,75);

        imagedestroy($src);
        imagedestroy($dst);

        return $result;

    }

    protected function createFrom(string $filename):GdImage
    {
        $image= getimagesize($filename);

        return match($image[2]){
            IMAGETYPE_PNG=> imagecreatefrompng($filename),
            IMAGETYPE_JPEG=>imagecreatefromjpeg($filename),
            default=> throw new DevException(__CLASS__.__METHOD__)
        };
    }

    protected function imageToString(GdImage $image,$type,int $quality = 90):string
    {
        ob_start();
        match($type)
        {
            IMAGETYPE_JPEG=>imagejpeg($image,null,$quality),
            IMAGETYPE_PNG=>imagepng($image,null,(int) round((100 - $quality) * 9 / 100)),
            default=>throw new DevException(__CLASS__.__METHOD__)
        };
        return ob_get_clean();

    }
    
}