<?php

namespace App\Http\Controllers\Share;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SetLanguage extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $locale = $request->input('locale');

        if(in_array($locale,['en','id']))
        {
            session(['locale'=>$locale]);
        }

        return response()->noContent();
    }
}
