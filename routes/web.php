<?php
use App\Http\Controllers\{AdminController, AuthController, DashboardController};
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;

// API в web-группе: сессии и CSRF работают из коробки
Route::prefix('api')->group(function () {
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', fn () => request()->user());
        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::get('accounts/{account}', [DashboardController::class, 'account']);
        Route::put('layout', [DashboardController::class, 'saveLayout']);
        Route::post('demo', [DashboardController::class, 'generate']);
        Route::middleware(Admin::class)->prefix('admin')->group(function () {
            Route::get('/', [AdminController::class, 'index']);
            Route::patch('users/{user}', [AdminController::class, 'toggle']);
            Route::delete('users/{user}', [AdminController::class, 'destroy']);
        });
    });
});
Route::view('/{any?}', 'app')->where('any', '^(?!api).*$'); // ЧПУ для React Router
