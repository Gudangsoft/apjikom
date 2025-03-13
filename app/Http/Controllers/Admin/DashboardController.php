<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Menu;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $menu = Menu::createMenu()
        ->iconMenu(asset('assets/home.svg'),'#','Home')
        ->iconDropdownMenu(asset('assets/seminar.svg'),'Seminar & Prosiding',function($dropdown){
            $dropdown->simpleMenu('#','Sempro jadwal')
            ->simpleMenu('#','Sempro list')
            ->simpleMenu('#','Peserta')
            ->simpleMenu('#','Sertifikat')
            ->simpleMenu('#','Validasi tagihan');
        })
        ->iconDropdownMenu(asset('assets/posts.svg'),'Berita Kampusku',function($dropdown){
                $dropdown->simpleMenu('#','Post berita')
                ->simpleMenu('#','Validasi berita');
        })
        ->getList();

    return view('admin.dashboard.index',compact('menu'));
    }
}
