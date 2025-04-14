<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\Peserta\DashboardController as PesertaDashboardController;
use App\Http\Controllers\Peserta\LoginController as PesertaLoginController;
use App\Http\Controllers\Peserta\LoginGoogleController;
use App\Http\Controllers\Peserta\RegisterController;
use App\Http\Controllers\Super\DashboardController as SuperDashboardController;
use App\Http\Controllers\Super\LoginController as SuperLoginController;
use App\Http\Controllers\Super\ManageAdminUserController;
use App\Http\Controllers\Super\ManagePermissionController;
use Laravel\Fortify\Http\Controllers\RegisteredUserController;
use Laravel\Socialite\Facades\Socialite;

Route::get('/',[HomepageController::class,'index'])->name('home');

Route::prefix('super')->name('super.')->group(function(){

    Route::get('/',function(){

        return redirect(route('super.dashboard'));

    })->name('root');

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

    })->name('root');

    Route::resource('login',LoginController::class)->only(['index','store']);

    Route::middleware(['auth','admin'])->group(function(){

        Route::get('dashboard',[DashboardController::class,'index'])->name('dashboard');
    });

});

Route::name('peserta.')->group(function(){

    Route::get('register',[RegisterController::class,'index'])->name('register');
    
    Route::resource('login',PesertaLoginController::class)->only(['index','store']);

    Route::middleware(['auth:peserta','peserta'])->group(function(){

        Route::get('dashboard',[PesertaDashboardController::class,'index'])->name('dashboard');
    });

});

/** PUBLIC AREA */

Route::post('logout',[LogoutController::class,'store'])->name('logout');

Route::post('/register',[RegisteredUserController::class,'store'])
    ->middleware(['guest:'.config('fortify.guard'),'throttle:register'])
    ->name('register.store');

Route::get('/login/google',[LoginGoogleController::class,'index'])->name('register.google');

Route::get('/auth/google/callback',[LoginGoogleController::class,'store'])->name('callback.google');

Route::post('/google-one-tap-login',[LoginGoogleController::class,'oneTap'])->name('one_tap.goole');


