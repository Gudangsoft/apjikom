<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends AsosiasiRoot
{
    public function show(Page $page)
    {
        $page->isPublished();

        $menu = $this->menu;

        $asosiasi = $this->asosiasi;

        return view('pages.show',compact('page','asosiasi','menu'));
    }
}
