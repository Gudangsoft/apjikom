<?php

namespace App\Http\Controllers;

use App\Facades\Menu;
use App\Facades\WebConfig;
use App\Models\Asosiasi;
use App\Models\Menu as ModelsMenu;

abstract class AsosiasiRoot{

    protected $asosiasi = null;

    protected $menu = [];

    public function __construct(ModelsMenu $menuModel)
    {
        $mainAsoasiasi = WebConfig::get('main_asosiasi');

        if(!$mainAsoasiasi)
        {
            abort(response()->view('welcome-default'));
        }
        
        $asosiasi = Asosiasi::find($mainAsoasiasi);
        
        if(!$asosiasi)
        {
            abort(response()->view('welcome-default'));
        }

        $this->asosiasi = $asosiasi;

        $this->menu = Menu::generateMenu($menuModel->getMenuAsosiasi($asosiasi)->toArray());

    }

}