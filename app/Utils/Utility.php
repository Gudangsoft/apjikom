<?php

namespace App\Utils;

use App\Facades\Utils;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 *  @method saveImageToAsset($content,$path)
 */


class Utility{


    public function defaultFormLength():array
    {
        return ['min:3','max:255'];
    }

    /**
     * 
     * @param UploadedFile|string $content
     * @param string $path
     *  path to storage disk asset like user/{user id} or asosiasi/{asosiasi id}
     * @param string|null $filename
     * 
     */

    public function saveImageToAsset($content,string $path,?string $filename=null):bool|string
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk=Storage::disk('assets');

        if($content instanceof UploadedFile)
        {
            return $disk->putFileAs($path,$content,$content->hashName());
        }

        if(is_string($content))
        {
            $fullpath = $path.DIRECTORY_SEPARATOR.$filename;

            return $disk->put($fullpath,$content) ? $fullpath :false;
        }

        return false;
        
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

        if($width>$maxWidth)
        {
            $newImage = Utils::imageResizeWidth($realPath,$maxWidth);

            return $disk->put($imagePath,$newImage);
        }

        return $disk->copy($filename,$imagePath);
        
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

    public function ErrorValidation($key,$message):array
    {
        return [
            'message'=>$message,
            'errors'=>[
                $key=>[$message]
            ]
            ];
    }

}