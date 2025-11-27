<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BikeController;
use App\Http\Controllers\Admin\UserController;
use App\Models\Bike;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Public Routes
Route::get('/', function () {
    $bikes = Bike::latest()->take(6)->get();
    return view('frontend.home', compact('bikes'));
})->name('home');

Route::get('/about', function () {
    return view('frontend.about');
})->name('about');

// Group Contact Routes (Cleaner syntax)
Route::controller(ContactController::class)->group(function () {
    Route::get('/contact', 'show')->name('contact');
    Route::post('/contact', 'store')->name('contact.store');
});

// 2. Authenticated User Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 3. Admin Routes
// Note: name('admin.') applies a prefix to route names (e.g., 'admin.dashboard')
Route::middleware(['auth', 'role:admin,blogger'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('bikes', BikeController::class);
    
    Route::resource('users', UserController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);
});

// Load Auth routes at the end
require __DIR__.'/auth.php';