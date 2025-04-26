<?php

namespace App\Http\Controllers\Admin\Image;

use App\Http\Controllers\Controller;
use App\Models\Asosiasi;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CopyImageToAsosiasiController extends Controller
{
    public function __invoke(Asosiasi $asosiasi,Image $image)
    {
        if(!auth()->user()->is($image->imageable))
        {
            return response()->json([
                "message"=> __('auth.unauthorized'),
            ],401);
        }

        $filename = basename($image->path);

        $asosiasiPath = $asosiasi->imagePath()."/$filename";

        $action = Storage::disk('assets')->put($asosiasiPath,$image->path);

        if($action)
        {
            $path = Storage::disk('assets')->url($asosiasiPath);

            return response()->json(['message'=>$path],202);
        }

    }
}
