<?php

namespace App\Utils;

use Exception;
use GdImage;

class ImageTool{

    /**
     * 
     * Only support
     * 
     * -jpg or jpeg
     * -png
     * 
     */

    public function resizeWidth($image,$maxWidth=1200) : bool | string
    {
        [$origWidth, $origHeight,$imageType] = getimagesize($image);

        if($origWidth<=$maxWidth)
        {
            return false;
        }

        // Calculate new dimensions while preserving aspect ratio
        $newWidth = $maxWidth;
        $newHeight = intval(($maxWidth / $origWidth) * $origHeight);

        // Create new blank canvas
        $newImage = imagecreatetruecolor($newWidth, $newHeight);

        $sourceImage = $this->createFrom($image);

        // Copy and resize
        imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

        $result = $this->imageToString($newImage,$imageType);

        imagedestroy($sourceImage);
        imagedestroy($newImage);

        return $result;

    }

    public function cropThumbnail($image):string
    {
        [$origWidth, $origHeight,$imageType] = getimagesize($image);

        $cropWidth = 200;
        $cropHeight = 200;

        // Center crop area
        $x = max(0, ($origWidth - $cropWidth) / 2);
        $y = max(0, ($origHeight - $cropHeight) / 2);

        $src = $this->createFrom($image);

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

    protected function createFrom($file):GdImage
    {
        $image= getimagesize($file);

        return match($image[2]){
            IMAGETYPE_PNG=> imagecreatefrompng($file),
            IMAGETYPE_JPEG=>imagecreatefromjpeg($file),
            default=> throw new Exception("ImageTool:Format image not valid")
        };
    }

    protected function imageToString(GdImage $image,$type,int $quality = 90):string
    {
        ob_start();
        match($type)
        {
            IMAGETYPE_JPEG=>imagejpeg($image,null,$quality),
            IMAGETYPE_PNG=>imagepng($image,null,(int) round((100 - $quality) * 9 / 100)),
            default=>throw new Exception("ImageTool:Failed image to string")
        };
        return ob_get_clean();

    }
    
}