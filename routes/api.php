<?php

use App\Http\Controllers\Admin\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\ManageAdminPesertaController;
use App\Http\Controllers\Admin\ManageSeminarController;
use App\Http\Controllers\Auth\AuthManagerController;
use App\Http\Controllers\Peserta\UpdateNameController;
use App\Http\Controllers\Share\PesertaController;
use App\Http\Controllers\Super\Auth\ResetPasswordController as SuperResetPasswordController;
use App\Http\Controllers\Super\ManageAdminUserController;
use App\Http\Controllers\Super\ManagePermissionController;
use App\Http\Controllers\Super\Permission\ActionController;
use App\Http\Controllers\Super\Permission\GroupPermissionController;
use App\Http\Controllers\Super\Permission\ByPesertaController;
use App\Http\Controllers\Super\Permission\ByRoleController;
use App\Http\Controllers\Super\Permission\ByUserController;
use App\Http\Controllers\Super\Permission\RestrictPesertaController;
use App\Http\Controllers\Super\Permission\RestrictUserController;
use App\Http\Controllers\Super\Permission\RoleController;
use App\Http\Controllers\Super\ResetPasswordAdminController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\PasswordResetLinkController;

Route::prefix('token')->name('token.')->group(function(){

    Route::post('user',[AuthManagerController::class,'createUserToken'])->name('user');

    Route::post('peserta',[AuthManagerController::class,'createPesertaToken'])->name('peserta');

});

Route::prefix('v1')->name('peserta.')->group(function(){

    Route::middleware(['auth:sanctum','peserta'])->group(function(){

        Route::post('user/update-name',UpdateNameController::class)->name('update-name');

        Route::post('user/reset-password',[PasswordResetLinkController::class,'store'])->name('reset-password');

    });

});

Route::prefix('super')->name('super.')->group(function(){

    Route::middleware(['auth:sanctum','superuser'])->group(function(){

        Route::apiResource('pesertas',PesertaController::class)->only('index');
        
        Route::apiResource('admins',ManageAdminUserController::class)->only(['index','store','update']);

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
        
        Route::post('permission-peserta/{group}/{peserta}',ByPesertaController::class)->name('permission-peserta');

        Route::post('permission-restrict-user/{group}/{user}',RestrictUserController::class)->name('permission-restrict-user');

        Route::post('permission-restrict-peserta/{group}/{peserta}',RestrictPesertaController::class)->name('permission-restrict-peserta');

        Route::post('reset-password',SuperResetPasswordController::class)->name('reset-password');

        Route::post('reset-password-user',ResetPasswordAdminController::class)->name('reset-password-user');

    });

});

Route::prefix('admin')->name('admin.')->group(function(){
    
    Route::middleware(['auth:sanctum','admin'])->group(function(){

        // Route::apiResource('seminar',ManageSeminarController::class);

        Route::apiResource('pesertas',ManageAdminPesertaController::class)->only(['store']);

        Route::post('reset-password',ResetPasswordController::class)->name('reset-password');

    });
});

Route::get('unauthenticated',function(){

    return response(['message'=>__('auth.failed')],401);

})->name('unauthenticated');

