<?php

namespace App\Http\Controllers\Admin\Image;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImageRequest;
use App\Models\Asosiasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UploadInAsosiasi extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Asosiasi $asosiasi,ImageRequest $request)
    {
        $path = Storage::disk('assets')->putFileAs(
            $asosiasi->imagePath(),
            $file = $request->file('image'),$fileName = $file->hashName()
        );
        
        $userPath = auth()->user()->imagePath()."/$fileName";

        /** Copy ke folder user */

        $copy = Storage::disk('assets')->copy($path,$userPath);

        auth()->user()->savedImage($userPath);

        $resultPath = Storage::disk('assets')->url($path);

        return $asosiasi->savedImage($path) && $copy ? response()->json(['message'=>$resultPath],202) 
                    : response()->noContent(200) ;
    }
}
