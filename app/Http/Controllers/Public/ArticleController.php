<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Models\Article;
use App\Models\Asosiasi;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index(Asosiasi $asosiasi,FilterRequest $request)
    {

        /** @var \Illuminate\Pagination\LengthAwarePaginator $data */
        $data  = Article::query()
                ->publishedArticle()
                ->where('asosiasi_id',$asosiasi->id)
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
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
