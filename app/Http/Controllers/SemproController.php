<?php

namespace App\Http\Controllers;

use App\Models\Sempro;
use Illuminate\Http\Request;

class SemproController extends AsosiasiRoot
{
    public function index()
    {
        $menu = $this->menu;

        $asosiasi = $this->asosiasi;

        return view('sempro.index',compact('asosiasi','menu'));
    }

    public function show(Sempro $seminar_webinar)
    {
        $seminar_webinar->isActive();

        $data = Sempro::query()
                    ->where('id',$seminar_webinar->id)
                    ->active()
                    ->with(['asosiasi:id,nama,logo'])
                    ->first();

        $data->url = route('static.seminar-webinar.show',$data->id);

        $data->labelReader($data);

        $data->makeHidden('url_grup_wa');

        $menu = $this->menu;

        $asosiasi = $this->asosiasi;

        return view('sempro.show',compact('asosiasi','menu','data'));
    }
}
