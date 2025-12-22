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
        $this->authorize('view', $user);

        if ($user->usertype == 'Job Seeker') {
            return $this->showJobSeeker($user);
        }

        if ($user->usertype == 'Employer') {
            return $this->showEmployer($user);
        }
    }

    public function showOther($id) {
        $user = User::findOrFail($id);
        $this->authorize('view', $user);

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
        $links = $jobSeeker->personallinks ?? [];
        $experiences = $jobSeeker->experience ?? [];
        $education = $jobSeeker->education ?? [];
        $certifications = $jobSeeker->certifications ?? [];
        $languages = $jobSeeker->languages ?? [];
        $resume = $jobSeeker->resume ?? null;
        $birth = $jobSeeker->birthdate ?? null;

        $age = null;
        if ($birth) {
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

            // Normalize experience / education / certifications into arrays for the edit view
            $normalize = function ($value) {
                if (is_null($value)) return [];
                if (is_array($value)) return $value;
                if (is_string($value)) {
                    $decoded = json_decode($value, true);
                    if (is_array($decoded)) return $decoded;

                    $trim = trim($value);
                    if (str_starts_with($trim, '{') && str_ends_with($trim, '}')) {
                        $inner = trim($trim, '{}');
                        if ($inner === '') return [];
                        return str_getcsv($inner);
                    }
                }
                return [];
            };

            $jobSeeker->experience = $normalize($jobSeeker->experience);
            $jobSeeker->education = $normalize($jobSeeker->education);
            $jobSeeker->certifications = $normalize($jobSeeker->certifications);

            return view('profile.edit', compact('user', 'jobSeeker', 'allLanguages'));
        }

        if ($user->usertype === 'Employer') {
            $employer = $user->employer ?? new Employer();
            return view('profile.edit', compact('user', 'employer'));
        }

        return redirect()->route('profile.show')->with('error', 'Could not find profile to edit.');
    }

    public function update(Request $request) {
        $user = Auth::user();
        if (! $user) abort(403, 'Unauthenticated.');
        $this->authorize('update', $user);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:150|unique:users,username,' . $user->id,
            'email' => 'required|string|email|regex:/^.+@.+\..+$/|max:255|unique:users,email,' . $user->id,
            'phonenumber' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:120',
            'profile_picture' => 'nullable|image|max:5120',
            'resume' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'birthdate' => 'nullable',
            'aboutme' => 'nullable',
            'aboutus' => 'nullable|string',
            'company_name' => 'nullable',
            'ceo' => 'nullable|string',
            'chro' => 'nullable|string',
            'revenue' => 'nullable',
        ]);

        $user->name = $request->input('name');
        $user->username = $request->input('username');
        $user->email = $request->input('email');
        $user->phonenumber = $request->input('phonenumber');
        $user->location = $request->input('location');

        if ($request->boolean('remove_profile_picture')) {
            if ($user->profilepicturepath && Storage::disk('public')->exists($user->profilepicturepath)) {
                Storage::disk('public')->delete($user->profilepicturepath);
            }
            $user->profilepicturepath = null;
        } elseif ($request->hasFile('profile_picture') && $request->file('profile_picture')->isValid()) {
            if ($user->profilepicturepath && Storage::disk('public')->exists($user->profilepicturepath)) {
                Storage::disk('public')->delete($user->profilepicturepath);
            }

            $path = $request->file('profile_picture')->store('profiles', 'public');
            $user->profilepicturepath = $path;
        }

        $user->save();

        if ($user->usertype === 'Job Seeker') {

            $jobSeeker = Job_Seeker::firstOrNew(['idjobseeker' => $user->id]);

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

            $formatPgArray = function(array $items) {
                $escaped = [];
                foreach ($items as $it) {
                    $it = trim($it);
                    // escape backslashes and double quotes
                    $it = str_replace('\\', '\\\\', $it);
                    $it = str_replace('"', '\\"', $it);
                    // quote if contains special chars
                    if (preg_match('/[{},\"]/', $it)) {
                        $escaped[] = '"' . str_replace('"', '\\"', $it) . '"';
                    } else {
                        $escaped[] = $it;
                    }
                }
                return '{' . implode(',', $escaped) . '}';
            };

            $experiences = $request->input('experience', []);
            if (is_array($experiences)) {
                $clean = array_values(array_filter(array_map('trim', $experiences)));
                $jobSeeker->experience = !empty($clean) ? $formatPgArray($clean) : null;
            }

            $educations = $request->input('education', []);
            if (is_array($educations)) {
                $clean = array_values(array_filter(array_map('trim', $educations)));
                $jobSeeker->education = !empty($clean) ? $formatPgArray($clean) : null;
            }

            $certs = $request->input('certifications', []);
            if (is_array($certs)) {
                $clean = array_values(array_filter(array_map('trim', $certs)));
                $jobSeeker->certifications = !empty($clean) ? $formatPgArray($clean) : null;
            }

            $jobSeeker->save();
        } elseif ($user->usertype === 'Employer') {

            $employer = Employer::firstOrNew(['idemployer' => $user->id]);

            $employer->tag = $request->input('company_name');
            $employer->ceo = $request->input('ceo');
            $employer->chro = $request->input('chro');
            $employer->revenue = $request->input('revenue');
            $employer->aboutus = $request->input('aboutus');
            $employer->ceo = $employer->ceo ?? '';
            $employer->headquarters = $employer->headquarters ?? '';

            $employer->save();
        }

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully!');
    }
}
