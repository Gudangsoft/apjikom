<?php

namespace App\Utils;

use App\Facades\Utils;
use App\Models\Image;
use Dflydev\DotAccessData\Util;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 *  @method saveImageToAsset($content,$path)
 */


class Utility{

    public function codeGenerator(?string $prefix=null):string
    {
        return ($prefix??'default') .fake()->randomNumber(8,true);
    }

    public function checkImageDeskripsi(Model $model,string $deskripsi):void
    {
        preg_match_all('/!\[.*?\]\((.*?)\)/', $deskripsi, $matches);

        $links = $matches[1] ?? [];

        if(count($links))
        {
            $model->checkImageDeskripsi($links);

        }else
        {
            $model->deleteImageIfExists();
        }
    }

    public function defaultFormLength():array
    {
        return ['min:3','max:255'];
    }

    public function defaultMarkdown():array
    {
        return ['min:10','max:10000'];
    }

    /**
     * 
     * @param UploadedFile|string $content
     * @param string $path
     *  path to storage disk asset like user/{user id} or asosiasi/{asosiasi id}
     * @param string|null $filename
     * 
     */

    public function saveImageToAsset($content,string $path,?string $filename=null):string|false
    {
        $disk=Image::disk();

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

    public function imageResizeWidth(string $filename,int $size=1200):string|false
    {
        $imageTool = new ImageTool;

        return $imageTool->resizeWidth($filename,$size);
    }

    /**
     * @param string $filename
     * fullpath dari storage disk misal user/{user id}/namafile.jpg
     * @param string $imagePath
     * lokasi tujuan direktori misal asosiasi/{asosiasi id}
     */

    public function fixImageWidth(string $filename,string $imagePath,int $maxWidth=1200):string|false
    {
        $disk = Image::disk();

        $realPath = $disk->path($filename);

        [$width]=getimagesize($realPath);

        if($width>$maxWidth)
        {
            $newImage = Utils::imageResizeWidth($realPath,$maxWidth);

            return Utils::saveImageToAsset($newImage,$imagePath,basename($filename));
        }

        $copy = $disk->copy($filename,$fullpath = $imagePath.DIRECTORY_SEPARATOR.basename($filename));

        return $copy ? $fullpath : false;
        
    }

    public function fixImageWidthRequest(UploadedFile $uploadedFile,string $path,int $maxWidth=1200) :string|false
    {
        [$width]=$uploadedFile->dimensions();

        $image = null;

        if($width>=$maxWidth)
        {
            $image = Utils::imageResizeWidth($uploadedFile->getRealPath(),$maxWidth);
        }

        return Utils::saveImageToAsset($image?:$uploadedFile,$path,$uploadedFile->hashName());  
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

    public function convertDate($date)
    {
        return Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
    }

}