<?php

use App\Http\Controllers\Admin\ManageAdminPesertaController;
use App\Http\Controllers\Admin\ManageSeminarController;
use App\Http\Controllers\Auth\AuthManagerController;
use App\Http\Controllers\Super\ManageAdminUserController;
use App\Http\Controllers\Super\Permission\ByRoleController;
use App\Http\Controllers\Super\Permission\ByUserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('token')->name('token.')->group(function(){

    Route::post('user',[AuthManagerController::class,'createUserToken'])->name('user');

});


Route::prefix('super')->name('super.')->group(function(){

    Route::middleware(['auth:sanctum','superuser'])->group(function(){
        
        Route::apiResource('admin',ManageAdminUserController::class)->only(['index','store','update']);

        Route::apiResource('permission-role/{group}/{role}',ByRoleController::class)->only(['store']);

        Route::apiResource('permission-user/{group}/{user}',ByUserController::class)->only(['store']);

    });

});

Route::prefix('admin')->name('admin.')->group(function(){
    
    Route::middleware(['auth:sanctum','admin'])->group(function(){

        Route::apiResource('seminar',ManageSeminarController::class);

        Route::apiResource('peserta',ManageAdminPesertaController::class)->only(['store']);

    });
});

Route::get('unauthenticated',function(){

    return response(['message'=>__('auth.failed')],401);

})->name('unauthenticated');

Route::put('sample',function(){
    dd(request()->all());
});