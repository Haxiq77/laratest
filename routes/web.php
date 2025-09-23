<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\Register;
use App\Http\Controllers\auth\Login;
use App\Http\Controllers\auth\Logout;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopCommentController;
use App\Http\Controllers\RatingController;

// ----------------- AUTH ROUTES -----------------

// Registration
Route::view('/register', 'auth.register')
    ->middleware('guest')
    ->name('register');

Route::post('/register', Register::class)
    ->middleware('guest');

// Sign in
Route::view('/signin', 'signin')
    ->middleware('guest')
    ->name('signin');

Route::post('/signin', Login::class)
    ->middleware('guest');

// Logout
Route::post('/logout', Logout::class)
    ->middleware('auth')
    ->name('logout');

// ----------------- APP ROUTES -----------------

// Home (load shops + ratings)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Posting a comment
Route::post('/shops/{shop}/comments', ShopCommentController::class)
    ->middleware('auth')
    ->name('shops.comments.store');

// Posting a rating
Route::post('/shops/{shop}/rate', [RatingController::class, 'store'])
    ->middleware('auth')
    ->name('shops.rate');

