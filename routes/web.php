<?php

use App\Http\Controllers\Backend\RoomController;
use App\Http\Controllers\Backend\RoomTypeController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');
Route::get(
    '/categories',
    [
        CategoryController::class,
        'index',
    ]
);

// Page Routes
Route::get('/', [PageController::class, 'index'])->name('pages.home');
Route::get('/services', [PageController::class, 'services'])->name('pages.services');
Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');

// Backend Routes
Route::group([
    'middleware' => 'auth',
], function () {
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/room-types/{roomType}/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::resource('/backend/services', ServiceController::class)
        ->middleware('role:admin,property_owner');
    Route::resource('/backend/room-types', RoomTypeController::class)
        ->except(['show'])
        ->middleware('role:admin,property_owner');
    Route::resource('/backend/rooms', RoomController::class)
        ->except(['show'])
        ->middleware('role:admin,property_owner');
});
