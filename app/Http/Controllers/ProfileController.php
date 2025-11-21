<?php


namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class ProfileController extends Controller{

    public function show(){

        $user = Auth::user();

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


        return view('pages.profile', [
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


}