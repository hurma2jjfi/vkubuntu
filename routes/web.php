<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FriendsController;
use App\Http\Controllers\NewsController;


Route::middleware('auth')->group(function () {
    Route::get('/friends', [FriendsController::class, 'index'])->name('friends.index');
    Route::get('/profile', [ProfileController::class, 'showProfile'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware('auth')->group(function () {
    Route::resource('news', NewsController::class)->except(['show']);
});


Route::get('/', function () {
    return view('layouts.app');
})->name('layouts.app');

Route::get('/feed', function () {
    return view('news/feed');
})->name('news/feed');

Route::get('/settings', function () {
    return view('settings.index');
})->name('settings.index');

Route::get('/messages', function () {
    return view('messages.index');
})->name('messages.index');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
