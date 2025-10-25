<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController; // Import the new Controller

// The default route
Route::get('/', function () {
    return view('home'); // or a custom welcome view
})->name('home');

// Routes for your User Management submenu
Route::prefix('admin')->group(function () {

    // --- User Management Routes ---

    // 1. Register User (Creation Form - GET)
    Route::get('/users/create', function () {
        return view('admin.users.create');
    })->name('admin.users.create');

    // 🌟 FIX: Add the POST route to handle form submission
    Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');

    // 2. Users List (Index Page - GET)
    Route::get('/users', function () {
        return view('admin.users.index');
    })->name('admin.users.index');

    // 3. User Roles
    Route::get('/roles', function () {
        return view('admin.roles.index');
    })->name('admin.roles.index');
// routes/web.php - inside the 'admin' group

// --- Drivers Management Routes ---

// 1. Add Driver (Creation Form - GET)
    Route::get('/drivers/create', function () {
        return view('admin.drivers.create');
    })->name('admin.drivers.create');

// 2. Manage Drivers (Index Page - GET)
    Route::get('/drivers', function () {
        return view('admin.drivers.index');
    })->name('admin.drivers.index');

// 3. Store Driver (Submission - POST)
// This is critical for the form on 'admin.drivers.create'
    Route::post('/drivers', function () {
        // In a real app, this would call a Controller method to save the data.
        return redirect()->route('admin.drivers.index')->with('success', 'Driver registered!');
    })->name('admin.drivers.store');
    // routes/web.php - inside the 'admin' group

// --- Vehicle Management Routes ---

// 1. Add Vehicle (Creation Form - GET)
    Route::get('/vehicles/create', function () {
        return view('admin.vehicles.create');
    })->name('admin.vehicles.create');

// 2. Manage Vehicles (Index Page - GET)
    Route::get('/vehicles', function () {
        return view('admin.vehicles.index');
    })->name('admin.vehicles.index');

// 3. Store Vehicle (Submission - POST)
// This is the action route for the form on the 'create' page.
    Route::post('/vehicles', function () {
        // In a real application, this would call a Controller method to save data.
        return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle added successfully!');
    })->name('admin.vehicles.store');
    // routes/web.php - inside the 'admin' group

// --- Vehicle Model Management Routes ---

// 1. Add Car Model (Creation Form - GET)
    Route::get('/VehicleModels/create', function () {
        return view('admin.VehicleModels.create');
    })->name('admin.VehicleModels.create');

// 2. View Car Models (Index Page - GET)
    Route::get('/VehicleModels', function () {
        return view('admin.VehicleModels.index');
    })->name('admin.VehicleModels.index');

// 3. Store Car Model (Submission - POST)
    Route::post('/models', function () {
        return redirect()->route('admin.VehicleModels.index')->with('success', 'Car Model added successfully!');
    })->name('admin.VehicleModels.store');
});
