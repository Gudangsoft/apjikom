<?php

namespace App\Http\Controllers\Admin\Banner;

use App\Http\Controllers\Controller;
use App\Models\WebBanner;
use Illuminate\Http\Request;

class RemoveDescription extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(WebBanner $banner,Request $request)
    {
        $banner->asosiasi->hasAdmin($request->user());

        $update = $banner->update([
            'caption'=>null,
            'url'=>null,
            'url_text'=>null
        ]);

        return response()->noContent($update?204:200);
    }
}
