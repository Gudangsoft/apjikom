<?php

namespace App\Http\Controllers\Admin\Image;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImageLargeRequest;
use App\Models\Sempro;
use Illuminate\Http\Request;

class UploadBrosurSempro extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Sempro $sempro,ImageLargeRequest $request)
    {
        $image = $request->validated('image');

        $url = $sempro->updateBrosur($image,$sempro);

        return $url ? response()->json(['message'=>$url],202) :200;

    }
}
