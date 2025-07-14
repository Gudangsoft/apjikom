<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterRequest;
use App\Models\Article;
use App\Models\Asosiasi;
use Illuminate\Http\Request;
use PhpParser\Node\Arg;

class ArticleController extends AsosiasiRoot
{
    public function index(FilterRequest $request)
    {
        $menu = $this->menu;

        $asosiasi = $this->asosiasi;

        /** Articles */

        /** @var \Illuminate\Pagination\LengthAwarePaginator $articles */
        $articles  = Article::query()
                    ->publishedArticle()
                    ->where('asosiasi_id',$asosiasi->id)
                    ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                    ->latest()
                    ->paginate($request->limitPage());

                    $articles->getCollection()->transform(function($data)use($asosiasi){
                        
                        $data->url = $data->link($asosiasi->website);
                        
                        $data->labelReader($data);
                        
                        return $data;
                    });

        $articleCategories = $asosiasi->articleCategory()
                            ->latest()
                            ->limit(10)
                            ->get();

        return view('articles.index',compact('menu','asosiasi','articles','articleCategories'));
    }

    public function show(Article $article)
    {
        $menu = $this->menu;

        $asosiasi = $this->asosiasi;

        $article = Article::query()
                        ->publishedArticle()
                        ->where('id',$article->id)
                        ->first();
        
        $article->url = $article->link($asosiasi->website);

        $article->labelReader($article);

        $additional = [
            'article'=>$article,
            'asosiasi_id'=>$asosiasi->id
        ];

        return view('articles.show',compact('menu','asosiasi','additional'));
    }
}
