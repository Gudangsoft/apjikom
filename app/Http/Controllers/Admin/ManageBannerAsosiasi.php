<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Http\Requests\BannerRequest;
use App\Models\Asosiasi;
use App\Models\WebBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManageBannerAsosiasi extends Controller
{

    public function index(Asosiasi $asosiasi)
    {
        $banners = $asosiasi->banner;

        return response()->json(['message'=>$banners]);
    }

    public function store(Asosiasi $asosiasi,BannerRequest $request)
    {
        $asosiasi->hasAdmin($request->user());

        $data = $request->validated();

        [$width,$height]=getimagesize($data['image']);

        [$bannerWidth,$bannerHeight]=Utils::pictureSize('banner');

        if($width!==$bannerWidth || $height!==$bannerHeight)
        {
            return response()->json(Utils::errorValidation('image',__('validation.image_square',['width'=>$bannerWidth,'height'=>$bannerHeight])));
        }

        $banner = $asosiasi->addBannerWebsite($asosiasi,$data);

        return response()->noContent($banner->exists()?201:200);

    }

    public function update(WebBanner $banner,Request $request)
    {
        $banner->asosiasi->hasAdmin(Auth::user());

        $validation = (new BannerRequest())->rules();

        unset($validation['image']);

        $data = $request->validate($validation);

        return response()->noContent($banner->update($data)?204:200);
        
    }

    public function destroy(WebBanner $banner)
    {
        $banner->asosiasi->hasAdmin(Auth::user());

        return response()->noContent($banner->deleteBanner()?204:200);
    }
}
