<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Menu;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminRoot extends Controller
{
    public function menu()
    {
        return Menu::createMenu()
        ->iconMenu(asset('assets/home.svg'),route('admin.dashboard'),'Home')
        ->iconDropdownMenu(asset('assets/master.svg'),'Pustaka Data',function($dropdown){
            $dropdown->simpleMenu(route('admin.asosiasi'),'Asosiasi')
                    ->simpleMenu(route('admin.member'),'Member');
                    // ->simpleMenu('#','Surat Tugas');
            })
        ->iconDropdownMenu(asset('assets/seminar.svg'),'Seminar & Prosiding',function($dropdown){
            $dropdown
            ->simpleMenu(route('admin.sempro'),'Sempro')
            ->simpleMenu(route('admin.peserta'),'Peserta');
            // ->simpleMenu('#','Validasi tagihan');
        })
        ->iconMenu(asset('assets/globe.svg'),route('admin.website'),'Website')
        // ->iconDropdownMenu(asset('assets/posts.svg'),'Berita Kampusku',function($dropdown){
        //         $dropdown->simpleMenu('#','Post berita')
        //         ->simpleMenu('#','Validasi berita');
        // })
        // ->iconDropdownMenu(asset('assets/globe.svg'),'Website',function($dropdown){
        //     $dropdown
        //     ->simpleMenu(route('admin.menu-builder'),'Menu')
        //     ->simpleMenu(route('admin.peserta'),'Page')
        //     ->simpleMenu(route('admin.peserta'),'Artikel');
        // })        
        ->getList();
    }
}
