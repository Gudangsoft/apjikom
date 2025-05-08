<?php

namespace App\Http\Controllers\Admin\Image;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Models\Asosiasi;
use App\Models\Image;
use App\Models\Sempro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TextEditorCopy extends Controller
{
    public function __invoke(string $destination,string $id,string $resources)
    {
        $allowed = ['asosiasi','sempro'];

        /** Cari modelnya */

        $foundModel=null;

        if(in_array($destination,$allowed))
        {
            $foundModel = $this->$destination($id);
        }

        /** Cari Gambar */

        $image = Image::findOrFail($resources);

        /** @var App\Models\User $user */
        $user = Auth::user();

        if(!$user->is($image->imageable))
        {
            return response()->json([
                "message"=> __('auth.unauthorized'),
            ],401);
        }

        $savedImage = Utils::fixImageWidth($image->path,$foundModel->imagePath());

        if(!$savedImage)
        {
            return response()->noContent(200);
        }

        $foundModel->savedImageEditor($savedImage,'deskripsi');

        return response()->json(['message'=>$image->disk()->url($savedImage)],202);

    }

    protected function asosiasi($id)
    {
       return  Asosiasi::findOrFail($id);
    }

    protected function sempro($id)
    {
        return Sempro::findOrFail($id);
    }
}
