<?php

use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PlayerActivityController;


Route::get(
    '/',
    [FrontendController::class, 'home']
)->name('home');

Route::get(
    '/games',
    [FrontendController::class, 'games']
)->name('games.index');

Route::get(
    '/games/{game:slug}',
    [FrontendController::class, 'show']
)->name('games.show');

Route::get('/terms-and-conditions', [FrontendController::class, 'terms'])
    ->name('terms');

Route::get('/privacy-policy', [FrontendController::class, 'privacy'])
    ->name('privacy');


// Route::view('/', 'welcome', [
//     'canRegister' => Features::enabled(Features::registration()),
// ])->name('home');

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::view('dashboard', 'dashboard')->name('dashboard');
    });




// banner

Route::middleware([
    'auth',
])->prefix('{current_team}')->group(function () {

    Route::get(
        '/banners',
        [BannerController::class, 'index']
    )->name('banners.index');

    Route::get(
        '/banners/create',
        [BannerController::class, 'create']
    )->name('banners.create');

    Route::post(
        '/banners',
        [BannerController::class, 'store']
    )->name('banners.store');

    Route::get(
        '/banners/{banner}/edit',
        [BannerController::class, 'edit']
    )->name('banners.edit');

    Route::put(
        '/banners/{banner}',
        [BannerController::class, 'update']
    )->name('banners.update');

    Route::delete(
        '/banners/{banner}',
        [BannerController::class, 'destroy']
    )->name('banners.destroy');

    Route::post(
        '/banners/{banner}/duplicate',
        [BannerController::class, 'duplicate']
    )->name('banners.duplicate');

    Route::patch(
        '/banners/{banner}/toggle-status',
        [BannerController::class, 'toggleStatus']
    )->name('banners.toggle-status');
});





// game

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get(
            '/games',
            [GameController::class, 'index']
        )->name('games.index');

        Route::get(
            '/games/create',
            [GameController::class, 'create']
        )->name('games.create');

        Route::post(
            '/games',
            [GameController::class, 'store']
        )->name('games.store');

        Route::get(
            '/games/{game}/edit',
            [GameController::class, 'edit']
        )->name('games.edit');

        Route::put(
            '/games/{game}',
            [GameController::class, 'update']
        )->name('games.update');

        Route::delete(
            '/games/{game}',
            [GameController::class, 'destroy']
        )->name('games.destroy');

        Route::post(
            '/games/{game}/duplicate',
            [GameController::class, 'duplicate']
        )->name('games.duplicate');

        Route::patch(
            '/games/{game}/toggle-status',
            [GameController::class, 'toggleStatus']
        )->name('games.toggle-status');
    });






Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get(
            '/player-activities',
            [PlayerActivityController::class, 'index']
        )->name('player-activities.index');

        Route::get(
            '/player-activities/create',
            [PlayerActivityController::class, 'create']
        )->name('player-activities.create');

        Route::post(
            '/player-activities',
            [PlayerActivityController::class, 'store']
        )->name('player-activities.store');

        Route::get(
            '/player-activities/{playerActivity}/edit',
            [PlayerActivityController::class, 'edit']
        )->name('player-activities.edit');

        Route::put(
            '/player-activities/{playerActivity}',
            [PlayerActivityController::class, 'update']
        )->name('player-activities.update');

        Route::post(
            '/player-activities/{playerActivity}/duplicate',
            [PlayerActivityController::class, 'duplicate']
        )->name('player-activities.duplicate');

        Route::patch(
            '/player-activities/{playerActivity}/toggle-status',
            [PlayerActivityController::class, 'toggleStatus']
        )->name('player-activities.toggle-status');

        Route::patch(
            '/player-activities/{playerActivity}/toggle-online',
            [PlayerActivityController::class, 'toggleOnline']
        )->name('player-activities.toggle-online');

        Route::delete(
            '/player-activities/{playerActivity}',
            [PlayerActivityController::class, 'destroy']
        )->name('player-activities.destroy');
    });


Route::middleware(['auth'])->group(function () {
    Route::resource('roles', RoleController::class);

    Route::delete('roles/{role}/permissions/{permission}', [RoleController::class, 'removePermission'])
        ->name('roles.permissions.remove');

    Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::post('permissions/assign', [PermissionController::class, 'assign'])->name('permissions.assign');
    Route::post('permissions/store', [PermissionController::class, 'store'])->name('permissions.store');
    Route::delete('permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy');
    Route::get('/users', function () {
        return view('users.index');
    })->name('users.index');
});

Route::middleware(['auth'])->group(function () {
    Route::livewire('invitations/{invitation}/accept', 'pages::teams.accept-invitation')
        ->name('invitations.accept');
});

require __DIR__ . '/settings.php';
