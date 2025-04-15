<?php

namespace App\Http\Controllers;

use App\Facades\Menu;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function create()
    {
        $menu = Menu::createMenu()
        ->simpleMenu(route('home'),'Home')
        ->simpleDropdownMenu('Berita',function($dropdown){
            $dropdown->simpleMenu('#','Artikel')
            ->simpleMenu('#','Video');
        })
        ->simpleMenu('#','Jurnal')
        ->simpleDropdownMenu('Seminar & Webinar',function($dropdown){
            $dropdown->simpleMenu('#','Terjadwal')
            ->simpleMenu('#','Selesai');
        })
        ->simpleDropdownMenu('Konsorsium',function($dropdown){
            $dropdown->simpleMenu('#','Pengurus')
            ->simpleMenu('#','Tentang');
        })
        ->simpleMenu('#','Kerjasama')
        ->simpleDropdownMenu('Member',function($dropdown){
            $dropdown->simpleMenu('#','Daftar')
            ->simpleMenu('#','Anggota');
        })
        ->simpleMenu(route('peserta.login.create'),'Login')
        ->getList();
        
        return view('welcome',compact('menu'));
    }
}
