<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\CardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\JobOfferController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;

// Auth Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\DeleteController;

// --- Routes ---

// Home
Route::redirect('/', '/pages/cards')->name('home');

// Static pages
Route::view('/about', 'pages.about')->name('about');

Route::controller(JobOfferController::class)->group(function () {
    Route::get('/pages/cards', 'index')->name('pages.cards'); 
    Route::get('/pages/cards/search', 'search')->name('pages.cards.search'); 
    Route::get('/job-offers/{id}', 'show')->name('job-offers.show');
    Route::get('/job-offers/{id}/apply', 'showApply')->name('job-offers.apply.form');
});

// Authenticated Profile Routes
Route::middleware('auth')->controller(ProfileController::class)->group(function () {
    Route::get('/profile', 'show')->name('profile.show');
});

Route::middleware('auth')->controller(JobOfferController::class)->group(function () {
    Route::get('job-offers/index', 'index')->name('job-offers.index');
    Route::get('/job-offers/create', 'create')->name('job-offers.create');
    Route::post('/job-offers', 'store')->name('job-offers.store');
    Route::delete('/job-offers/{id}', 'destroy')->name('job-offers.destroy')->whereNumber('id');
});

Route::controller(JobOfferController::class)->group(function () {
    Route::get('/job-offers/{id}', 'show')->name('job-offers.show')->whereNumber('id'); 
});

Route::middleware('auth')->controller(ApplicationController::class)->group(function () {
    Route::post('/job-offers/{id}/apply', 'apply')->name('job-offers.apply');
    Route::delete('/applications/{id}', 'destroy')->name('applications.destroy');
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
    Route::delete('/deleteAccount', 'delete')->name('deleteAccount');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRoleSelectionForm')->name('register');
    Route::get('/register/form', 'showRegistrationForm')->name('register.form');
    Route::post('/register', 'register');
});