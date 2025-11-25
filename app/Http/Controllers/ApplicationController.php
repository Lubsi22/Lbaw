<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ApplicationController extends Controller
{
    public function showApplyForm(Request $request, $id)
    {
        $user = Auth::user();
        
        if ($user->usertype !== 'Job Seeker') {
             abort(403, 'Unauthorized');
        }

        $seeker = $user->seeker;
        
        if (!$seeker) {
            return redirect()->back()->with('error', 'Profile Incomplete.');
        }

        $hasApplied = $seeker->jobOffers()->where('job_offer_id', $id)->exists();

        if ($hasApplied && !$request->has('continue')) {
            return view('pages.job-offers.warning', ['id' => $id]);
        }

        $job_offer = JobOffer::findOrFail($id);
        return view('pages.job-offers.apply', compact('job_offer'));
    }

    public function apply(Request $request, $id) {
        $user = Auth::user();

        if ($user->usertype !== 'Job Seeker') { 
            abort(403, 'Unauthorized');
        }

        $seeker = $user->seeker;
        
        if (!$seeker) {
            return redirect()->back()->with('error', 'Candidate Profile Not Found');
        }

        $seeker->jobOffers()->detach($id);
        $seeker->jobOffers()->attach($id); 

        return redirect()->route('pages.cards')->with('success', 'Application submitted successfully (previous one replaced)!');
    }
}