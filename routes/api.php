<?php

use App\Facades\Utils;
use App\Http\Controllers\Account\Asosiasi\JoinAsosiasi;
use App\Http\Controllers\Account\AsosiasiController as AccountAsosiasiController;
use App\Http\Controllers\Account\Auth\RegisterController;
use App\Http\Controllers\Account\Auth\UpdatePasswordController;
use App\Http\Controllers\Account\ManageProfileController;
use App\Http\Controllers\Account\Profile\CompleteProfile;
use App\Http\Controllers\Account\Profile\UploadAvatarImage;
use App\Http\Controllers\Admin\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\AuthManagerController;
use App\Http\Controllers\Admin\Asosiasi\TipeAsosiasiController;
use App\Http\Controllers\Admin\Asosiasi\UpdateStatus;
use App\Http\Controllers\Admin\Image\TextEditorCopy;
use App\Http\Controllers\Admin\Image\TextEditorUpload;
use App\Http\Controllers\Admin\Image\UploadLogoAsosiasi;
use App\Http\Controllers\Admin\Image\UploadBrosurSempro;
use App\Http\Controllers\Admin\LibrariesController;
use App\Http\Controllers\Admin\ManageAsosiasiController;
use App\Http\Controllers\Admin\ManageSemproController;
use App\Http\Controllers\Admin\Profile\UpdateAvatarImage;
use App\Http\Controllers\Admin\Profile\UploadAvatarImage as AdminUploadAvatarImage;
use App\Http\Controllers\Admin\Sempro\AsosiasiController;
use App\Http\Controllers\IdentityController;
use App\Http\Controllers\Share\AccountController;
use App\Http\Controllers\Super\Auth\ResetPasswordController as SuperResetPasswordController;
use App\Http\Controllers\Super\ManageAdminUserController;
use App\Http\Controllers\Super\ManagePermissionController;
use App\Http\Controllers\Super\Permission\ActionController;
use App\Http\Controllers\Super\Permission\GroupPermissionController;
use App\Http\Controllers\Super\Permission\ByAccountController;
use App\Http\Controllers\Super\Permission\ByRoleController;
use App\Http\Controllers\Super\Permission\ByUserController;
use App\Http\Controllers\Super\Permission\RestrictAccountController;
use App\Http\Controllers\Super\Permission\RestrictUserController;
use App\Http\Controllers\Super\Permission\RoleController;
use App\Http\Controllers\Super\ResetPasswordAdminController;
use App\Http\Controllers\Super\Trash\DeleteTrash;
use App\Http\Controllers\Super\Trash\ListTrash;
use App\Http\Controllers\Super\Trash\RestoreTrash;
use App\Models\Asosiasi;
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
            
            /**Verified User Only */
            
            Route::middleware('verified')->group(function(){

                Route::get('asosiasi-join/{asosiasi}',JoinAsosiasi::class)->name('asosiasi-join');
                         
            });
            
        });
        
    });

    Route::prefix('asosiasi')->name('asosiasi.')->group(function(){

        Route::apiResource('/',AccountAsosiasiController::class)->only('index');
    });

});

Route::prefix('super')->name('super.')->group(function(){

    Route::middleware(['auth:sanctum','superuser'])->group(function(){

        Route::apiResource('admins',ManageAdminUserController::class)->only(['index','store','update']);

        /** Permission */

        Route::apiResource('accounts',AccountController::class)->only('index');
        

        Route::apiResource('roles',RoleController::class)->only('index');

        Route::apiResource('groups',GroupPermissionController::class)->only('index');

        Route::apiResource('permissions',ManagePermissionController::class)->only('index');

        Route::get('permission-actions',ActionController::class)->name('permission-actions');

        Route::delete('permission-reset/{permission}',[ManagePermissionController::class,'destroy'])->name('permission.destroy');

        Route::get('permission-show/{group}/{type}',[ManagePermissionController::class,'show'])
            ->name('permission.show')
            ->whereUlid('id')
            ->whereUlid('type');

        Route::post('permission-role/{group}/{role}',ByRoleController::class)->name('permission-role');

        Route::post('permission-user/{group}/{user}',ByUserController::class)->name('permission-user');
        
        Route::post('permission-account/{group}/{account}',ByAccountController::class)->name('permission-account');

        Route::post('permission-restrict-user/{group}/{user}',RestrictUserController::class)->name('permission-restrict-user');

        Route::post('permission-restrict-account/{group}/{account}',RestrictAccountController::class)->name('permission-restrict-account');

        /** Password */

        Route::post('reset-password',SuperResetPasswordController::class)->name('reset-password');

        Route::post('reset-password-user',ResetPasswordAdminController::class)->name('reset-password-user');

        /** Trash */

        Route::get('trash-list/{model}',ListTrash::class)->name('trash-list')
                ->whereAlpha('model');

        Route::get('trash-restore/{model}/{id}',RestoreTrash::class)->name('trash-restore')
                ->whereAlpha('model')
                ->whereUlid('id');
    });

});

Route::prefix('admin')->name('admin.')->group(function(){
    
    Route::middleware(['auth:sanctum','administrator'])->group(function(){

        Route::post('reset-password',ResetPasswordController::class)->name('reset-password');

        Route::post('update-avatar',AdminUploadAvatarImage::class)->name('update-avatar');

        /** Asosiasi */

        Route::apiResource('asosiasi',ManageAsosiasiController::class)->only(['index','store','update']);

        Route::post('asosiasi-status/{asosiasi}',UpdateStatus::class)->name('asosiasi-status');

        Route::get('asosiasi-tipe',TipeAsosiasiController::class)->name('asosiasi-tipe');

        Route::post('asosiasi-upload-logo/{asosiasi}',UploadLogoAsosiasi::class)->name('upload-logo');

        Route::apiResource('libraries',LibrariesController::class)->only(['index']);

        Route::post('texteditor-upload/{destination}/{id}',TextEditorUpload::class)->name('texteditor-upload')
                ->whereAlpha('destination')
                ->whereUlid('id');

        Route::get('texteditor-copy/{destination}/{id}/{resources}',TextEditorCopy::class)->name('texteditor-copy')
                ->whereAlpha('destination')
                ->whereUlid('id')
                ->whereUlid('resources');

        /** Sempro */

        Route::get('sempro-asosiasi',AsosiasiController::class)->name('sempro-asosiasi');

        Route::apiResource('sempro',ManageSemproController::class)->only(['index','store','update']);

        Route::post('sempro-upload-brosur/{sempro}',UploadBrosurSempro::class)->name('sempro-upload-brosur');

    });
});

Route::prefix('share')->name('share.')->group(function(){

    Route::middleware('auth:sanctum')->group(function(){
        Route::get('profile',IdentityController::class)->name('profile');
    });

});

Route::get('sample',function(){
    return response()->json(Utils::ErrorValidation('tgl_buka','asasassas'),422);
});

Route::get('unauthenticated',function(){

    return response(['message'=>__('auth.failed')],401);

})->name('unauthenticated');

