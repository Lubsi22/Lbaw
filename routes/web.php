<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

// Controllers
use App\Http\Controllers\CardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\AdminController;


// Home
Route::redirect('/', '/login');

// Static pages
Route::view('/about', 'pages.about')->name('about');

// Authentication
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
});

Route::controller(LogoutController::class)->group(function () {
    Route::get('/logout', 'logout')->name('logout');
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




// 1. Admin Login / Logout (Publicly accessible so they can log in)
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
});

// 2. Protected Admin Panel
Route::prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login' => 'Please login to access admin area.']);
        }
        $pdo = DB::connection()->getPdo();
        $adminModel = new \App\Models\Admin($pdo);
        $stats = $adminModel->getDashboardStats();
        return view('admin.dashboard', ['stats' => $stats]);
    })->name('admin.dashboard');

    // Users List
    Route::get('/users', function () {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login' => 'Please login to access admin area.']);
        }
        $users = DB::select("SELECT * FROM lbaw2524.users ORDER BY id DESC");
        return view('admin.users.index', ['users' => $users]);
    });

    // User Profile
    Route::get('/users/{id}', function ($id) {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login' => 'Please login to access admin area.']);
        }
        $user = DB::selectOne("SELECT * FROM lbaw2524.users WHERE id = ?", [$id]);
        if (!$user) abort(404);
        return view('admin.users.show', ['user' => $user]);
    });

    // Admin actions

    Route::patch('/users/{id}/block', function ($id) {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login' => 'Please login to access admin area.']);
        }
        DB::update("UPDATE lbaw2524.users SET userStatus = 'Blocked' WHERE id = ?", [$id]);
        return back()->with('success', 'User blocked successfully.');
    });

    Route::patch('/users/{id}/activate', function ($id) {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login' => 'Please login to access admin area.']);
        }
        DB::update("UPDATE lbaw2524.users SET userStatus = 'Active' WHERE id = ?", [$id]);
        return back()->with('success', 'User activated successfully.');
    });

    Route::delete('/users/{id}', function ($id) {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login' => 'Please login to access admin area.']);
        }
        DB::delete("DELETE FROM lbaw2524.users WHERE id = ?", [$id]);
        return redirect('/admin/users')->with('success', 'User deleted (anonymized).');
    });

    // Active Job Offers
    Route::get('/jobs', function () {
        $jobs = DB::select("
                SELECT j.*, j.idEmployer as idEmployer, j.idOffer as idOffer, u.name as company_name, u.username
            FROM lbaw2524.job_offer j
            JOIN lbaw2524.users u ON j.idEmployer = u.id
            WHERE j.isActive = TRUE 
            AND j.endDate > NOW()
            ORDER BY j.idOffer DESC
        ");
        return view('admin.jobs.index', ['jobs' => $jobs]);
    })->name('admin.jobs');

    // Job Offer Details
    Route::get('/jobs/{id}', function ($id) {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login')->withErrors(['login' => 'Please login to access admin area.']);
        }
        $job = DB::selectOne("SELECT j.*, j.idEmployer as idEmployer, j.idOffer as idOffer, u.name as company_name, u.username, u.email as employer_email, u.id as userid FROM lbaw2524.job_offer j JOIN lbaw2524.users u ON j.idEmployer = u.id WHERE j.idOffer = ?", [$id]);
        if (!$job) abort(404);
        return view('admin.jobs.show', ['job' => $job]);
    });

    Route::delete('/jobs/{id}', function ($id) {
        DB::delete("DELETE FROM lbaw2524.job_offer WHERE idOffer = ?", [$id]);
        return redirect()->route('admin.jobs')->with('success', 'Job offer removed successfully.');
    });


    // Reports List
    Route::get('/reports', function () {
        $reports = DB::select("
            SELECT 
                r.idReport,
                r.title,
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
            JOIN lbaw2524.users u ON r.id = u.id
            LEFT JOIN lbaw2524.job_offer j ON r.idOffer = j.idOffer
            ORDER BY r.timestamp DESC
        ");
        return view('admin.reports.index', ['reports' => $reports]);
    });

    // Report Details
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
            JOIN lbaw2524.users u ON r.id = u.id
            LEFT JOIN lbaw2524.job_offer j ON r.idOffer = j.idOffer
            WHERE r.idReport = ?
        ", [$id]);

        if (!$report) abort(404);

        return view('admin.reports.show', ['report' => $report]);
    });

    // Delete report
    Route::delete('/reports/{id}', function ($id) {
        DB::delete("DELETE FROM lbaw2524.report WHERE idReport = ?", [$id]);
        return redirect('/admin/reports')->with('success', 'Report dismissed.');
    });
});



/*
Route::get('/fix-notification-error', function () {
    try {
        // 1. Get the highest ID currently in the table
        $maxId = DB::scalar("SELECT MAX(idnotification) FROM lbaw2524.notification");

        // 2. Add 50 to it just to be safe
        $safeNextId = $maxId + 50;

        // 3. Force the sequence to jump to that safe number
        DB::statement("ALTER SEQUENCE lbaw2524.notification_idnotification_seq RESTART WITH $safeNextId");

        return "<h1 style='color:green'>SUCCESS!</h1> <p>Sequence reset to <b>$safeNextId</b>. You can now go block the user.</p>";
    } catch (\Exception $e) {
        return "<h1 style='color:red'>ERROR</h1> <p>" . $e->getMessage() . "</p>";
    }
});

*/