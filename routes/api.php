<?php

use App\Http\Controllers\API\PermissionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\RoleController;

Route::prefix('v1')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Public Routes
    |--------------------------------------------------------------------------
    */

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    /*
    |--------------------------------------------------------------------------
    | Protected Routes (Sanctum)
    |--------------------------------------------------------------------------
    */

    Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {

        // Current User
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);

        /*
        |--------------------------------------------------------------------------
        | User Management
        |--------------------------------------------------------------------------
        */

        Route::apiResource('users', UserController::class);

        // Role assign/remove
        Route::post('/users/{user}/roles', [UserController::class, 'assignRole'])
            ->middleware('permission:assign-role');

        Route::delete('/users/{user}/roles', [UserController::class, 'removeRole'])
            ->middleware('permission:remove-role');

        // Direct permission
        Route::post('/users/{user}/permissions', [UserController::class, 'assignPermission'])
            ->middleware('permission:assign-permission');
            
        /*
        |--------------------------------------------------------------------------
        | Role Management
        |--------------------------------------------------------------------------
        */

        Route::post('/roles/{role}/permissions', [RoleController::class, 'assignPermission'])
            ->middleware('permission:assign-permission-to-role');

        Route::apiResource('permissions', PermissionController::class);
    });

});