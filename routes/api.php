<?php

use App\Http\Controllers\admin\CarController;
use App\Http\Controllers\admin\UsersController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\RolesController;
use App\Http\Controllers\admin\PermissionsController;
use App\Enums\PermissionEnum;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

############################### Start:users Routes #####################################

/*Route::get('/users/edit/{id}', [UsersController::class, 'edit']);
Route::delete('/users/{id}', [UsersController::class, 'destroy']);

Route::get('/roles', [UsersController::class, 'getAllRoles']);
Route::post('/users', [UsersController::class, 'store']);
Route::post('/users/update/{id}', [UsersController::class, 'update']);*/
###############################  End:users Routes  #####################################

/*Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->get('/test-auth', function (Request $request) {
    return response()->json([
        'message' => 'Authenticated!',
        'user' => $request->user()
    ]);
});*/

/*Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [LoginController::class, 'user']);*/

    /* Admin Routes */
    /*Route::name('admin.')->group(function () {
        ############################### Start:Roles Routes #####################################
        Route::get('/roles', [RolesController::class, 'index'])
            ->name('roles.index');

        Route::post('/roles', [RolesController::class, 'store'])
            ->name('roles.store');

        Route::middleware([])->group(function () {
            Route::get('/roles/{role}', [RolesController::class, 'show'])->name('roles.show');
            Route::get('/roles/{id}/users', [RolesController::class, 'getSpecificRoleUsersData'])->name('admin.roles.users');
        });

        Route::middleware([])->group(function () {
            Route::get('/roles/{role}/edit', [RolesController::class, 'edit'])->name('roles.edit');
            Route::put('/roles/{role}', [RolesController::class, 'update'])->name('roles.update');
        });

        Route::middleware([])->group(function () {
            Route::delete('/roles/{role}', [RolesController::class, 'destroy'])->name('roles.destroy');
            Route::delete('/roles/{role}/users/{user}', [RolesController::class, 'deleteUsersAssignedToRole']);
        });*/
        ###############################  End:Roles Routes  #####################################

        ############################### Start:Permissions Routes #####################################
/*        Route::middleware([])->group(function () {
            Route::get('/permissions', [PermissionsController::class, 'index'])->name('permissions.index');
        });

        Route::post('/permissions', [PermissionsController::class, 'store'])
            ->name('permissions.store');

        Route::delete('/permissions/{permission}', [PermissionsController::class, 'destroy'])
            ->name('permissions.destroy');*/
        ###############################  End:Permissions Routes  #####################################




         ############################### Start:car type Routes #####################################
/*        Route::get('/car', [CarController::class, 'index'])
            ->name('car.index');
        Route::post('/car/add', [CarController::class, 'store']);

        Route::get('/car/edit/{id}', [CarController::class, 'edit']);

        Route::post('/car/update/{id}', [CarController::class, 'update']);
        Route::delete('/car/delete/{id}',[CarController::class, 'destroy'] );*/
        ###############################  End:Roles Routes  #####################################

/*    });
});*/
