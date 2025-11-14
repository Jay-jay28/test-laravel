<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\ShoeController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/shoes', [ShoeController::class, 'index'])->name('shoes.index');
Route::get('/shoes/{shoe}', [ShoeController::class, 'show'])->name('shoes.show');

// Authentication routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Admin CRUD routes for shoes (protected)
use App\Http\Controllers\Admin\ShoeController as AdminShoeController;

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('shoes', AdminShoeController::class)->except(['show']);
});
