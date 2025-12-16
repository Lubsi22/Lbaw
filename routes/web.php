<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\NotificationsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

use App\Http\Middleware\AdminAuth;

// Controllers
use App\Http\Controllers\CardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;

// Controllers
use App\Http\Controllers\JobOfferController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\JobSeekerApplicationController;
use App\Http\Controllers\AppealUnblockController;
use App\Http\Controllers\AdminAppealController;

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
    Route::get('/profile/{id}', [ProfileController::class, 'showOther'])->name('profile.show.other')->whereNumber('id');
});

Route::middleware('auth')->controller(JobOfferController::class)->group(function () {
    Route::get('job-offers/index', 'index')->name('job-offers.index');
    Route::get('/job-offers/create', 'create')->name('job-offers.create');
    Route::post('/job-offers', 'store')->name('job-offers.store');
    Route::get('/job-offers/{id}/edit', 'edit')->name('job-offers.edit')->whereNumber('id');
    Route::patch('/job-offers/{id}', 'update')->name('job-offers.update')->whereNumber('id');
    Route::patch('/job-offers/{id}/close', 'close')->name('job-offers.close')->whereNumber('id');
    Route::delete('/job-offers/{id}', 'destroy')->name('job-offers.destroy')->whereNumber('id');
    Route::get('/job-offers/favorites', 'favorites')->name('job-offers.favorites');
});

Route::controller(JobOfferController::class)->group(function () {
    Route::get('/pages/cards', 'index')->name('pages.cards');
    Route::get('/pages/cards/search', 'search')->name('pages.cards.search');
    Route::get('/job-offers/{id}', 'show')->name('job-offers.show');
    Route::get('/job-offers/{id}/apply', 'showApply')->name('job-offers.apply.form');
});

Route::middleware('auth')->controller(FavoriteController::class)->group(function() {
    Route::post('/job-offers/{id}/favorite', 'toggle')->name('favorites.toggle');
});

Route::middleware('auth')->controller(ApplicationController::class)->group(function () {
    Route::get('/applications', 'show')->name('applications.show');
    Route::post('/job-offers/{id}/apply', 'apply')->name('job-offers.apply');
    Route::delete('/applications/{id}', 'destroy')->name('applications.destroy');
    Route::patch('/applications/{id}/reject', 'reject')->name('applications.reject');
    Route::get('/applications/{id}/accept', 'acceptPage')->name('applications.accept.form');
    Route::post('/applications/{id}/accept', 'acceptApplication')->name('applications.accept');
});

// Job Seeker Applications
Route::middleware('auth')->controller(JobSeekerApplicationController::class)->group(function () {
    Route::get('/jobseeker/applications', 'applications')->name('jobseeker.applications');
    Route::patch('/jobseeker/applications/{id}/hide', 'hide')->name('jobseeker.applications.hide');
    Route::patch('/jobseeker/applications/{id}/unhide', 'unhide')->name('jobseeker.applications.unhide');
    Route::get('/jobseeker/applications/{id}/interview', 'showInterviewDetails')->name('jobseeker.applications.interview');
});


Route::controller(AppealUnblockController::class)->group(function () {
    Route::get('/appeal-unblock', 'create')->name('appeal.create');
    Route::post('/appeal-unblock', 'store')->name('appeal.store');
});

// Authentication
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
});

Route::controller(ForgotPasswordController::class)->group(function (){
    Route::get('/password/reset', 'showRequestForm')->name('password.request');
    Route::post('/password/email', 'sendResetLink') -> name('password.email');
});

Route::controller(ResetPasswordController::class)->group(function (){
    Route::get('/password/reset/{token}', 'showResetForm')->name('password.reset');
    Route::post('/password/reset', 'reset') -> name('password.update');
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

// Cards / Items (User Dashboard Logic)
Route::middleware('auth')->controller(CardController::class)->group(function () {
    Route::get('/cards', 'index')->name('cards.index');
    Route::get('/cards/{card}', 'show')->name('cards.show');
    Route::post('/api/cards', 'store');
    Route::delete('/api/cards/{card}', 'destroy');
});

Route::middleware('auth')->controller(ItemController::class)->group(function () {
    Route::post('/api/cards/{card}/items', 'store');
    Route::patch('/api/items/{item}', 'update');
    Route::delete('/api/items/{item}', 'destroy');
});

// 1. Protected Admin Panel
Route::middleware(AdminAuth::class)->prefix('admin')->group(function () {

    // --- Dashboard ---
    Route::get('/dashboard', function () {
        $pdo = DB::connection()->getPdo();
        $adminModel = new \App\Models\Admin($pdo);
        $stats = $adminModel->getDashboardStats();
        return view('admin.dashboard', ['stats' => $stats]);
    })->name('admin.dashboard');


    // --- Users ---
    Route::get('/users', function () {
        $users = DB::select("SELECT * FROM lbaw2524.users WHERE userStatus <> 'Deleted' ORDER BY id DESC");
        return view('admin.users.index', ['users' => $users]);
    });

    Route::get('/users/{id}', function ($id) {
        $user = DB::selectOne("SELECT * FROM lbaw2524.users WHERE id = ?", [$id]);
        if (!$user) abort(404);
        return view('admin.users.show', ['user' => $user]);
    });

    Route::patch('/users/{id}/block', function ($id) {
        DB::update("UPDATE lbaw2524.users SET userStatus = 'Blocked' WHERE id = ?", [$id]);
        return back()->with('success', 'User blocked successfully.');
    });

    Route::patch('/users/{id}/activate', function ($id) {
        DB::update("UPDATE lbaw2524.users SET userStatus = 'Active' WHERE id = ?", [$id]);
        return back()->with('success', 'User activated successfully.');
    });

    Route::delete('/users/{id}', function ($id) {
        DB::delete("DELETE FROM lbaw2524.users WHERE id = ?", [$id]);
        return redirect('/admin/users')->with('success', 'User has been deleted (anonymized)');
    });


    // --- Job Offers ---
    Route::get('/jobs', function () {
        $jobs = DB::select(
            "SELECT j.*, j.idEmployer as idEmployer, j.idOffer as idOffer, u.name as company_name, u.username
            FROM lbaw2524.job_offer j
            JOIN lbaw2524.users u ON j.idEmployer = u.id
            WHERE j.isActive = TRUE
            AND j.endDate > NOW()
            ORDER BY j.idOffer DESC"
        );
        return view('admin.jobs.index', ['jobs' => $jobs]);
    })->name('admin.jobs');

    // Show a single job offer
    Route::get('/jobs/{id}', function ($id) {
        $job = DB::selectOne(
            "SELECT j.*, j.idEmployer as idEmployer, j.idOffer as idOffer, u.name as company_name, u.username, u.email as employer_email, u.id as userid
            FROM lbaw2524.job_offer j
            JOIN lbaw2524.users u ON j.idEmployer = u.id
            WHERE j.idOffer = ?",
            [$id]
        );

        if (!$job) abort(404);
        return view('admin.jobs.show', ['job' => $job]);
    });

    Route::delete('/jobs/{id}', function ($id) {
        DB::delete("DELETE FROM lbaw2524.job_offer WHERE idOffer = ?", [$id]);
        return redirect()->route('admin.jobs')->with('success', 'Job offer has been deleted');
    });


    // --- Reports ---
    Route::get('/reports', function () {
        $reports = DB::select("
        SELECT 
            r.idReport,
            r.comment,
            r.timestamp,
            r.idAdmin,
            u.id as user_id,
            u.name as user_name,
            u.userType,
            u.userStatus,
            j.title as job_title,
            j.idOffer
        FROM lbaw2524.report r
        -- Join Job Offer first to access the employer ID if needed
        LEFT JOIN lbaw2524.job_offer j ON r.idOffer = j.idOffer
        -- Join Users on: EITHER the reported User ID OR the Job's Employer ID
        LEFT JOIN lbaw2524.users u ON u.id = COALESCE(r.id, j.idEmployer)
        ORDER BY r.timestamp DESC
    ");
        return view('admin.reports.index', ['reports' => $reports]);
    });

    Route::get('/reports/{id}', function ($id) {
        $report = DB::selectOne("
        SELECT 
            r.*,
            u.id as user_id,
            u.name as user_name,
            u.email as user_email,
            u.userType,
            j.title as job_title,
            j.idOffer
        FROM lbaw2524.report r
        LEFT JOIN lbaw2524.job_offer j ON r.idOffer = j.idOffer
        -- COALESCE picks the first non-null value (r.id or j.idEmployer)
        LEFT JOIN lbaw2524.users u ON u.id = COALESCE(r.id, j.idEmployer)
        WHERE r.idReport = ?
    ", [$id]);

        if (!$report) abort(404);
        return view('admin.reports.show', ['report' => $report]);
    })->where('id', '[0-9]+');

    Route::delete('/reports/{id}', function ($id) {
        DB::delete("DELETE FROM lbaw2524.report WHERE idReport = ?", [$id]);
        return redirect('/admin/reports')->with('success', 'Report dismissed.');
    })->where('id', '[0-9]+');

    // Submit Report Action
    Route::post('/reports', function (Request $request) {
        // Accept either a user id or an offer id
        $request->validate([
            'title'   => 'required|string|max:255',
            'comment' => 'required|string',
            'id'      => 'nullable|integer',
            'idOffer' => 'nullable|integer'
        ]);

        // Require at least one target (user or offer)
        if (empty($request->id) && empty($request->idOffer)) {
            return response()->json(['error' => 'Either id (user) or idOffer (job) must be provided.'], 422);
        }

        $id = $request->input('id') ?: null;
        $idOffer = $request->input('idOffer') ?: null;

        try {
            // `idadmin` will be filled later when another admin handles the report
            DB::insert("INSERT INTO lbaw2524.report (title, comment, id, idOffer, idAdmin, timestamp) VALUES (?, ?, ?, ?, ?, NOW())", [
                $request->title,
                $request->comment,
                $id,
                $idOffer,
                null
            ]);

            return response()->json(['success' => true], 201);
        } catch (\Exception $e) {
            Log::error('Report insert failed', ['error' => $e->getMessage(), 'payload' => $request->all()]);
            return response()->json(['error' => 'Failed to create report.'], 500);
        }
    });

    Route::get('/fix-report-sequence', function () {
        try {
            $max = DB::selectOne('SELECT COALESCE(MAX(idReport), 0) as max_id FROM lbaw2524.report')->max_id;
            $next = $max + 1;
            DB::statement("ALTER SEQUENCE lbaw2524.report_idreport_seq RESTART WITH $next");
            return "Report sequence reset to $next.";
        } catch (\Exception $e) {
            Log::error('Failed to reset report sequence', ['error' => $e->getMessage()]);
            return response('Failed: ' . $e->getMessage(), 500);
        }
    });

    Route::get('/appeals', [AdminAppealController::class, 'index'])->name('admin.appeals.index');
    Route::get('/appeals/{id}', [AdminAppealController::class, 'show'])->name('admin.appeals.show');
    Route::post('/appeals/{id}/accept', [AdminAppealController::class, 'accept'])->name('admin.appeals.accept');
    Route::post('/appeals/{id}/reject', [AdminAppealController::class, 'reject'])->name('admin.appeals.reject');

});


route::controller(NotificationsController::class)->group(function(){
    Route::get('/notifications', 'show')->name('notifications.show');
    Route::get('/notifications/{id}', 'detail')->name('notifications.detail');
    Route::patch('/notifications/{id}/mark-read', 'markRead')->name('notifications.markRead');
    Route::delete('/notifications/{id}', 'destroy')->name('notifications.destroy');
});