<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Peserta\LoginController as PesertaLoginController;
use App\Http\Controllers\Super\DashboardController as SuperDashboardController;
use App\Http\Controllers\Super\LoginController as SuperLoginController;

Route::get('/', function () {

    return view('welcome');
    
});

Route::prefix('super')->name('super.')->group(function(){

    Route::resource('login',SuperLoginController::class)->only(['index','store']);
    
    Route::middleware(['auth','superuser'])->group(function(){
        
        Route::get('dashboard',[SuperDashboardController::class,'index'])->name('dashboard');
    });
        
});

Route::prefix('admin')->name('admin.')->group(function(){

    Route::resource('login',LoginController::class)->only(['index','store']);

    Route::middleware(['auth','admin'])->group(function(){

        Route::get('dashboard',[DashboardController::class,'index'])->name('dashboard');
    });

});

Route::prefix('peserta')->name('peserta')->middleware('peserta')->group(function(){

});

/** PUBLIC AREA */

Route::resource('login',PesertaLoginController::class)->only(['index','store']);

Route::get('sample',function(){
    return view('samples.index');
});
