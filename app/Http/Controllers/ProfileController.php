<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Job_Seeker;
use App\Models\Employer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ProfileController extends Controller {

    /**
     * Show the authenticated user's profile.
     */
    public function show() {
        $user = Auth::user();

        // Check Policy: Can this user view their own profile?
        $this->authorize('view', $user);

        if ($user->usertype == 'Job Seeker') {
            return $this->showJobSeeker($user);
        }

        if ($user->usertype == 'Employer') {
            return $this->showEmployer($user);
        }
    }

    /**
     * Show another user's profile (Public view).
     */
    public function showOther($id) {
        $user = User::findOrFail($id);

        // Check Policy: Can I view this person?
        // (Allowed if they are Active, or if it's me, or if I am Admin)
        $this->authorize('view', $user);

        if ($user->usertype == 'Job Seeker') {
            return $this->showJobSeeker($user);
        }

        if ($user->usertype == 'Employer') {
            return $this->showEmployer($user);
        }
    }

    // Helper methods (Private) do not need policies, 
    // because they are called by the public methods which are already secured.
    private function showJobSeeker(User $user) {
        $profileP = $user->profilepicturepath;
        $jobSeeker = $user->jobSeeker;

        if (! $jobSeeker) {
            $links = [];
            $experiences = [];
            $education = [];
            $certifications = [];
            $languages = [];
            $resume = null;
            $birth = null;
        } else {
            $links = $jobSeeker->personallinks ?? [];
            $experiences = $jobSeeker->experience ?? [];
            $education = $jobSeeker->education ?? [];
            $certifications = $jobSeeker->certifications ?? [];
            $languages = $jobSeeker->languages ?? [];
            $resume = $jobSeeker->resume ?? null;
            $birth = $jobSeeker->birthdate ?? null;
        }

        $age = null;
        if ($jobSeeker && $birth) {
            $age = Carbon::parse($birth)->age;
        }

        return view('profile.job_seeker', [
            'user' => $user,
            'profileP' => $profileP,
            'jobSeeker' => $jobSeeker,
            'age' => $age,
            'links' => $links,
            'experiences' => $experiences,
            'educations' => $education,
            'certifications' => $certifications,
            'languages' => $languages,
            'resume' => $resume,
        ]);
    }

    private function showEmployer(User $user) {
        $profileP = $user->profilepicturepath;
        $employer = $user->employer;
        $job_offers = $employer ? $employer->jobOffers : collect();
        $isOwner = Auth::check() && Auth::id() === $user->id;

        return view('profile.employer', [
            'user' => $user,
            'employer' => $employer,
            'profileP' => $profileP,
            'job_offers' => $job_offers,
            'isOwner' => $isOwner,
        ]);
    }

    public function edit() {
        $user = Auth::user();

        // Check Policy: Can I edit this profile?
        $this->authorize('update', $user);

        $languagesPath = public_path('json/languages.json'); 
        $allLanguages = [];

        if (file_exists($languagesPath)) {
            $jsonContent = file_get_contents($languagesPath);
            $allLanguages = json_decode($jsonContent, true) ?? [];
        }

        if ($user->usertype === 'Job Seeker') {
            $jobSeeker = $user->jobSeeker ?? new Job_Seeker();

            if (is_string($jobSeeker->languages)) {
                $cleaned = trim($jobSeeker->languages, '{}');
                $jobSeeker->languages = $cleaned ? str_getcsv($cleaned) : [];
            } else if (is_null($jobSeeker->languages)) {
                $jobSeeker->languages = [];
            }
            
            return view('profile.edit', compact('user', 'jobSeeker', 'allLanguages'));
        }

        if ($user->usertype === 'Employer') {
            $employer = $user->employer ?? new Employer();
            return view('profile.edit', compact('user', 'employer'));
        }

        return redirect()->route('profile.show')->with('error', 'Could not find profile to edit.');
    }

    public function update(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if (! $user) {
            abort(403, 'Unauthenticated.');
        }

        // Check Policy: Stop the action if the user isn't allowed to update.
        $this->authorize('update', $user);

        // 1. Validate
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:150|unique:users,username,' . $user->id,
            'email' => 'required|string|email|regex:/^.+@.+\..+$/|max:255|unique:users,email,' . $user->id,
            'phonenumber' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:120',
            'profile_picture' => 'nullable|image|max:5120',
            'birthdate' => 'nullable',
            'aboutme' => 'nullable',
            'aboutus' => 'nullable|string',
            'company_name' => 'nullable',
            'revenue' => 'nullable',
        ], [
            'email.regex' => 'Your email must include "@" and . (e.g. youremail@example.pt)',
        ]);

        // 2. Update Main User Table
        $user->name = $request->input('name');
        $user->username = $request->input('username');
        $user->email = $request->input('email');
        $user->phonenumber = $request->input('phonenumber');
        $user->location = $request->input('location');

        // --- PROFILE PICTURE LOGIC ---

        if ($request->boolean('remove_profile_picture')) {
            if ($user->profilepicturepath && Storage::disk('public')->exists($user->profilepicturepath)) {
                Storage::disk('public')->delete($user->profilepicturepath);
            }
            $user->profilepicturepath = null;
        }
        elseif ($request->hasFile('profile_picture') && $request->file('profile_picture')->isValid()) {
            $oldPath = $user->profilepicturepath;
            $path = $request->file('profile_picture')->store('profiles', 'public');
            $user->profilepicturepath = $path;

            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $user->save();

        // 3. Update Child Tables
        if ($user->usertype === 'Job Seeker') {

            $jobSeeker = Job_Seeker::find($user->id);
            if (!$jobSeeker) {
                $jobSeeker = new Job_Seeker();
                $jobSeeker->idjobseeker = $user->id;
            }

            $jobSeeker->birthdate = $request->input('birthdate');
            $jobSeeker->aboutme = $request->input('aboutme');

            if ($request->hasFile('resume') && $request->file('resume')->isValid()) {
                if ($jobSeeker->resume && Storage::disk('public')->exists($jobSeeker->resume)) {
                    Storage::disk('public')->delete($jobSeeker->resume);
                }
                $resumePath = $request->file('resume')->store('resumes', 'public');
                $jobSeeker->resume = $resumePath;
            }

            $langs = $request->input('languages', []); 

            if (!empty($langs) && is_array($langs)) {
                $cleanLangs = array_unique(array_filter(array_map('trim', $langs)));
                $jobSeeker->languages = '{' . implode(',', $cleanLangs) . '}';
            } else {
                $jobSeeker->languages = '{}'; 
            }

            $jobSeeker->save();
        } elseif ($user->usertype === 'Employer') {

            $employer = Employer::find($user->id);
            if (!$employer) {
                $employer = new Employer();
                $employer->idemployer = $user->id;
            }

            $employer->tag = $request->input('company_name');
            $employer->revenue = $request->input('revenue');
            $employer->aboutus = $request->input('aboutus');

            if (!$employer->ceo) $employer->ceo = '';
            if (!$employer->headquarters) $employer->headquarters = '';

            $employer->save();
        }

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully!');
    }
}