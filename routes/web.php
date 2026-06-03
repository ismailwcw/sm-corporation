<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('frontend.pages.home.index');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';





// frontend routes

// cars routes
Route::get('/car-details', function () {
    return view('frontend.pages.products.cars.details');
})->name('car_details');



Route::get('/cars', function () {
    return view('frontend.pages.products.cars.index');
})->name('cars');





//  spare parts routes
Route::get('/spare-parts', function () {
    return view('frontend.pages.products.car_spare_parts.index');
})->name('spare_parts');



Route::get('/spare-parts/details', function () {
    return view('frontend.pages.products.car_spare_parts.details');
})->name('spare_parts_details');
