<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\FilterArticleRequest;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Asosiasi;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index(Asosiasi $asosiasi,FilterArticleRequest $request)
    {
        $category = null;

        if($request->filled('category'))
        {
            $find = ArticleCategory::where('name',strtolower($request->category))
                            ->first();

            if($find)
            {
                $category = $find;
            }
        }

        /** @var \Illuminate\Pagination\LengthAwarePaginator $data */
        $data  = Article::query()
                ->publishedArticle()
                ->where('asosiasi_id',$asosiasi->id)
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                ->when($request->filled('category')&&(bool)$category,fn($q)=>$q->where('category_id',$category->id))
                ->when($request->filled('author'),fn($q)=>$q->where('author_id',$request->author))
                ->when($request->boolean('isOldest'),fn($q)=>$q->oldest())
                ->unless($request->boolean('isOldest'),fn($q)=>$q->latest())                
                ->paginate($request->limitPage());

                $data->getCollection()->transform(function($data)use($asosiasi){
        
                    $data->url = $data->link($asosiasi->website);

                    $data->labelReader($data);

                    return $data;
                });
        
        return response()->json($data);
    }
}
