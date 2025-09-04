<?php

declare(strict_types=1);

use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Support\Facades\Route;
use Lightit\Authentication\App\Controllers\LoginController;
use Lightit\Authentication\App\Controllers\LogoutController;
use Lightit\Authentication\App\Controllers\RefreshController;
use Lightit\Users\App\Controllers\{GetUserController, DeleteUserController, ListUserController, StoreUserController, UpdateUserController};
use Lightit\Users\Domain\Models\User;
use PostHog\PostHog;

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

Route::middleware('auth:sanctum')
    ->get('/me', function (#[CurrentUser] $user) {
        return response()->json([
            'data' => $user,
        ]);
    });

/*
|--------------------------------------------------------------------------
| Users Routes
|--------------------------------------------------------------------------
*/
Route::prefix('users')
    ->middleware([])
    ->group(static function (): void {
        Route::get('/', ListUserController::class);
        Route::get('/{user}', GetUserController::class)
            ->withTrashed()
            ->whereNumber('user');
        Route::post('/', StoreUserController::class);
        Route::put('/{user}', UpdateUserController::class)
            ->whereNumber('user');
        Route::delete('/{user}', DeleteUserController::class)
            ->whereNumber('user');
    });

Route::prefix('auth')->group(static function (): void {
    Route::post('login', LoginController::class);
    Route::middleware(['auth:api', 'postHog'])->group(static function (): void {
        Route::get('beta', function (#[CurrentUser] User $user) {
            $isFlagEnabled = PostHog::isFeatureEnabled('new-logo', $user->email);
            return response()->json([
                'data' => $isFlagEnabled ? 'The feature new-logo is enabled for beta testers' : 'The feature new-logo is disabled',
            ]);
        });
        Route::post('logout', LogoutController::class);
        Route::post('refresh', RefreshController::class);
    });
});
