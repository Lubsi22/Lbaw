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

    public function show() {

        $user = Auth::user();

        if ($user->usertype == 'Job Seeker') {
            return $this->showJobSeeker($user);
        }

        if ($user->usertype == 'Employer') {
            return $this->showEmployer($user);
        }
    }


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

        return view('profile.employer', [
            'user' => $user,
            'employer' => $employer,
            'profileP' => $profileP,
            'job_offers' => $job_offers,
        ]);
    }

    public function edit() {
        $user = Auth::user();

        if ($user->usertype === 'Job Seeker') {
            $jobSeeker = $user->jobSeeker ?? new Job_Seeker();
            return view('profile.edit', compact('user', 'jobSeeker'));
        }

        if ($user->usertype === 'Employer') {
            $employer = $user->employer ?? new Employer();
            return view('profile.edit', compact('user', 'employer'));
        }

        // Fallback for other user types or if something goes wrong
        return redirect()->route('profile.show')->with('error', 'Could not find profile to edit.');
    }

    public function update(Request $request) {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if (! $user) {
            abort(403, 'Unauthenticated.');
        }

        // 1. Validate
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:150|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phonenumber' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:120',
            'profile_picture' => 'nullable|image|max:5000',
            'birthdate' => 'nullable',
            'aboutme' => 'nullable',
            'aboutus' => 'nullable|string',
            'company_name' => 'nullable',
            'revenue' => 'nullable',
        ]);

        // 2. Update Main User Table
        $user->name = $request->input('name');
        $user->username = $request->input('username');
        $user->email = $request->input('email');
        $user->phonenumber = $request->input('phonenumber');
        $user->location = $request->input('location');

        // Handle Profile Picture
        if ($request->hasFile('profile_picture')) {
            // Get the old picture path
            $oldPath = $user->profilepicturepath;

            // Store the new file and get its path
            $path = $request->file('profile_picture')->store('profiles', 'public');
            $user->profilepicturepath = $path;

            // If an old path exists and it's not the default, delete it
            if ($oldPath) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $user->save();

        // 3. Update Child Tables (Explicit Logic)
        if ($user->usertype === 'Job Seeker') {

            $jobSeeker = Job_Seeker::find($user->id);
            if (!$jobSeeker) {
                $jobSeeker = new Job_Seeker();
                $jobSeeker->idjobseeker = $user->id;
            }

            // Assign values manually
            $jobSeeker->birthdate = $request->input('birthdate');
            $jobSeeker->aboutme = $request->input('aboutme');

            // Handle Resume
            if ($request->hasFile('resume')) {
                $resumePath = $request->file('resume')->store('resumes', 'public');
                $jobSeeker->resume = $resumePath;
            }

            $jobSeeker->save(); // Explicit save on child model

        } elseif ($user->usertype === 'Employer') {

            // Try to find existing profile
            $employer = Employer::find($user->id);

            // If not found, create a NEW empty one
            if (!$employer) {
                $employer = new Employer();
                $employer->idemployer = $user->id;
            }

            // Assign values
            $employer->tag = $request->input('company_name');
            $employer->revenue = $request->input('revenue');
            $employer->aboutus = $request->input('aboutus');

            if (!$employer->ceo) $employer->ceo = '';
            if (!$employer->headquarters) $employer->headquarters = '';

            $employer->save(); // Explicit save on child model
        }

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully!');
    }
}
