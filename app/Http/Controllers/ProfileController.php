<?php


namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
            // Provide safe defaults when no related Job_Seeker record exists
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

        // If employer relation is missing, provide an empty collection for job offers
        $job_offers = $employer ? $employer->jobOffers : collect();

        return view('profile.employer', [
            'user' => $user,
            'employer' => $employer,
            'profileP' => $profileP,
            'job_offers' => $job_offers,
        ]);
    }
}
