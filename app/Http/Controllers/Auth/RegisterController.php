<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\View\View;

use App\Models\User;
use App\Models\Job_Seeker;
use App\Models\Employer;

class RegisterController extends Controller {
    /**
     * Show the initial user role selection form
     */
    public function showRoleSelectionForm(): View {
        $currentRole = session('user_role', 'seeker');
        return view('auth.role-select', compact('currentRole'));
    }

    /**
     * Show the user registration form for the selected role
     */
    public function showRegistrationForm(Request $request): View {
        // Validate the role passed from the selection step
        $validated = $request->validate([
            'role' => 'required|in:seeker,employer',
        ]);

        $role = $validated['role'];

        session(['user_role' => $role]);

        // Render the registration view, passing the selected role
        return view('auth.register', compact('role'));
    }

    public function register(Request $request) {

        // Registration inputs
        $request->validate([
            'role' => 'required|in:seeker,employer',
            'name' => 'required_if:role,seeker|string|max:250',
            'company_name' => 'required_if:role,employer|string|max:250',
            'username' => 'required|string|max:150|unique:users,username',
            'email' => 'required|email|max:250|unique:users,email',
            'phoneNumber' => 'required|digits:9|unique:users,phonenumber',
            'location' => 'required|string|max:30',
            'password' => 'required|min:8|max:255|confirmed',
        ]);

        // Use company_name as the stored user.name for employers, otherwise use personal name
        $storedName = $request->role === 'employer' ? $request->company_name : $request->name;
        $dbUserType = $request->role === 'seeker' ? 'Job Seeker' : 'Employer';

        $user = User::create([
            'name' => $storedName,
            'username' => $request->username,
            'email' => $request->email,
            'phonenumber' => $request->phoneNumber,
            'location' => $request->location,
            'password' => Hash::make($request->password),
            'usertype' => $dbUserType,
        ]);

        // Create minimal role-specific related record (Job_Seeker or Employer)
        if ($request->role === 'seeker') {
            Job_Seeker::create([
                'idJobSeeker' => $user->id,
            ]);
        } else {
            Employer::create([
                'idEmployer' => $user->id,
                'tag' => $request->company_name ?: null,
            ]);
        }

        // Log the user in directly
        Auth::login($user);

        // Regenerate session for security (protection against session fixation)
        $request->session()->regenerate();

        // Redirect to cards page with a success message
        return redirect()->route('cards.index')
            ->withSuccess('You have successfully registered & logged in!');
    }
}
