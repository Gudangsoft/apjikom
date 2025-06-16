<?php

namespace App\Http\Controllers;

use App\Facades\Menu;
use App\Facades\WebConfig;
use App\Models\Asosiasi;
use App\Models\Menu as ModelsMenu;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show(Page $page,Asosiasi $asosiasi,ModelsMenu $menuModel)
    {
        $page->isPublished();

        $mainAsoasiasi = WebConfig::get('main_asosiasi');

        if(!$mainAsoasiasi)
        {
            return view('welcome-default');
        }

        $menu = [];

        $asosiasi = Asosiasi::find($mainAsoasiasi);

        if($asosiasi)
        {
            $menu = Menu::generateMenu($menuModel->getMenuAsosiasi($asosiasi)->toArray());
        }

        return view('pages.show',compact('page','menu'));
    }
}
