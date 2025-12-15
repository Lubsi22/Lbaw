<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller {

    /**
     * Show the login form.
     *
     * If the user is already authenticated, redirect them
     * to the cards dashboard instead of showing the form.
     */
    public function showLoginForm() {
        if (Auth::check()) {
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

        // Attempt to authenticate and log in the user.
        if (Auth::validate($credentials)) {

            $user = User::where('username', $credentials['username'])->first();

            if ($user->userstatus === 'Blocked') {
                return back()->withErrors([
                    'username' => 'This account has been blocked. You can appeal this decision.',
                ])->onlyInput('username');
            }

            // Regenerate the session ID to prevent session fixation attacks.
            if ($user->userstatus === 'Deleted') {
                return back()->withErrors([
                    'password' => 'This account has been deleted.',
                ]);
            }

            if (Auth::attempt($credentials, $request->filled('remember'))) {
                $request->session()->regenerate();
                return redirect()->intended(route('pages.cards'));
            }
        }

        // Authentication failed: return back with an error message.
        return back()->withErrors([
            'password' => 'Credential Wrong.',
        ])->onlyInput('password');
    }
}
