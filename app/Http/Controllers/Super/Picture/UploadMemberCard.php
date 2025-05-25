<?php

namespace App\Http\Controllers\Super\Picture;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Http\Requests\ImageLargeRequest;
use App\Models\Asosiasi;
use Illuminate\Http\Request;

class UploadMemberCard extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Asosiasi $asosiasi,ImageLargeRequest $request)
    {
        $image = $request->validated('image');

        [$width,$height]=getimagesize($image);

        [$expectedWidth,$expectedHeight]=Utils::pictureSize('membercard');

        if($width!==$expectedWidth || $height!==$expectedHeight )
        {
            return response()->json(Utils::errorValidation('image',__('validation.image_square',['width'=>$expectedHeight,'height'=>$expectedHeight])));
        }

        $url = $asosiasi->updateMembercard($image);

        return $url ? response()->json(['message'=>$url],202) :200;
    }
}
