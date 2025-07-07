<?php

use App\Http\Controllers\Account\Asosiasi\JoinAsosiasi;
use App\Http\Controllers\Account\Asosiasi\MembercardDownload;
use App\Http\Controllers\Account\Asosiasi\ReactivateMember;
use App\Http\Controllers\Account\AsosiasiController as AccountAsosiasiController;
use App\Http\Controllers\Account\Auth\RegisterController;
use App\Http\Controllers\Account\Auth\UpdatePasswordController;
use App\Http\Controllers\Account\ManageProfileController;
use App\Http\Controllers\Account\ManageSertifikatController;
use App\Http\Controllers\Account\Picture\UploadProofPayment;
use App\Http\Controllers\Account\Profile\CompleteProfile;
use App\Http\Controllers\Account\Profile\UploadAvatarImage;
use App\Http\Controllers\Account\Sempro\AbsensiKehadiran;
use App\Http\Controllers\Account\Sempro\JoinSempro;
use App\Http\Controllers\Account\Sempro\PrintSertifikat;
use App\Http\Controllers\Account\SemproController as AccountSemproController;
use App\Http\Controllers\Admin\Auth\ResetPasswordController as AdminResetPasswordController;
use App\Http\Controllers\Admin\Banner\RemoveDescription;
use App\Http\Controllers\Admin\Config\AdminConfiguration;
use App\Http\Controllers\Admin\Image\TextEditorCopy as AdminTextEditorCopy;
use App\Http\Controllers\Admin\Image\TextEditorUpload as AdminTextEditorUpload;
use App\Http\Controllers\Auth\AuthManagerController;
use App\Http\Controllers\Admin\Picture\UploadBrosurSempro;
use App\Http\Controllers\Admin\LibrariesController as AdminLibrariesController;
use App\Http\Controllers\Admin\ManageArticleCategory;
use App\Http\Controllers\Admin\ManageArticleController;
use App\Http\Controllers\Admin\ManageAsosiasiController as AdminManageAsosiasiController;
use App\Http\Controllers\Admin\ManageBannerAsosiasi;
use App\Http\Controllers\Admin\ManageMemberController;
use App\Http\Controllers\Admin\ManageMenuController;
use App\Http\Controllers\Admin\ManagePageController;
use App\Http\Controllers\Admin\ManagePesertaController;
use App\Http\Controllers\Admin\ManageSemproController;
use App\Http\Controllers\Admin\ManageWebAsosiasi;
use App\Http\Controllers\Admin\Member\ApproveMember;
use App\Http\Controllers\Admin\Member\ApproveReactivate;
use App\Http\Controllers\Admin\Member\NotificationMember;
use App\Http\Controllers\Admin\Peserta\ApprovePeserta;
use App\Http\Controllers\Admin\Picture\UploadSertifikatSempro;
use App\Http\Controllers\Admin\Picture\UploadThumbnailArticle;
use App\Http\Controllers\Admin\Profile\UploadAvatarImage as AdminUploadAvatarImage;
use App\Http\Controllers\Admin\Sempro\LimitQuota as SemproLimitQuota;
use App\Http\Controllers\Admin\Sempro\PreviewSertifikat;
use App\Http\Controllers\Admin\Sempro\PrintSertifikatPeserta;
use App\Http\Controllers\Admin\Sempro\UpdateAbsensiManual as SemproUpdateAbsensiManual;
use App\Http\Controllers\Admin\Sempro\UpdateAbsensiOtomatis as SemproUpdateAbsensiOtomatis;
use App\Http\Controllers\Admin\Sempro\UpdateLock as SemproUpdateLock;
use App\Http\Controllers\Admin\Sempro\UpdatePrintSertifikat as SemproUpdatePrintSertifikat;
use App\Http\Controllers\Admin\Sempro\UpdateSistemAbsensi as SemproUpdateSistemAbsensi;
use App\Http\Controllers\Admin\Sempro\UpdateStatus as SemproUpdateStatus;
use App\Http\Controllers\Admin\ShareAsosiasiController;
use App\Http\Controllers\Admin\WebAsosiasi\SetProfile;
use App\Http\Controllers\Admin\WebAsosiasi\SetSocmed;
use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\SemproController as PublicSemproController;
use App\Http\Controllers\Sempro\AbsensiViaImage;
use App\Http\Controllers\Share\IdentityController;
use App\Http\Controllers\Share\SetLanguage;
use App\Http\Controllers\Super\Asosiasi\PreviewMembercard;
use App\Http\Controllers\Super\Asosiasi\TipeAsosiasiController;
use App\Http\Controllers\Super\Asosiasi\UpdateStatus;
use App\Http\Controllers\Super\Auth\ResetPasswordController;
use App\Http\Controllers\Super\Image\TextEditorCopy;
use App\Http\Controllers\Super\Image\TextEditorUpload;
use App\Http\Controllers\Super\LibrariesController;
use App\Http\Controllers\Super\ManageAdminAsosiasi;
use App\Http\Controllers\Super\ManageAdminUserController;
use App\Http\Controllers\Super\ManageAsosiasiController;
use App\Http\Controllers\Super\ManageWebConfiguration;
use App\Http\Controllers\Super\Picture\UploadLogoAsosiasi;
use App\Http\Controllers\Super\Picture\UploadMemberCard;
use App\Http\Controllers\Super\ResetPasswordAdminController;
use App\Http\Controllers\Super\Trash\ListTrash;
use App\Http\Controllers\Super\Trash\RestoreTrash;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\PasswordResetLinkController;

Route::prefix('token')->name('token.')->group(function(){

    Route::post('user',[AuthManagerController::class,'createUserToken'])->name('user');

    Route::post('account',[AuthManagerController::class,'createAccountToken'])->name('account');

});

Route::prefix('v1')->group(function(){

    Route::prefix('account')->name('account.')->group(function(){

        Route::post('register',[RegisterController::class,'store'])->name('register');
                
        Route::middleware(['auth:sanctum','account'])->group(function(){

            Route::post('update-password',UpdatePasswordController::class)->name('update-password');
                    
            Route::post('reset-password',[PasswordResetLinkController::class,'store'])->name('reset-password');
            
            Route::post('completing-profile',CompleteProfile::class)->name('completing-profile');

            Route::get('profile',[ManageProfileController::class,'show'])->name('profile');

            Route::post('update-avatar',UploadAvatarImage::class)->name('update-avatar');

            Route::post('update-profile',[ManageProfileController::class,'update'])->name('update-profile');

            Route::get('asosiasi',[AccountAsosiasiController::class,'index'])->name('asosiasi.index');
            
            /**Verified User Only */
            
            Route::middleware('verified')->group(function(){

                Route::get('asosiasi-join/{asosiasi}',JoinAsosiasi::class)->name('asosiasi-join');

                Route::get('asosiasi-reactivate/{asosiasi}',ReactivateMember::class)->name('asosiasi-reactivate');

                Route::get('asosiasi-membercard-download/{asosiasi}',MembercardDownload::class)->name('asosiasi-membercard-download');

                Route::get('sempro-join/{sempro}',JoinSempro::class)->name('sempro-join');

                Route::post('sempro-payment-proof/{sempro}',UploadProofPayment::class)->name('sempro-payment-proof');

                Route::get('sempro-sertifikat/{sempro}',PrintSertifikat::class)->name('sempro-sertifikat');

                Route::get('sempro-absen/{sempro}',AbsensiKehadiran::class)->name('sempro-absen');

                Route::post('sempro-absen-image/{sempro}',AbsensiViaImage::class)->name('sempro-absen-image');

                Route::apiResource('sertifikat',ManageSertifikatController::class)->only('index');
                         
            });
            
        });
        
    });

    Route::prefix('sempro')->name('sempro.')->group(function(){

        Route::middleware(['auth:sanctum','account'])->group(function(){

            Route::apiResource('/',AccountSemproController::class)->only('index');

        });
    });

    Route::prefix('public')->name('public.')->group(function(){

        Route::get('seminar-webinar/{asosiasi}',[PublicSemproController::class,'index'])->name('seminar-webinar.index');

        Route::get('article/{asosiasi}',[ArticleController::class,'index'])->name('article.index');
    });

});

Route::prefix('super')->name('super.')->group(function(){

    Route::middleware(['auth:sanctum','superuser'])->group(function(){

        /** Asosiasi */

        Route::apiResource('asosiasi',ManageAsosiasiController::class)->only(['index','store','update']);

        Route::post('asosiasi-status/{asosiasi}',UpdateStatus::class)->name('asosiasi-status');

        Route::get('asosiasi-tipe',TipeAsosiasiController::class)->name('asosiasi-tipe');

        Route::post('asosiasi-upload-logo/{asosiasi}',UploadLogoAsosiasi::class)->name('upload-logo');

        Route::post('asosiasi-upload-membercard/{asosiasi}',UploadMemberCard::class)->name('upload-membercard');

        Route::get('asosiasi-preview-membercard/{asosiasi}',PreviewMembercard::class)->name('preview-membercard');

        Route::apiResource('libraries',LibrariesController::class)->only(['index']);

        Route::post('texteditor-upload/{destination}/{id}',TextEditorUpload::class)->name('texteditor-upload')
        ->whereAlpha('destination')
        ->whereUlid('id');

        Route::get('texteditor-copy/{destination}/{id}/{resources}',TextEditorCopy::class)->name('texteditor-copy')
                ->whereAlpha('destination')
                ->whereUlid('id')
                ->whereUlid('resources');

        Route::get('asosiasi-admin',[ManageAdminAsosiasi::class,'index'])->name('asosiasi-admin');

        Route::get('asosiasi-add-admin/{asosiasi}/{user}',[ManageAdminAsosiasi::class,'store'])->name('asosiasi-add-admin');

        Route::delete('asosiasi-remove-admin/{asosiasi}/{user}',[ManageAdminAsosiasi::class,'destroy'])->name('asosiasi-remove-admin');

        /** Administrator */

        Route::apiResource('admins',ManageAdminUserController::class)->only(['index','store','update']);

        /** Password */

        Route::post('reset-password',ResetPasswordController::class)->name('reset-password');

        Route::post('reset-password-user',ResetPasswordAdminController::class)->name('reset-password-user');

        /** Trash */

        Route::get('trash-list/{model}',ListTrash::class)->name('trash-list')
                ->whereAlpha('model');

        Route::get('trash-restore/{model}/{id}',RestoreTrash::class)->name('trash-restore')
                ->whereAlpha('model')
                ->whereUlid('id');

        /** Web configuration */

        Route::post('set-webconfig',[ManageWebConfiguration::class,'store'])->name('set-webconfig');

        Route::get('get-webconfig/{config}',[ManageWebConfiguration::class,'show'])->name('get-webconfig');

        Route::delete('remove-webconfig/{config}',[ManageWebConfiguration::class,'destroy'])->name('remove-webconfig');
    });

});

Route::prefix('admin')->name('admin.')->group(function(){
    
    Route::middleware(['auth:sanctum','administrator'])->group(function(){

        Route::post('reset-password',AdminResetPasswordController::class)->name('reset-password');

        Route::post('update-avatar',AdminUploadAvatarImage::class)->name('update-avatar');

        /** Notification */

        Route::get('member-notification',NotificationMember::class)->name('member-notification');

        /** Share Asosiasi */

        Route::get('share-asosiasi',ShareAsosiasiController::class)->name('share-asosiasi');

        /** Configuration */

        Route::post('set-config',[AdminConfiguration::class,'store'])->name('set-config');

        Route::get('get-config/{config}',[AdminConfiguration::class,'show'])->name('get-config');

        Route::delete('remove-config/{config}',[AdminConfiguration::class,'destroy'])->name('remove-config');

        /** Asosiasi */

        Route::apiResource('asosiasi',AdminManageAsosiasiController::class)->only(['index','show']);

        Route::apiResource('libraries',AdminLibrariesController::class)->only(['index']);

        Route::post('texteditor-upload/{destination}/{id}',AdminTextEditorUpload::class)->name('texteditor-upload')
                ->whereAlpha('destination')
                ->whereUlid('id');

        Route::get('texteditor-copy/{destination}/{id}/{resources}',AdminTextEditorCopy::class)->name('texteditor-copy')
                ->whereAlpha('destination')
                ->whereUlid('id')
                ->whereUlid('resources');

        /** Menu builder for Asosiasi */

        Route::get('menu-asosiasi/{asosiasi}',[ManageMenuController::class,'index'])->name('menu-asosiasi.index');

        Route::post('menu-asosiasi/{asosiasi}',[ManageMenuController::class,'store'])->name('menu-asosiasi.store');

        Route::put('menu-asosiasi/{asosiasi}/{menu}',[ManageMenuController::class,'update'])->name('menu-asosiasi.update');

        Route::delete('menu-asosiasi/{asosiasi}/{menu}',[ManageMenuController::class,'destroy'])->name('menu-asosiasi.destroy');
        
        Route::post('menu-asosiasi-reorder/{asosiasi}',[ManageMenuController::class,'reorder'])->name('menu-asosiasi-reorder');

        /** Web Configuration */

        Route::get('banner-asosiasi/{asosiasi}',[ManageBannerAsosiasi::class,'index'])->name('banner-asosiasi.index');

        Route::post('banner-asosiasi/{asosiasi}',[ManageBannerAsosiasi::class,'store'])->name('banner-asosiasi.store');

        Route::delete('banner-asosiasi/{banner}',[ManageBannerAsosiasi::class,'destroy'])->name('banner-asosiasi.destroy');

        Route::put('banner-asosiasi/{banner}',[ManageBannerAsosiasi::class,'update'])->name('banner-asosiasi.update');

        Route::get('banner-asosiasi-reset/{banner}',RemoveDescription::class)->name('banner-asosiasi-reset');

        /** Web Asosiasi */

        Route::get('web-asosiasi/{asosiasi}',[ManageWebAsosiasi::class,'index'])->name('web-asosiasi.index');

        /** --Profile */

        Route::put('web-asosiasi-profile/{asosiasi}',[SetProfile::class,'update'])->name('web-asosiasi-profile.update');

        Route::delete('web-asosiasi-profile/{asosiasi}',[SetProfile::class,'destroy'])->name('web-asosiasi-profile.destroy');

        /** --Socmed */

        Route::put('web-asosiasi-socmed/{asosiasi}',[SetSocmed::class,'update'])->name('web-asosiasi-socmed.update');

        Route::delete('web-asosiasi-socmed/{asosiasi}',[SetSocmed::class,'destroy'])->name('web-asosiasi-socmed.destroy');

        /** Page */

        Route::get('page-asosiasi/{asosiasi}',[ManagePageController::class,'index'])->name('page-asosiasi.index');

        Route::post('page-asosiasi/{asosiasi}',[ManagePageController::class,'store'])->name('page-asosiasi.store');

        Route::put('page-asosiasi/{asosiasi}/{page}',[ManagePageController::class,'update'])->name('page-asosiasi.update');

        /** Article */

        Route::get('article-asosiasi/{asosiasi}',[ManageArticleController::class,'index'])->name('article-asosiasi.index');

        Route::post('article-asosiasi/{asosiasi}',[ManageArticleController::class,'store'])->name('article-asosiasi.store');

        Route::put('article-asosiasi/{article}',[ManageArticleController::class,'update'])->name('article-asosiasi.update');

        Route::post('article-upload-thumbnail/{article}',UploadThumbnailArticle::class)->name('article-upload-thumbnail');

        /** Article Category */

        Route::get('article-category/{asosiasi}',[ManageArticleCategory::class,'index'])->name('article-category.index');

        Route::post('article-category/{asosiasi}',[ManageArticleCategory::class,'store'])->name('article-category.store');

        Route::put('article-category/{category}',[ManageArticleCategory::class,'update'])->name('article-category.update');

        Route::delete('article-category/{category}',[ManageArticleCategory::class,'destroy'])->name('article-category.destroy');

        /** Members */

        Route::apiResource('member',ManageMemberController::class)->only(['index']);

        Route::get('member-approve/{asosiasi}/{account}',ApproveMember::class)->name('member-approve');

        Route::get('member-approve-reactivate/{asosiasi}/{account}',ApproveReactivate::class)->name('member-approve-reactivate');

        /** Sempro */

        Route::apiResource('sempro',ManageSemproController::class)->only(['index','store','update','destroy']);

        Route::post('sempro-upload-brosur/{sempro}',UploadBrosurSempro::class)->name('sempro-upload-brosur');

        Route::post('sempro-upload-sertifikat/{sempro}',UploadSertifikatSempro::class)->name('sempro-upload-sertifikat');

        Route::post('sempro-status/{sempro}',SemproUpdateStatus::class)->name('sempro-status');

        Route::post('sempro-lock/{sempro}',SemproUpdateLock::class)->name('sempro-lock');

        Route::post('sempro-quota/{sempro}',SemproLimitQuota::class)->name('sempro-quota');

        Route::post('sempro-print-sertifikat/{sempro}',SemproUpdatePrintSertifikat::class)->name('sempro-print-sertifikat');

        Route::post('sempro-absensi-setting/{sempro}',SemproUpdateSistemAbsensi::class)->name('sempro-absensi-setting');

        Route::post('sempro-absensi-manual/{sempro}',SemproUpdateAbsensiManual::class)->name('sempro-absensi-manual');

        Route::post('sempro-absensi-otomatis/{sempro}',SemproUpdateAbsensiOtomatis::class)->name('sempro-absensi-otomatis');

        Route::get('sempro-preview-sertifikat/{sempro}',PreviewSertifikat::class)->name('preview-sertifikat');

        /** Peserta */

        Route::apiResource('peserta',ManagePesertaController::class)->only(['index']);

        Route::get('peserta-approve/{sempro}/{account}',ApprovePeserta::class)->name('peserta-approve');

        Route::get('peserta-print-sertifikat/{peserta}',PrintSertifikatPeserta::class)->name('peserta-print-sertifikat');

    });
});

Route::prefix('share')->name('share.')->group(function(){

    Route::post('set-language',SetLanguage::class)->name('set-language');

    Route::middleware('auth:sanctum')->group(function(){
        Route::get('profile',IdentityController::class)->name('profile');
    });

});

Route::get('sample',function(){

    $data = [];

    $b = ['avatar.png','kta_placeholder.png','sertifikat_placeholder.png','membercard.png'];

    for($x=0;$x<20;$x++)
    {
        array_push($data,[
            "id"=>1,
            "kode"=>'default',
            "asosiasi"=>[
                "nama"=>fake()->paragraph(),
                "logo"=>null
            ],
            "account"=>[
                "name"=>fake()->name(),
                "avatar"=>null
            ],
            "sempro"=>[
                "judul"=>fake()->paragraph(),
                "cetak_sertifikat"=>rand(0,1),
                "tgl_buka"=>fake()->dateTimeBetween()->format('d-m-Y'),
                "tgl_selesai"=>fake()->dateTimeBetween()->format('d-m-Y'),
                "brosur"=>$b[array_rand($b,1)]
            ]
            ]);
    }

    return response()->json(['message'=>$data]);
});

Route::get('unauthenticated',function(){

    return response(['message'=>__('auth.failed')],401);

})->name('unauthenticated');

