<?php

use App\Http\Controllers\Admin\ManageAdminPesertaController;
use App\Http\Controllers\Admin\ManageSeminarController;
use App\Http\Controllers\Auth\AuthManagerController;
use App\Http\Controllers\Share\PesertaController;
use App\Http\Controllers\Super\GroupPermissionController;
use App\Http\Controllers\Super\ManageAdminUserController;
use App\Http\Controllers\Super\ManagePermissionController;
use App\Http\Controllers\Super\Permission\ByPesertaController;
use App\Http\Controllers\Super\Permission\ByRoleController;
use App\Http\Controllers\Super\Permission\ByUserController;
use App\Http\Controllers\Super\RoleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::prefix('token')->name('token.')->group(function(){

    Route::post('user',[AuthManagerController::class,'createUserToken'])->name('user');

});

Route::middleware(['auth:sanctum'])->group(function(){

    Route::apiResource('peserta',PesertaController::class)->only('index');

});


Route::prefix('super')->name('super.')->group(function(){

    Route::middleware(['auth:sanctum','superuser'])->group(function(){
        
        Route::apiResource('admin',ManageAdminUserController::class)->only(['index','store','update']);

        Route::get('permission-lists',[ManagePermissionController::class,'all'])->name('permission.all');

        Route::get('permission',[ManagePermissionController::class,'index'])->name('permission.index');

        Route::delete('permission-reset/{permission}',[ManagePermissionController::class,'destroy'])->name('permission.destroy');

        Route::get('permission/{group}/{type}',[ManagePermissionController::class,'show'])
            ->name('permission.show')
            ->whereUlid('id')
            ->whereUlid('type');

        Route::apiResource('role',RoleController::class)->only('index');

        Route::apiResource('group',GroupPermissionController::class)->only('index');

        Route::apiResource('permission-role/{group}/{role}',ByRoleController::class)->only(['store']);

        Route::post('permission-user/{group}/{user}',[ByUserController::class,'store'])->name('permission.user');
        
        Route::post('permission-peserta/{group}/{peserta}',[ByPesertaController::class,'store'])->name('permission.peserta');

        Route::post('restrict-user/{group}/{user}',[ByUserController::class,'destroy'])->name('restrict.user');

        Route::post('restrict-peserta/{group}/{peserta}',[ByPesertaController::class,'destroy'])->name('restrict.peserta');

    });

});

Route::prefix('admin')->name('admin.')->group(function(){
    
    Route::middleware(['auth:sanctum','admin'])->group(function(){

        // Route::apiResource('seminar',ManageSeminarController::class);

        Route::apiResource('peserta',ManageAdminPesertaController::class)->only(['store']);

    });
});

Route::get('unauthenticated',function(){

    return response(['message'=>__('auth.failed')],401);

})->name('unauthenticated');

Route::get('sample',function(){

    return response()->json([
        'message'=>'error 2 or more',
        'errors'=>[
            'email'=>['email error'],
            'captcha'=>['captcha not valid']
        ]
        ],422);

    // return response()->noContent(429);

});
