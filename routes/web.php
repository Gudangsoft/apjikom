<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Auth\LoginController as AdminLoginController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\Account\Auth\ForgotPasswordController;
use App\Http\Controllers\Account\DashboardController as AccountDashboardController;
use App\Http\Controllers\Account\Auth\LoginController as AccountLoginController;
use App\Http\Controllers\Account\Auth\LoginGoogleController;
use App\Http\Controllers\Account\Auth\RegisterController;
use App\Http\Controllers\Account\Auth\ResetPasswordController;
use App\Http\Controllers\Account\ManageProfileController as AccountManageProfileController;
use App\Http\Controllers\Admin\ManageProfileController as AdminManageProfileController;
use App\Http\Controllers\Admin\ManageSeminarController;
use App\Http\Controllers\Account\ManageSeminarController as AccountManageSeminarController;
use App\Http\Controllers\Admin\ManageAsosiasiController;
use App\Http\Controllers\Super\ManageProfileController as SuperManageProfileController;
use App\Http\Controllers\Super\DashboardController as SuperDashboardController;
use App\Http\Controllers\Super\Auth\LoginController as SuperLoginController;
use App\Http\Controllers\Super\ManageAdminUserController;
use App\Http\Controllers\Super\ManagePermissionController;
use App\Utils\ImageGenerator;
use Laravel\Fortify\Http\Controllers\RegisteredUserController;

Route::get('/',[HomepageController::class,'create'])->name('home');

Route::prefix('super')->name('super.')->group(function(){

    Route::get('/',function(){

        return redirect(route('super.dashboard'));

    })->name('root');

    Route::get('login',[SuperLoginController::class,'create'])->name('login.create');

    Route::post('login',[SuperLoginController::class,'store'])->name('login.store');
    
    Route::middleware(['auth','superuser'])->group(function(){
        
        Route::get('dashboard',[SuperDashboardController::class,'create'])->name('dashboard');

        Route::get('administrator',[ManageAdminUserController::class,'create'])->name('administrator');

        Route::get('permission',[ManagePermissionController::class,'create'])->name('permission');

        Route::get('profiles',[SuperManageProfileController::class,'create'])->name('profiles');
    });
        
});

Route::prefix('admin')->name('admin.')->group(function(){

    Route::get('/',function(){

        return redirect(route('admin.dashboard'));

    })->name('root');

    Route::get('login',[AdminLoginController::class,'create'])->name('login.create');

    Route::post('login',[AdminLoginController::class,'store'])->name('login.store');

    Route::middleware(['auth','administrator'])->group(function(){

        Route::get('dashboard',[DashboardController::class,'create'])->name('dashboard');

        Route::get('profiles',[AdminManageProfileController::class,'create'])->name('profiles');

        Route::get('asosiasi',[ManageAsosiasiController::class,'create'])->name('asosiasi');

        // Route::get('seminars',[ManageSeminarController::class,'create'])->name('seminars');

    });

});

Route::name('account.')->group(function(){

    Route::get('register',[RegisterController::class,'create'])->name('register.create');

    Route::get('forgot-password',ForgotPasswordController::class)->name('forgot-password');

    Route::post('register',[RegisteredUserController::class,'store'])
        ->middleware(['guest:'.config('fortify.guard'),'throttle:register'])
        ->name('register.store');
    
    Route::get('login',[AccountLoginController::class,'create'])->name('login.create');

    Route::post('login',[AccountLoginController::class,'store'])->name('login.store');

    Route::middleware(['auth:account','account'])->group(function(){

        Route::get('dashboard',[AccountDashboardController::class,'create'])->name('dashboard');

        Route::get('profiles',[AccountManageProfileController::class,'create'])->name('profiles');

        Route::get('seminars',[AccountManageSeminarController::class,'create'])->name('seminars');
    });

});

/** PUBLIC AREA */

Route::post('logout',[LogoutController::class,'store'])->name('logout');

Route::get('password-reset',ResetPasswordController::class)
        ->name('password.reset');

Route::name('google.')->group(function(){

    Route::get('/login/google',[LoginGoogleController::class,'create'])->name('register');

    Route::get('/auth/google/callback',[LoginGoogleController::class,'store'])->name('callback');

    Route::post('/google-one-tap-login',[LoginGoogleController::class,'oneTap'])->name('one-tap');
});

Route::get('sample',function(){

    return response((new ImageGenerator)->jpegImage())->header('Content-Type','image/jpeg');

});

Route::get('tes',function(){
        return view('samples.index');
});





