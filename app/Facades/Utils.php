<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 *  path to storage disk asset like user/{user id} or asosiasi/{asosiasi id}
 * @method static array defaultFormLength()
 * @method static array defaultMarkdown()
 * @method static string imageThumbnail(string $filename)
 * filename is fullpath of file
 * @method static string|false imageResizeWidth(string $filename,int $size=1200)
 * @method static array ErrorValidation()
 * @method static string|false fixImageWidthRequest(\Illuminate\Http\UploadedFile $uploadedFile,string $path,int $maxWidth=1200)
 * @method static string|false fixImageWidth(string $filename,string $imagePath,int $maxWidth=1200)
 * fix image antar disk copy
 * @method static void filterImageDeskripsi(Model $model,string $deskripsi)
 * @method static string codeGenerator(null|string $prefix)
 * @method static string imagePreview(string $filename,int $boxSize=100)
 * @method static string indoUtc(string $date)
 * @method static string utcIndo(string $date)
 * @method static \Illuminate\Contracts\Filesystem\Filesystem assets()
 * @method static string|false saveGraphicToAsset(\Illuminate\Http\UploadedFile|string $content,string $path,string|null $filename=null)
 * @method static string getPrefixUrl($url,$prefix)
 * @method static array pictureSize($image)
 * @method static string codeSertifikatGenerator(\App\Models\Peserta $peserta)
 * @method static string logFormat()
 */

class Utils extends Facade{

    protected static function getFacadeAccessor()
    {
        return 'utility';
    }
}