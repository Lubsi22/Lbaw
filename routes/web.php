<?php

use App\Http\Controllers\Auth\DeleteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\JobOfferController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use Symfony\Component\HttpKernel\Profiler\Profile;

// Home
Route::redirect('/', '/pages/cards')->name('pages.cards');

// Static pages
Route::view('/about', 'pages.about')->name('about');

// Cards (
Route::controller(CardController::class)->group(function () {
    Route::get('/cards', 'index')->name('cards.index');
    Route::get('/cards/{card}', 'show')->name('cards.show');
});

Route::middleware('auth')->controller(ProfileController::class)->group(function () {
    Route::get('/profile', 'show')->name('profile.show');
    
});

Route::middleware('auth')->controller(JobOfferController::class)->group(function () {
    Route::get('/job-offers/create', 'create')->name('job-offers.create');
    Route::post('/job-offers', 'store')->name('job-offers.store');
    Route::delete('/job-offers/{id}', 'destroy')->name('job-offers.destroy');
    Route::get('/job-offers/{id}/apply', 'showApplyForm')->name('job-offers.applyForm');
    Route::post('/job-offers/{id}/apply', 'apply')->name('job-offers.apply');
});

Route::controller(JobOfferController::class)->group(function () {
    Route::get('/job-offers/{id}', 'show')->name('job-offers.show');
});

// API (authentication required)
Route::middleware('auth')->controller(CardController::class)->group(function () {
    Route::post('/api/cards', 'store');              // create card
    Route::delete('/api/cards/{card}', 'destroy');   // delete card
});

Route::middleware('auth')->controller(ItemController::class)->group(function () {
    Route::post('/api/cards/{card}/items', 'store'); // add item to card
    Route::patch('/api/items/{item}', 'update');     // update item
    Route::delete('/api/items/{item}', 'destroy');   // delete item
});


// Authentication
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
});

Route::controller(LogoutController::class)->group(function () {
    Route::get('/logout', 'logout')->name('logout');
});

Route::controller(DeleteController::class)->group(function () {
    Route::post('/deleteAccount', 'delete') -> name('deleteAccount');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRoleSelectionForm')->name('register');
    Route::get('/register/form', 'showRegistrationForm')->name('register.form');
    Route::post('/register', 'register');
});

Route::controller(JobOfferController::class)->group(function () {
    Route::get('/pages/cards', 'index')->name('pages.cards');
    Route::get('/pages/cards', 'search')->name('pages.cards.search');
});

