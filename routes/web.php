<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Account\AsosiasiController;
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
use App\Http\Controllers\Account\ManageSertifikatController as AccountManageSertifikatController;
use App\Http\Controllers\Account\SemproController as AccountSemproController;
use App\Http\Controllers\Account\Profile\CompleteProfile;
use App\Http\Controllers\Admin\ManageArticleController;
use App\Http\Controllers\Admin\ManageProfileController as AdminManageProfileController;
use App\Http\Controllers\Admin\ManageAsosiasiController;
use App\Http\Controllers\Admin\ManageMemberController;
use App\Http\Controllers\Admin\ManageMenuController;
use App\Http\Controllers\Admin\ManagePageController;
use App\Http\Controllers\Admin\ManagePesertaController;
use App\Http\Controllers\Admin\ManageSemproController;
use App\Http\Controllers\Admin\ManageWebAsosiasi;
use App\Http\Controllers\Admin\Sempro\PreviewSertifikat;
use App\Http\Controllers\Admin\WebsiteController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SemproController;
use App\Http\Controllers\Super\Asosiasi\PreviewMembercard;
use App\Http\Controllers\Super\ManageProfileController as SuperManageProfileController;
use App\Http\Controllers\Super\DashboardController as SuperDashboardController;
use App\Http\Controllers\Super\Auth\LoginController as SuperLoginController;
use App\Http\Controllers\Super\ManageAdminUserController;
use App\Http\Controllers\Super\ManageAsosiasiController as SuperManageAsosiasiController;
use App\Http\Controllers\Super\ManageTrashController;
use App\Models\Account;
use App\Models\Article;
use App\Models\Asosiasi;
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

        Route::get('asosiasi',[SuperManageAsosiasiController::class,'create'])->name('asosiasi');

        Route::get('administrator',[ManageAdminUserController::class,'create'])->name('administrator');

        Route::get('trash',[ManageTrashController::class,'create'])->name('trash');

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

        Route::get('sempro',[ManageSemproController::class,'create'])->name('sempro');

        Route::get('member',[ManageMemberController::class,'create'])->name('member');

        Route::get('peserta',[ManagePesertaController::class,'create'])->name('peserta');

        Route::get('website',WebsiteController::class)->name('website');

        Route::get('menu-asosiasi/{asosiasi}',[ManageMenuController::class,'create'])->name('menu-asosiasi.create');

        Route::get('page-asosiasi/{asosiasi}',[ManagePageController::class,'create'])->name('page-asosiasi');

        Route::get('article-asosiasi/{asosiasi}',[ManageArticleController::class,'create'])->name('article-asosiasi');

        Route::get('web-asosiasi/{asosiasi}',[ManageWebAsosiasi::class,'create'])->name('web-asosiasi.create');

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
    
    Route::get('complete-profile',[CompleteProfile::class,'create'])->middleware('auth:account')->name('complete-profile.create');

    Route::middleware(['auth:account','account'])->group(function(){
        
        Route::get('dashboard',[AccountDashboardController::class,'create'])->name('dashboard');

        Route::get('asosiasi',[AsosiasiController::class,'create'])->name('asosiasi');
        
        Route::get('profiles',[AccountManageProfileController::class,'create'])->name('profiles');

        Route::get('sempro',[AccountSemproController::class,'create'])->name('sempro');

        Route::get('sertifikat',[AccountManageSertifikatController::class,'create'])->name('sertifikat');
        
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

Route::name('static.')->group(function(){

    Route::resource('pages',PageController::class)->only(['show']);

    Route::resource('members',MemberController::class)->only(['index','show']);

    Route::resource('articles',ArticleController::class)->only(['index','show']);

    Route::resource('seminar-webinar',SemproController::class)->only(['index','show']);

    Route::get('about-us',AboutController::class)->name('about-us');

});

Route::get('sample',function(){
    return view('samples.index');
});

Route::get('tes/{asosiasi}',function(Asosiasi $asosiasi){

        $user = Account::first();

        $dataAsosiasi = $user->asosiasi()
                    ->wherePivot('asosiasi_id',$asosiasi->id)
                    ->first();

        $dataAsosiasi->pivotMemberAsosiasi($dataAsosiasi);

        $status = $dataAsosiasi->getMemberStatus();

        $dataAsosiasi->member_status_label= $status;

        $dataAsosiasi->makeHidden('pivot');

        $membercard = $dataAsosiasi->kartu_anggota;

        $avatar = $user->avatar;

        $data =[
            'No.Anggota'=>'SM000002323',
            'nama'=>$user->name,
            'Institusi'=>$user->detail->nama_institusi,
            'Kontak'=>$user->detail->kontak,
            'Alamat'=>$user->detail->alamat,
            'Berlaku'=>$dataAsosiasi->validfor_label,
            'Disahkan'=>$dataAsosiasi->join_label,
        ];

        return view('samples.index',compact('data','membercard','avatar'));
});





