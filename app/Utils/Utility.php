<?php

namespace App\Utils;

use App\Facades\Utils;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class Utility{

    public function defaultFormLength():array
    {
        return ['min:3','max:255'];
    }

    public function imageThumbnail(string $filename):string
    {
        $imageTool = new ImageTool;

        return $imageTool->cropThumbnail($filename);
    }

    public function imageResizeWidth(string $filename,int $size=1200):bool|string
    {
        $imageTool = new ImageTool;

        return $imageTool->resizeWidth($filename,$size);
    }

    public function fixImageWidth(string $filename,string $imagePath,int $maxWidth=1200)
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('assets');

        $realPath = $disk->path($filename);

        [$width]=getimagesize($realPath);

        if($width>=$maxWidth)
        {
            $newImage = Utils::imageResizeWidth($realPath,$maxWidth);

            return $disk->put($imagePath,$newImage);
        }

        return $disk->put($imagePath,$filename);
        
    }

    public function fixImageWidthRequest(UploadedFile $uploadedFile,string $path,int $maxWidth=1200) :bool
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('assets');

        [$width]=$uploadedFile->dimensions();

        if($width>=$maxWidth)
        {
            $newImage = Utils::imageResizeWidth($uploadedFile->getRealPath(),$maxWidth);

            return $disk->put($path.DIRECTORY_SEPARATOR.$uploadedFile->hashName(),$newImage);
        }
        
        return $disk->putFileAs($path,$uploadedFile,$uploadedFile->hashName());
    }

}