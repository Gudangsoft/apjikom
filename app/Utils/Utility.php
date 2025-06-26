<?php

namespace App\Utils;

use App\Facades\Utils;
use App\Models\Image;
use App\Models\Peserta;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class Utility{

    public function logFormat():string
    {
        return "laravel-".now()->format('Y-m-d').".log";
    }

    public function assets()
    {
        return Storage::disk('assets');
    }

    public function codeSertifikatGenerator(Peserta $peserta):string
    {
        $data = $peserta->query()
                ->select('sempro.id','peserta.kode as peserta_kode','sempro.kode as sempro_kode','asosiasi.kode as asosiasi_kode','sempro.tgl_selesai')
                ->join('sempro','sempro.id','=','peserta.sempro_id')
                ->join('asosiasi','sempro.asosiasi_id','=','asosiasi.id')
                ->firstOrFail();

        $tanggal = Carbon::parse($data->tgl_selesai);

        $romanMonths = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII',
        ];

        [$romawi,$tahun]=[$romanMonths[$tanggal->month],$tanggal->year];

        return $data->peserta_kode.'/'.$data->sempro_kode.'-'.$data->asosiasi_kode.'/'.$romawi.'/'.$tahun;
    }

    public function pictureSize($image):array
    {
        $data =[
            'membercard'=>[1064,662],
            'avatar'=>[256,320],
            'certificate'=>[3508,2480],
            'banner'=>[1400,800]
        ];

        return $data[$image];
    }

    public function getPrefixUrl($url,$prefix):string
    {
        $dirname = dirname($url);
        $filename = basename($url);
        
        return $dirname.DIRECTORY_SEPARATOR.$prefix. $filename;
    }

    public function codeGenerator(?string $prefix=null):string
    {
        return ($prefix??'default') .fake()->randomNumber(8,true);
    }

    public function filterImageDeskripsi(Model $model,string $deskripsi):void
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

    public function saveGraphicToAsset($content,string $path,?string $filename=null):string|false
    {

        if($content instanceof UploadedFile)
        {
            return Utils::assets()->putFileAs($path,$content,$content->hashName());
        }

        if(is_string($content))
        {
            $fullpath = $path.DIRECTORY_SEPARATOR.$filename;

            return Utils::assets()->put($fullpath,$content) ? $fullpath :false;
        }

        return false;
    }

    public function imagePreview(string $filename,$boxSize=100):string
    {
        $imageTool = new ImageTool;

        return $imageTool->resizeImage($filename,$boxSize);
    }

    public function imageThumbnail(string $filename):string
    {
        $imageTool = new ImageTool;

        return $imageTool->cropThumbnail($filename);
    }

    /***
     * 
     * Modifikasi gambar hanya meneyesuaikan widthnya saja
     * 
     * 
     */

    public function imageResizeWidth(string $filename,int $size=1200):string|false
    {
        $imageTool = new ImageTool;

        return $imageTool->resizeWidth($filename,$size);
    }

    /**
     * 
     * sama imageResizeWidth sumbernya dari assets
     * 
     */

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

            return Utils::saveGraphicToAsset($newImage,$imagePath,basename($filename));
        }

        $copy = $disk->copy($filename,$fullpath = $imagePath.DIRECTORY_SEPARATOR.basename($filename));

        return $copy ? $fullpath : false;
        
    }

    /**
     * 
     *  sama imageResizeWidth sumbernya dari upload file
     * 
     * 
     */

    public function fixImageWidthRequest(UploadedFile $uploadedFile,string $path,int $maxWidth=1200) :string|false
    {
        [$width]=$uploadedFile->dimensions();

        $image = null;

        if($width>=$maxWidth)
        {
            $image = Utils::imageResizeWidth($uploadedFile->getRealPath(),$maxWidth);
        }

        return Utils::saveGraphicToAsset($image?:$uploadedFile,$path,$uploadedFile->hashName());  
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

    public function indoUtc($date):string
    {
        return Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
    }

    public function utcIndo($date):string
    {
        return Carbon::createFromFormat('Y-m-d',$date)->format('d-m-Y');
    }

}