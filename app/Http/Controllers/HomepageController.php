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

        $sempro = $asosiasi->sempro()
                            ->with(['asosiasi:id,nama,logo'])
                            ->whereDate('tgl_selesai','>',now())
                            ->active()
                            ->withCount(['peserta as total_peserta'=>function($query){
                                $query->whereNotNull('payment_validate_at')
                                        ->whereNotNull('approve_by');
                            }])
                            ->orderBy('tgl_buka','desc')
                            ->limit(6)
                            ->get();

        $sempro = $sempro->map(function($data){

            $data->url = route('static.seminar-webinar.show',$data->id);

            $data->labelReader($data);

            return $data;
        });

        $banners = $asosiasi->banner;

        $webAsosiasi = $asosiasi->web;

        $additional = [
            'asosiasi_contact'=>$asosiasi->kontak,
            'articles'=>$articles,
            'banners'=>$banners,
            'sempro'=>$sempro,
            'webAsosiasi'=>$webAsosiasi,
            'links'=>[
                'all_article'=>route('static.articles.index'),
                'all_sempro'=>route('static.seminar-webinar.index')
            ]
        ];
                            
        return view('welcome',compact('menu','asosiasi','additional'));
    }
}
