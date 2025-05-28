<?php

namespace App\Http\Controllers\Admin\Picture;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Http\Requests\ImageLargeRequest;
use App\Models\Sempro;
use Illuminate\Http\Request;

class UploadSertifikatSempro extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Sempro $sempro,ImageLargeRequest $request)
    {
        $image = $request->validated('image');

        [$width,$height]=getimagesize($image);

        [$widthCertificate,$heighCertificate]=Utils::pictureSize('certificate');

        if($width!==$widthCertificate || $height!==$heighCertificate )
        {
            return response()->json(Utils::errorValidation('image',__('validation.image_square',['width'=>$widthCertificate,'height'=>$heighCertificate])));
        }

        $url = $sempro->updateSertifikat($image,$sempro);

        return $url ? response()->json(['message'=>$url],202) :200;
    }
}
