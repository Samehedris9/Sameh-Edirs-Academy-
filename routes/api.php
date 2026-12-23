<?php

use App\Http\Controllers\Api\V1\Admin\PasswordRecoveryController;
use App\Http\Controllers\Api\V1\Admin\UserController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\Parent\ChildrenController;
use App\Http\Controllers\Api\V1\Student\ProfileController;
use Illuminate\Support\Facades\Route;

// All routes here are served under /api/v1 (see bootstrap/app.php).
Route::get('health', HealthController::class)->middleware('throttle:60,1')->name('api.v1.health');

// Public authentication endpoints (rate-limited inside AuthService / PasswordRecoveryService and route throttle).
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->name('api.v1.auth.login');
    Route::post('password/recovery-request', [AuthController::class, 'requestRecovery'])
        ->middleware('throttle:10,1')
        ->name('api.v1.auth.password.recovery-request');
    Route::post('password/recover', [AuthController::class, 'completeRecovery'])
        ->middleware('throttle:10,1')
        ->name('api.v1.auth.password.recover');
});

// Protected endpoints: Sanctum authentication + active account check on every request.
Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('me', [AuthController::class, 'me'])->name('api.v1.auth.me');
        Route::post('logout', [AuthController::class, 'logout'])->name('api.v1.auth.logout');
        Route::post('password/change', [AuthController::class, 'changePassword'])->name('api.v1.auth.password.change');
    });

    // Student-only endpoints.
    Route::middleware('account_type:student')->prefix('student')->group(function () {
        Route::get('profile', [ProfileController::class, 'show'])->name('api.v1.student.profile');
    });

    // Resource endpoint governed by StudentProfilePolicy (owner student, active linked parent, or authorized staff).
    Route::get('students/{student}', [ProfileController::class, 'showById'])->name('api.v1.students.show');

    // Parent-only endpoints (active linked children only).
    Route::middleware('account_type:parent')->prefix('parent')->group(function () {
        Route::get('children', [ChildrenController::class, 'index'])->name('api.v1.parent.children.index');
        Route::get('children/{student}', [ChildrenController::class, 'show'])->name('api.v1.parent.children.show');
    });

    // Administrative endpoints (staff account type + explicit permission).
    Route::middleware('account_type:staff')->prefix('admin')->group(function () {
        Route::get('users', [UserController::class, 'index'])
            ->middleware('permission:users.view')
            ->name('api.v1.admin.users.index');
        Route::post('users/{user}/disable', [UserController::class, 'disable'])
            ->middleware('permission:users.disable')
            ->name('api.v1.admin.users.disable');
        Route::get('recovery-requests', [PasswordRecoveryController::class, 'index'])
            ->middleware('permission:users.view')
            ->name('api.v1.admin.recovery-requests.index');
        Route::post('users/{user}/recovery-code', [PasswordRecoveryController::class, 'issue'])
            ->middleware('permission:users.update')
            ->name('api.v1.admin.users.recovery-code');
    });
});
