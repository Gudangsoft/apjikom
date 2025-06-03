<?php

namespace App\Http\Controllers\Admin\Sempro;

use App\Http\Controllers\Controller;
use App\Models\Sempro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LimitQuota extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Sempro $sempro,Request $request)
    {
        $sempro->asosiasiManageBy(Auth::user());

        $data = $request->validate([
            'limit'=>['required','integer','min:0','max:1000000']
        ]);

        change_key($data,'limit','kouta');
        
        /** TODO */

        $updated = $sempro->update($data);

        return response()->noContent($updated?204:200);


    }
}
