<?php

namespace App\Http\Controllers;

use App\Enum\ArticleStatus;
use App\Facades\Menu;
use App\Facades\WebConfig;
use App\Http\Requests\FilterRequest;
use App\Models\Article;
use App\Models\Asosiasi;
use App\Models\Menu as ModelsMenu;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(ModelsMenu $menuModel,FilterRequest $request)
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

        /** Articles */

        /** @var \Illuminate\Pagination\LengthAwarePaginator $articles */
        $articles  = Article::query()
                    ->publishStatus(ArticleStatus::PUBLISHED)
                    ->with('author')
                    ->with('category')
                    ->where('asosiasi_id',$asosiasi->id)
                    ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                    ->latest()
                    ->paginate($request->limitPage());

                    $articles->getCollection()->transform(function($data)use($asosiasi){
                        
                        $data->url = $data->link($asosiasi->website);
                        
                        $data->labelReader($data);
                        
                        return $data;
                    });
        

        return view('articles.index',compact('menu','articles'));
    }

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
