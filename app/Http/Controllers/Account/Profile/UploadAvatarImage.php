<?php

namespace App\Http\Controllers\Account\Profile;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Http\Requests\ImageRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UploadAvatarImage extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ImageRequest $request)
    {
        $image = $request->validated('image');

        [$width,$height]=getimagesize($image);

        if($width!==256 || $height!==320)
        {
            return response()->json(Utils::errorValidation('image',__('validation.image_square',['width'=>256,'height'=>320])));
        }

        /** @var App\Models\Account $user */
        $user=Auth::user();

        $url = $user->updateAvatar($image);

        return $url ? response()->json(['message'=>$url],202) :200;

    }
}
