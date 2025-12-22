<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\NotificationsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Middleware\AdminAuth;
use App\Models\Report;

// Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\AdminJobController;
use App\Http\Controllers\JobOfferController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\JobSeekerApplicationController;
use App\Http\Controllers\InterviewChangeRequestController;
use App\Http\Controllers\AppealUnblockController;
use App\Http\Controllers\AdminAppealController;
use App\Http\Controllers\EmployerDashboardController;


// Auth Controllers
use App\Http\Controllers\Auth\DeleteController;

// --- Routes ---

// Home
Route::redirect('/', '/pages/cards')->name('jobs');

// Static pages
Route::controller(InfoController::class)->group(function () {
    Route::get('/info', 'showInfo')->name('info');
});

// Authenticated Profile Routes
Route::middleware('auth')->controller(ProfileController::class)->group(function () {
    Route::get('/profile', 'show')->name('profile.show');
    Route::get('/profile/edit', 'edit')->name('profile.edit');
    Route::patch('/profile', 'update')->name('profile.update');
    Route::get('/profile/{id}', 'showOther')->name('profile.show.other')->whereNumber('id');
});

// Job Offers (User Side)
Route::middleware('auth')->controller(JobOfferController::class)->group(function () {
    Route::get('job-offers/index', 'index')->name('job-offers.index');
    Route::get('/job-offers/create', 'create')->name('job-offers.create');
    Route::post('/job-offers', 'store')->name('job-offers.store');
    Route::get('/job-offers/{id}/edit', 'edit')->name('job-offers.edit')->whereNumber('id');
    Route::patch('/job-offers/{id}', 'update')->name('job-offers.update')->whereNumber('id');
    Route::patch('/job-offers/{id}/close', 'close')->name('job-offers.close')->whereNumber('id');
    Route::delete('/job-offers/{id}', 'destroy')->name('job-offers.destroy')->whereNumber('id');
    Route::get('/job-offers/favorites', 'favorites')->name('job-offers.favorites');
    Route::get('/job-offers/{id}/apply', 'showApply')->name('job-offers.apply.form');
});

Route::controller(JobOfferController::class)->group(function () {
    Route::get('/pages/cards', 'index')->name('pages.cards');
    Route::get('/pages/cards/search', 'search')->name('pages.cards.search');
    Route::get('/job-offers/{id}', 'show')->name('job-offers.show');
});

Route::middleware('auth')->controller(FavoriteController::class)->group(function () {
    Route::post('/job-offers/{id}/favorite', 'toggle')->name('favorites.toggle');
});

// Applications
Route::middleware('auth')->controller(ApplicationController::class)->group(function () {
    Route::get('/applications', 'show')->name('applications.show');
    Route::post('/job-offers/{id}/apply', 'apply')->name('job-offers.apply');
    Route::delete('/applications/{id}', 'destroy')->name('applications.destroy')->whereNumber('id');
    Route::patch('/applications/{id}/reject', 'reject')->name('applications.reject');
    Route::get('/applications/{id}/accept', 'acceptPage')->name('applications.accept.form');
    Route::post('/applications/{id}/accept', 'acceptApplication')->name('applications.accept');
    Route::get('applications/{id}/interview', 'interview')->name('applications.interview');
    Route::post('/change-requests/{id}/accept', 'acceptChangeRequest')->name('change.request.accept');
    Route::post('/change-requests/{id}/reject', 'rejectChangeRequest')->name('change.request.reject');
});

// Job Seeker Specific
Route::middleware('auth')->controller(JobSeekerApplicationController::class)->group(function () {
    Route::get('/jobseeker/applications', 'applications')->name('jobseeker.applications');
    Route::patch('/jobseeker/applications/{id}/hide', 'hide')->name('jobseeker.applications.hide');
    Route::patch('/jobseeker/applications/{id}/unhide', 'unhide')->name('jobseeker.applications.unhide');
    Route::get('/jobseeker/applications/{id}/interview', 'showInterviewDetails')->name('jobseeker.applications.interview');
    Route::patch('/jobseeker/applications/{id}', 'update')->name('jobseeker.applications.update');
});

// Interview Change Requests
Route::middleware('auth')->controller(InterviewChangeRequestController::class)->group(function () {
    Route::get('/jobseeker/applications/{id}/request-change', 'create')->name('interview.change.create');
    Route::post('/jobseeker/applications/{id}/request-change', 'store')->name('interview.change.store');
});

// Appeals (Unauthenticated)
Route::controller(AppealUnblockController::class)->group(function () {
    Route::get('/appeal-unblock', 'create')->name('appeal.create');
    Route::post('/appeal-unblock', 'store')->name('appeal.store');
});

// Authentication Routes
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
});

Route::controller(ForgotPasswordController::class)->group(function () {
    Route::get('/password/reset', 'showRequestForm')->name('password.request');
    Route::post('/password/email', 'sendResetLink')->name('password.email');
});

Route::controller(ResetPasswordController::class)->group(function () {
    Route::get('/password/reset/{token}', 'showResetForm')->name('password.reset');
    Route::post('/password/reset', 'reset')->name('password.update');
});

Route::get('/logout', [LogoutController::class, 'logout'])->name('logout');
Route::delete('/deleteAccount', [DeleteController::class, 'delete'])->name('deleteAccount');

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRoleSelectionForm')->name('register');
    Route::get('/register/form', 'showRegistrationForm')->name('register.form');
    Route::post('/register', 'register');
});

Route::middleware(AdminAuth::class)->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::prefix('admins')->group(function () {
        Route::get('/', [AdminController::class, 'indexAdmin'])->name('admins.index');
        Route::post('/', [AdminController::class, 'store'])->name('admins.store');
    });

    // Users Management
    Route::prefix('users')->group(function () {
        Route::get('/', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/{id}', [AdminController::class, 'showUser'])->name('users.show');
        Route::put('/{id}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::patch('/{id}/block', [AdminController::class, 'block'])->name('users.block');
        Route::patch('/{id}/activate', [AdminController::class, 'activate'])->name('users.activate');
        Route::delete('/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    });


    // --- Job Offers ---
    Route::prefix('jobs')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('jobs.index');
        Route::get('/', [AdminJobController::class, 'index'])->name('jobs.index');
        Route::get('/{id}', [AdminController::class, 'show'])->name('jobs.show')->whereNumber('id');
        Route::patch('/{id}/status', [AdminController::class, 'updateStatus'])->name('jobs.updateStatus');
        Route::delete('/{id}', [AdminController::class, 'destroy'])->name('jobs.destroy');
    });


    // Reports Management
    Route::prefix('reports')->group(function () {
        Route::get('/', [AdminController::class, 'indexReports'])->name('reports.index');
        Route::get('/', [AdminReportController::class, 'index'])->name('reports.index');
        Route::post('/', [AdminController::class, 'storeReport'])->name('reports.store');
        Route::delete('/{id}', [AdminController::class, 'destroyReport'])->name('reports.destroy');
        Route::patch('/{id}', [AdminController::class, 'claimReport'])->name('reports.claim');
        Route::get('/{id}', [AdminController::class, 'showReport'])->name('reports.show')->whereNumber('id');
        
        Route::get('/fix-sequence', function () {
            try {
                $max = Report::max('idreport') ?: 0;
                $next = $max + 1;

                DB::statement("ALTER SEQUENCE lbaw2524.report_idreport_seq RESTART WITH $next");

                return "Sequence reset to $next.";
            } catch (\Exception $e) {
                return "Error: " . $e->getMessage();
            }
        })->name('reports.fix-sequence');
    });

    // Jobs Management
    Route::prefix('jobs')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('jobs.index');
        Route::get('/', [AdminJobController::class, 'index'])->name('jobs.index');
        Route::get('/{id}', [AdminController::class, 'show'])->name('jobs.show')->whereNumber('id');
        Route::patch('/{id}/status', [AdminController::class, 'updateStatus'])->name('jobs.updateStatus');
        Route::delete('/{id}', [AdminController::class, 'destroy'])->name('jobs.destroy');
    });

    // Appeals Management
    Route::prefix('appeals')->group(function () {
        Route::get('/', [AdminAppealController::class, 'index'])->name('admin.appeals.index');
        Route::get('/{id}', [AdminAppealController::class, 'show'])->name('admin.appeals.show')->whereNumber('id');
        Route::post('/{id}/accept', [AdminAppealController::class, 'accept'])->name('admin.appeals.accept');
        Route::post('/{id}/reject', [AdminAppealController::class, 'reject'])->name('admin.appeals.reject');
        Route::delete('/{id}', [AdminAppealController::class, 'destroy'])->name('admin.appeals.destroy');
    });
});

// Notifications
Route::controller(NotificationsController::class)->group(function () {
    Route::get('/notifications', 'show')->name('notifications.show');
    Route::get('/notifications/{id}', 'detail')->name('notifications.detail');
    Route::patch('/notifications/{id}/mark-read', 'markRead')->name('notifications.markRead');
    Route::delete('/notifications/{id}', 'destroy')->name('notifications.destroy');
});

// Employer Dashboard
Route::middleware(['auth'])->controller(EmployerDashboardController::class)->group(function () {
    Route::get('/employer/dashboard', 'index')->name('employer.dashboard');
    Route::get('/employer/active-jobs', [EmployerDashboardController::class, 'manageJobs'])->name('employer.active-jobs');
});