<?php

namespace App\Http\Controllers\Admin\Picture;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImageLargeRequest;
use App\Models\Article;
use Illuminate\Http\Request;

class UploadThumbnailArticle extends Controller
{
    public function __invoke(Article $article,ImageLargeRequest $request)
    {
        $article->asosiasi->hasAdmin($request->user());

        $image = $request->validated('image');

        $url = $article->updateThumbnail($image);

        return $url ? response()->json(['message'=>$url],202) :200;
    }
}
