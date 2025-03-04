<?php

use App\Http\Controllers\Admin\ManageSeminarController;
use App\Http\Controllers\Super\ManageAdminUserController;
use App\Http\Controllers\Super\PermissionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::prefix('super')->name('super.')->group(function(){

    Route::middleware(['auth:sanctum','superuser'])->group(function(){

        Route::apiResource('admin',ManageAdminUserController::class);

        Route::apiResource('permission',PermissionController::class);

    });

});

Route::prefix('admin')->name('admin.')->group(function(){
    
    Route::middleware(['auth:sanctum','admin'])->group(function(){

        Route::apiResource('seminar',ManageSeminarController::class);

    });
});

Route::get('unauthenticated',function(){

    return response(['message'=>__('auth.failed')],401);

})->name('unauthenticated');