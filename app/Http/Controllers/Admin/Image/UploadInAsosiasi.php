<?php

namespace App\Http\Controllers\Admin\Image;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Http\Requests\ImageRequest;
use App\Models\Asosiasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UploadInAsosiasi extends Controller
{
    /**
     * Handle the incoming request.
     * 
     * 
     */
    public function __invoke(Asosiasi $asosiasi,ImageRequest $request)
    {
      
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('assets');

        $file = $request->file('image');
        $filePath = $asosiasi->imagePath().DIRECTORY_SEPARATOR.$file->hashName();

        $savedImage = Utils::fixImageWidthRequest($file,$asosiasi->imagePath());

        /** Simpan di galery user */

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->saveInGalery($filePath);

        $resultPath = $disk->url($filePath);

        return $asosiasi->savedImage($filePath) && $savedImage
                    ? response()->json(['message'=>$resultPath],202) 
                    : response()->noContent(200) ;
    }
}
