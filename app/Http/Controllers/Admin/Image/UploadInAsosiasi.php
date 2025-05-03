<?php

namespace App\Http\Controllers\Admin\Image;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Http\Requests\ImageRequest;
use App\Models\Asosiasi;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UploadInAsosiasi extends Controller
{
    /**
     * Handle the incoming request.
     * 
     * 
     */
    public function __invoke(Asosiasi $asosiasi,ImageRequest $request)
    {      
        $file = $request->file('image');

        $savedImage = Utils::fixImageWidthRequest($file,$asosiasi->imagePath());

        /** Simpan di galery user */

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if($savedImage && $user->saveInGalery($savedImage))
        {
            $asosiasi->savedImage($savedImage,'deskripsi');

            return response()->json(['message'=>Image::disk()->url($savedImage)],202); 
        }
        
        return response()->noContent(200);

    }
}
