<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOffer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ApplicationController extends Controller
{
    
    public function apply(Request $request, $id)
    {
        $user = Auth::user();

        if (! $user || ! $user->jobSeeker) {
            return redirect()->back()->with('error', 'Only job seekers may apply to job offers.');
        }

        $jobOffer = JobOffer::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'motivation' => 'nullable|string|max:2000',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $cvPath = $request->file('cv')->store('cvs', 'public');

        return redirect()->route('job-offers.show', $jobOffer->idOffer ?? $jobOffer->id ?? $jobOffer->idoffer)
            ->with('success', 'Application submitted successfully. Your CV was uploaded.');
    }
}