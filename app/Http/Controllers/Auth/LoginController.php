<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;

class LoginController extends Controller {

    /**
     * Show the login form.
     *
     * If the user is already authenticated, redirect them
     * to the cards dashboard instead of showing the form.
     */
    public function showLoginForm() {
        if (session('admin_logged_in')) {
            return redirect('/admin/dashboard');
        } else if (Auth::check()) {
            return redirect()->route('profile.show');
        } else {
            return view('auth.login');
        }
    }

    /**
     * Process an authentication attempt.
     *
     * Validates the incoming request, checks the provided
     * credentials, and logs the user in if successful.
     * The session is regenerated to protect against session fixation.
     */
    public function authenticate(Request $request): RedirectResponse {
        // Validate the request data.
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max: 255'],
            'password' => ['required'],
        ]);

        $adminModel = new Admin();
        $adminUser = $adminModel->checkLogin($request->username, $request->password);

        if ($adminUser) {
            session([
                'admin_logged_in' => true,
                'admin_id'        => $adminUser->idAdmin,
                'admin_name'      => $adminUser->username
            ]);

            return redirect('/admin/dashboard')->with('success', 'Welcome back, Admin!');
        }

        if (Auth::validate($credentials)) {
            $user = User::where('username', $credentials['username'])->first();

            if ($user->userstatus === 'Deleted') {
                return back()->withErrors([
                    'username' => 'This account has been deleted.',
                ]);
            }

            if ($user->userstatus === 'Blocked') {
                return back()->withErrors([
                    'username' => 'This account has been banned.',
                ]);
            }

            if (Auth::attempt($credentials, $request->filled('remember'))) {
                $request->session()->regenerate();

                if ($user->usertype === 'Employer') {
                    return redirect()->route('employer.dashboard');
                }

                return redirect()->intended(route('pages.cards'));
            }
        }

        // Authentication failed: return back with an error message.
        return back()->withErrors([
            'username' => 'Wrong credentials provided.',
        ])->onlyInput('username');
    }
}
