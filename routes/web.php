<?php

use App\Http\Controllers\GarageController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaketRentalController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('drivers', DriverController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('garages', GarageController::class);
    // Route CRUD Armada menggunakan CarController
    Route::resource('armada', CarController::class);
    Route::resource('paket-rentals', PaketRentalController::class);
});
// Endpoint API untuk praktikum deployment // punya kanta
Route ::get ('/api/bunnies', function () {
    return \App\Models\PaketRental::all();
});

// route testing json zamzam
Route::get('/api/testing/zamzam', function () {
    return [
        'status' => 'success',
        'message' => 'API is working',
        'data' => 'TESTING JSON RESPONSE',
    ];
});

//abyan tp5
Route::get('/api/drivers', function () {
    return \App\Models\Driver::all();
});

Route::get('/api/cars', function () {
    return \App\Models\Car::all();
});

require __DIR__.'/auth.php';