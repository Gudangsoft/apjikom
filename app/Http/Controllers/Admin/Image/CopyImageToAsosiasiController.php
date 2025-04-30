<?php

namespace App\Http\Controllers\Admin\Image;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Models\Asosiasi;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CopyImageToAsosiasiController extends Controller
{
    public function __invoke(Asosiasi $asosiasi,Image $image)
    {
        /** @var App\Models\User $user */
        $user = Auth::user();

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('assets');

        if(!$user->is($image->imageable))
        {
            return response()->json([
                "message"=> __('auth.unauthorized'),
            ],401);
        }
        $imagePath = $asosiasi->imagePath().DIRECTORY_SEPARATOR.basename($image->path);

        $savedImage = Utils::fixImageWidth($image->path,$imagePath);

        $asosiasi->savedImage($imagePath);

        return !$savedImage ?: response()->json(['message'=>$disk->url($imagePath)],202);

    }
}
