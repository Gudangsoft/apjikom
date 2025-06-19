<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomepageController extends AsosiasiRoot
{
    public function create()
    {
        $menu = $this->menu;

        $asosiasi = $this->asosiasi;

        $articles = $asosiasi
                        ->article()
                        ->publishedArticle()
                        ->orderBy('updated_at','desc')
                        ->orderBy('published_at','desc')
                        ->limit(4)
                        ->get();
        $articles = $articles->map(function($data)use($asosiasi){
            
            $data->url = $data->link($asosiasi->website);
                        
            $data->labelReader($data);
            
            return $data;
        });
              
        return view('welcome',compact('menu','asosiasi','articles'));
    }
}
