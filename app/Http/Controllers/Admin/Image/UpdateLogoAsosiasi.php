<?php

namespace App\Http\Controllers\Admin\Image;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Http\Requests\ImageRequest;
use App\Models\Asosiasi;
use Illuminate\Http\Request;

class UpdateLogoAsosiasi extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Asosiasi $asosiasi,ImageRequest $request)
    {
        $image = $request->validated('image');

        [$width,$height]=getimagesize($image);

        $maxSize = 250;

        if($width!==$maxSize || $height!==$maxSize )
        {
            return response()->json(Utils::errorValidation('image',__('validation.image_square',['width'=>$maxSize,'height'=>$maxSize])));
        }

        $url = $asosiasi->updateLogo($image);

        return $url ? response()->json(['message'=>$url],202) :200;
    }
}
