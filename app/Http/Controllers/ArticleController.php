<?php

namespace App\Http\Controllers;

use App\Facades\Menu;
use App\Facades\WebConfig;
use App\Models\Article;
use App\Models\Asosiasi;
use App\Models\Menu as ModelsMenu;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function show(Article $article,Asosiasi $asosiasi,ModelsMenu $menuModel)
    {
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

        return view('articles.show',compact('article','menu'));
    }
}
