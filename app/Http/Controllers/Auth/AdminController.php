<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;

class AdminController extends Controller {
    // 1. Show the Login Form
    public function showLoginForm() {
        return view('admin.login'); 
    }

    // 2. Handle the POST request
    public function login(Request $request) {
        // Validate input
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

     
        $pdo = DB::connection()->getPdo();
        $adminModel = new Admin($pdo);

        $adminUser = $adminModel->checkLogin($request->username, $request->password);

        if ($adminUser) {
            session([
                'admin_logged_in' => true,
                'admin_id' => $adminUser['idadmin'],
                'admin_name' => $adminUser['username']
            ]);

            return redirect('/admin/dashboard')->with('success', 'Welcome back, Admin!');
        }

        return back()->withErrors(['login' => 'Invalid Admin credentials.']);
    }

    // 3. Logout
    public function logout() {
        session()->forget(['admin_logged_in', 'admin_id', 'admin_name']);
        return redirect('/admin/login');
    }
}
