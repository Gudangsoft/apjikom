<?php

namespace App\Http\Controllers\Admin\Image;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Models\Asosiasi;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CopyImageToAsosiasiController extends Controller
{
    public function __invoke(Asosiasi $asosiasi,Image $image)
    {
        /** @var App\Models\User $user */
        $user = Auth::user();

        if(!$user->is($image->imageable))
        {
            return response()->json([
                "message"=> __('auth.unauthorized'),
            ],401);
        }

        $savedImage = Utils::fixImageWidth($image->path,$asosiasi->imagePath());

        if(!$savedImage)
        {
            return response()->noContent(200);
        }

        $asosiasi->savedImage($savedImage,'deskripsi');

        return response()->json(['message'=>$image->disk()->url($savedImage)],202);

    }
}
