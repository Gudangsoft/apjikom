<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\Peserta\LoginController as PesertaLoginController;
use App\Http\Controllers\Super\DashboardController as SuperDashboardController;
use App\Http\Controllers\Super\LoginController as SuperLoginController;
use App\Http\Controllers\Super\ManageAdminUserController;
use App\Http\Controllers\Super\ManagePermissionController;

Route::get('/',[HomepageController::class,'index'])->name('home');

Route::prefix('super')->name('super.')->group(function(){

    Route::get('/',function(){

        return redirect(route('super.dashboard'));

    });

    Route::resource('login',SuperLoginController::class)->only(['index','store']);
    
    Route::middleware(['auth','superuser'])->group(function(){
        
        Route::get('dashboard',[SuperDashboardController::class,'index'])->name('dashboard');

        Route::get('administrator',[ManageAdminUserController::class,'create'])->name('administrator');

        Route::get('permission',[ManagePermissionController::class,'create'])->name('permission');
    });
        
});

Route::prefix('admin')->name('admin.')->group(function(){

    Route::get('/',function(){

        return redirect(route('admin.dashboard'));

    });

    Route::resource('login',LoginController::class)->only(['index','store']);

    Route::middleware(['auth','admin'])->group(function(){

        Route::get('dashboard',[DashboardController::class,'index'])->name('dashboard');
    });

});

Route::prefix('peserta')->name('peserta')->middleware('peserta')->group(function(){

});

/** PUBLIC AREA */

Route::post('logout',[LogoutController::class,'store'])->name('logout');

Route::resource('login',PesertaLoginController::class)->only(['index','store']);

Route::get('sample',function(){

    return view('samples.index');

});
