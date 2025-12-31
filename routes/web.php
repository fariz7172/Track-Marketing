<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Driver;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing page
// Landing page
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('driver.dashboard');
    }
    return view('welcome');
});

// Redirect dashboard based on role
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('driver.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {
        
        // Dashboard
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/api/drivers', [Admin\DashboardController::class, 'getActiveDrivers'])->name('api.drivers');
        
        // Vehicles Management
        Route::resource('vehicles', Admin\VehicleController::class);
        
        // Drivers Management
        Route::resource('drivers', Admin\DriverController::class);
        
        // Trips Management
        Route::resource('trips', Admin\TripController::class);
        Route::get('trips/{trip}/monitor', [Admin\TripController::class, 'monitor'])->name('trips.monitor');
        Route::get('api/trips/{trip}/location', [Admin\TripController::class, 'getLocation'])->name('api.trip.location');
    });

/*
|--------------------------------------------------------------------------
| Driver Routes
|--------------------------------------------------------------------------
*/
Route::prefix('driver')
    ->middleware(['auth', 'role:driver'])
    ->name('driver.')
    ->group(function () {
        
        // Dashboard
        Route::get('/', [Driver\DashboardController::class, 'index'])->name('dashboard');
        
        // Active Trip
        Route::get('/trip', [Driver\TripController::class, 'active'])->name('trip.active');
        Route::post('/trip/{trip}/start', [Driver\TripController::class, 'start'])->name('trip.start');
        Route::post('/trip/{trip}/complete', [Driver\TripController::class, 'complete'])->name('trip.complete');
        
        // Location Update (AJAX)
        Route::post('/location', [Driver\TripController::class, 'updateLocation'])->name('location.update');
        
        // History
        Route::get('/history', [Driver\TripController::class, 'history'])->name('history');
    });

require __DIR__.'/auth.php';
