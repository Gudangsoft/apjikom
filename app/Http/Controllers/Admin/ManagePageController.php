<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Http\Requests\PageRequest;
use App\Models\Asosiasi;
use App\Models\Page;
use Illuminate\Http\Request;

class ManagePageController extends AdminRoot
{

    public function create(Asosiasi $asosiasi,Request $request)
    {

        $asosiasi->hasAdmin($request->user());

        return view('admin.page')->with('menu',$this->menu())->with('asosiasi',$asosiasi);
    }

    public function index(Asosiasi $asosiasi,FilterRequest $request)
    {

        /** @var \Illuminate\Pagination\LengthAwarePaginator $data */
        $data  = Page::query()
                ->where('asosiasi_id',$asosiasi->id)
                ->when(!$request->user()->super(),fn($q)=>$q->asosiasiAdminArea($request->user()))
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                ->when($request->filled('published'),fn($q)=>$q->publishStatus($request->published))
                ->orderBy('title')
                ->paginate($request->limitPage());

                $data->getCollection()->transform(function($data)use($asosiasi){
        
                    $data->url = $data->link($asosiasi->website);

                    return $data;
                });
        
                return response()->json($data);
    }

    public function update(Asosiasi $asosiasi,Page $page,PageRequest $request)
    {
        $data = $request->validated();

        $asosiasi->hasAdmin($request->user());

        /** Cek link di deskripsi */

        if(array_key_exists('deskripsi',$data))
        {
            Utils::filterImageDeskripsi($page,$data['deskripsi']);
        }

        return response()->noContent($page->update($data)?204:200);
    }
    
    public function store(Asosiasi $asosiasi,PageRequest $request)
    {
        $title = $request->validated('title');

        $asosiasi->hasAdmin($request->user());

        $saved = Page::create([
            'title'=>$title,
            'asosiasi_id'=>$asosiasi->id
        ]);

        return $saved->exists ? response()->json(['message'=>$saved->refresh()->toArray()],202) 
                            : response()->noContent(200);
    }
}
