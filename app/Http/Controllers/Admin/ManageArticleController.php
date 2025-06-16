<?php

namespace App\Http\Controllers\Admin;

use App\Enum\ArticleStatus;
use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Http\Requests\FilterRequest;
use App\Models\Article;
use App\Models\Asosiasi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ManageArticleController extends AdminRoot
{
    public function create(Asosiasi $asosiasi,Request $request)
    {

        $asosiasi->hasAdmin($request->user());

        return view('admin.article')->with('menu',$this->menu())->with('asosiasi',$asosiasi);
    }

    public function index(Asosiasi $asosiasi,FilterRequest $request)
    {

        $asosiasi->hasAdmin($request->user());

        /** @var \Illuminate\Pagination\LengthAwarePaginator $data */
        $data  = Article::query()
                ->with('author')
                ->with('category')
                ->where('asosiasi_id',$asosiasi->id)
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                ->when($request->filled('articleStatus'),fn($q)=>$q->publishStatus($request->articleStatus))
                ->paginate($request->limitPage());

                $data->getCollection()->transform(function($data)use($asosiasi){
        
                    $data->url = $data->link($asosiasi->website);

                    $data->created = $data->created;

                    $data->published_label = $data->published_at ? Carbon::parse($data->published_at)->diffForHumans() : null;

                    $data->status_label = $data->statusReader();

                    return $data;
                });
        
                return response()->json($data);
    }

    public function update(Article $article,ArticleRequest $request)
    {
        $article->isOwner();

        $article->asosiasi->hasAdmin($request->user());

        $data = $request->validated();

        /** Cek link di deskripsi */

        if(array_key_exists('deskripsi',$data))
        {
            Utils::filterImageDeskripsi($article,$data['deskripsi']);
        }

        $update = $article->updateArticle($data);

        return response()->noContent($update?204:200);
    }

    public function store(Asosiasi $asosiasi,ArticleRequest $request)
    {
        $title = $request->validated('title');

        /** @var App\Models\User $user */
        $user = $request->user();

        $asosiasi->hasAdmin($user);

        $saved = $user->createArticle([
            'title'=>$title,
            'status'=>ArticleStatus::DRAFT,
            'asosiasi_id'=>$asosiasi->id
        ]);

        return $saved->exists ? response()->json(['message'=>$saved->refresh()->toArray()],202) 
                            : response()->noContent(200);
    }
}
