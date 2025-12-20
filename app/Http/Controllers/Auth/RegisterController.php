<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Carbon\Carbon;


use Illuminate\View\View;

use App\Models\User;
use App\Models\Job_Seeker;
use App\Models\Employer;
Use App\Models\Admin;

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

        $beforeDate = Carbon::now()->subYears(18)->format('Y-m-d');

        $rules = [
            'role' => ['required', 'in:seeker,employer'], 
            'name' => ['required_if:role,seeker', 'string', 'max:250'],
            'company_name' => ['required_if:role,employer', 'string', 'max:250'],
            'username' => ['required', 'string', 'max:150', 'unique:users,username',
                function ($attribute, $value, $fail) {
                    if (Admin::usernameExists($value)) {
                        $fail('The username has already been taken.');
                    }
                }, 
            ],
            'email' => ['required', 'email', 'regex:/^.+@.+\..+$/', 'max:250', 'unique:users,email'],
            'phoneNumber' => ['required', 'digits:9', 'unique:users,phonenumber'],
            'location' => ['required', 'string', 'max:30'],
            'password' => ['required', 'min:8', 'max:255', 'confirmed'],
        ];

        $rules['birthdate'] = [
            'required_if:role,seeker',
            'date_format:Y-m-d',
            'before_or_equal:' . $beforeDate
        ];

        $messages = [
            'birthdate.date_format' => 'Please use the format YYYY-MM-DD',
            'birthdate.before_or_equal' => 'You must be at least 18 years old',
            'email.regex' => 'Your email must contain both "@" and "." (e.g. youremail@example.pt)',
        ];

        $request->validate($rules, $messages);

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
                'idjobseeker' => $user->id,
                'birthdate' => $request->input('birthdate', Carbon::now()->subYears(18)->toDateString()),
            ]);
        } else {
            Employer::create([
                'idemployer' => $user->id,
                'tag' => $request->company_name ?: null,
                'aboutus' => '',
                'ceo' => '',
                'headquarters' => '',
                'revenue' => 1.0,
                'activejoboffers' => 0,
            ]);
        }

        // Log the user in directly
        Auth::login($user);

        // Regenerate session for security (protection against session fixation)
        $request->session()->regenerate();

        return redirect()->route('profile.show')
            ->withSuccess('You have successfully registered & logged in!');
    }
}
