<?php

namespace App\Http\Controllers\Admin\Image;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Http\Requests\ImageRequest;
use App\Models\Article;
use App\Models\Asosiasi;
use App\Models\Image;
use App\Models\Page;
use App\Models\Sempro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TextEditorUpload extends Controller
{
    public function __invoke(string $destination,string $id,ImageRequest $request)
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

        $file = $request->validated('image');

        $savedImage = Utils::fixImageWidthRequest($file,$foundModel->storagePath());

        /** Simpan di galery user */

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if($savedImage && $user->saveInGalery($savedImage))
        {
            $foundModel->savedImageEditor($savedImage);

            return response()->json(['message'=>Image::disk()->url($savedImage)],202); 
        }
        
        return response()->noContent(200);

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
