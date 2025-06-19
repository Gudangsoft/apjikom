<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends AsosiasiRoot
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        $menu = $this->menu;

        $asosiasi = $this->asosiasi;

        return view('static.about',compact('asosiasi','menu'));
    }
}
