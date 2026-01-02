<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserRoleController;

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

// Public routes - Authentication
Route::prefix('v1/auth')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->name('auth.login');
});

// Protected routes - Authentication
Route::middleware(['auth:api'])->prefix('v1/auth')->group(function () {
    Route::get('info', [AuthController::class, 'info'])->name('auth.info');
    Route::post('logout', [AuthController::class, 'logout'])->name('auth.logout');
});

// Protected routes - Admin & User
Route::middleware(['auth:api'])->prefix('v1')->group(function () {
    // Routes quản lý roles
    Route::middleware(['permission:manage roles'])->group(function () {
        Route::apiResource('roles', RoleController::class);
        Route::get('roles/{id}/users', [RoleController::class, 'users'])->name('roles.users');
    });

    // Routes lấy danh sách permissions (không cần quyền đặc biệt, chỉ cần auth)
    Route::get('permissions', [RoleController::class, 'permissions'])->name('permissions.index');

    // Routes gán roles cho users
    Route::middleware(['permission:assign roles'])->group(function () {
        Route::get('users/{user}/roles', [UserRoleController::class, 'show'])->name('users.roles.show');
        Route::put('users/{user}/roles', [UserRoleController::class, 'update'])->name('users.roles.update');
    });
});

