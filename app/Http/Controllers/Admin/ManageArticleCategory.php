<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Models\ArticleCategory;
use App\Models\Asosiasi;
use App\Rules\AlphaSpaces;
use Illuminate\Http\Request;

class ManageArticleCategory extends Controller
{
    public function index(Asosiasi $asosiasi,Request $request)
    {

        $asosiasi->hasAdmin($request->user());

        $data = ArticleCategory::query()
                ->where('asosiasi_id',$asosiasi->id)
                ->get();

        return response()->json(['message'=>$data]);
    }

    public function store(Asosiasi $asosiasi,Request $request,ArticleCategory $articleCategory)
    {
        $data = $request->validate([
            'names'=>['required',new AlphaSpaces,...Utils::defaultFormLength()]
        ]);

        change_key($data,'names','name');

        $asosiasi->hasAdmin($request->user());

        $data['asosiasi_id']=$asosiasi->id;

        $action = $articleCategory->addCategory($data);

        return response()->noContent($action?201:200);
    }

    public function update(ArticleCategory $category,Request $request)
    {
        $category->asosiasi->hasAdmin($request->user());

        $data = $request->validate([
            'names'=>['required',new AlphaSpaces,...Utils::defaultFormLength()]
        ]);

        change_key($data,'names','name');
        
        $update = $category->update($data);

        return response()->noContent($update?204:200);
    }
    
    public function destroy(ArticleCategory $category,Request $request)
    {
        $category->asosiasi->hasAdmin($request->user());

        return response()->noContent($category->delete()?204:200);
    }
}
