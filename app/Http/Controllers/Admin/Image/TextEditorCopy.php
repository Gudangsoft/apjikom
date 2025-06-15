<?php

namespace App\Http\Controllers\Admin\Image;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Asosiasi;
use App\Models\Image;
use App\Models\Page;
use App\Models\Sempro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TextEditorCopy extends Controller
{
    public function __invoke(string $destination,string $id,string $resources)
    {
        $allowed = ['asosiasi','sempro','page','article'];

        /** Cari modelnya */

        $foundModel=null;

        if(!in_array($destination,$allowed))
        {
            return response()->noContent(404);
        }
        else{

            $foundModel = $this->$destination($id);
        }

        if(is_null($foundModel))
        {
            return response()->noContent(404);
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

        $savedImage = Utils::fixImageWidth($image->path,$foundModel->storagePath());

        if(!$savedImage)
        {
            return response()->noContent(200);
        }

        $foundModel->savedImageEditor($savedImage);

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

    protected function page($id)
    {
        return Page::findOrFail($id);
    }

    protected function article($id)
    {
        return Article::findOrFail($id);
    }
}
