<?php

// ... (previous use statements)
use App\Http\Controllers\BecomeDriverController;
use App\Http\Controllers\Driver\DashboardController as DriverDashboardController;
use App\Http\Controllers\Driver\RideController as DriverRideController;

// ... (Stripe webhook and main locale group)
Route::prefix('{locale}')
    ->where(['locale' => implode('|', config('app.supported_locales'))])
    ->middleware('setlocale')
    ->group(function () {

    // ... (all other application routes)
    Route::view('/', 'apartments.index')->name('home');

    // --- Become a Driver Route ---
    Route::middleware('auth')->group(function() {
        Route::get('/become-a-driver', [BecomeDriverController::class, 'create'])->name('drivers.create');
        Route::post('/become-a-driver', [BecomeDriverController::class, 'store'])->name('drivers.store');
    });

    // --- Guide Panel Routes ---
    // ... (guide routes)

    // --- Driver Panel Routes ---
    Route::middleware(['auth', 'driver'])
        ->prefix('driver')
        ->name('driver.')
        ->group(function () {
            Route::get('/dashboard', [DriverDashboardController::class, 'index'])->name('dashboard');
            Route::post('/rides/{ride}/accept', [DriverRideController::class, 'accept'])->name('rides.accept');
            // Add routes for completing/canceling rides later
        });

    // --- Admin Panel Routes ---
    // ... (admin routes)
});
