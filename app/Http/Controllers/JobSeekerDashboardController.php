<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Application;

class JobSeekerDashboardController extends Controller {
    public function index() {
        $user = Auth::user();
        return view('pages.jobseeker.dashboard', compact('user'));
    }

    public function applications() {
        $user = Auth::user();
        $applications = Application::where('idjobseeker', $user->id)
            ->where('is_hidden', false)
            ->with('jobOffer.employer.user')
            ->get();
        return view('pages.jobseeker.applications', compact('applications'));
    }

    public function hide(Request $request, $id) {
        $application = Application::findOrFail($id);
        $application->is_hidden = true;
        $application->save();

        return redirect()->route('jobseeker.applications')->with('success', 'Application hidden successfully.');
    }

    public function showHidden() {
        $user = Auth::user();
        $applications = Application::where('idjobseeker', $user->id)
                                   ->where('is_hidden', true)
                                   ->with('jobOffer.employer.user')
                                   ->get();
        return view('pages.jobseeker.hidden_applications', compact('applications'));
    }

    public function unhide(Request $request, $id) {
        $application = Application::findOrFail($id);
        $application->is_hidden = false;
        $application->save();

        return redirect()->route('jobseeker.applications')->with('success', 'Application restored successfully.');
    }
}
