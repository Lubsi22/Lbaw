<?php


namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class ProfileController extends Controller{

    public function show(){

        $user = Auth::user();

        if($user -> usertype == 'Job Seeker'){
            return $this->showJobSeeker($user);
        }

        if($user -> usertype == 'Employer'){
            return $this->showEmployer($user);
        }
    }


    private function showJobSeeker(User $user){

        $profileP = $user -> profilepicturepath;

        $jobSeeker = $user->jobSeeker;


        $links = $jobSeeker->personallinks ?? [];
        $experiences = $jobSeeker -> experience ?? [];
        $education = $jobSeeker -> education ?? [];
        $certifications = $jobSeeker -> certifications ?? [];
        $languages = $jobSeeker -> languages ?? [];
        $resume = $jobSeeker -> resume;

        $birth = $jobSeeker->birthdate;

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

    private function showEmployer(User $user)
    {   
        $profileP = $user -> profilepicturepath;

        $employer = $user->employer;

        $job_offers = $employer->jobOffers;

        return view('profile.employer', [
            'user' => $user,
            'employer' => $employer,
            'profileP' => $profileP,
            'job_offers' => $job_offers,
        ]);
    }

}