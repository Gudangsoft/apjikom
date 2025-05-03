<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string|bool saveImageToAsset(\Illuminate\Http\UploadedFile|string $content,string $path,string|null $filename=null)
 *  path to storage disk asset like user/{user id} or asosiasi/{asosiasi id}
 * @method static array defaultFormLength()
 * @method static string imageThumbnail(string $filename)
 * filename is fullpath of file
 * @method static bool|string imageResizeWidth(string $filename,int $size=1200)
 * @method static array ErrorValidation()
 * @method static bool fixImageWidthRequest(\Illuminate\Http\UploadedFile $uploadedFile,string $path,int $maxWidth=1200)
 */

class Utils extends Facade{

    protected static function getFacadeAccessor()
    {
        return 'utility';
    }
}