<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Application;

class JobSeekerApplicationController extends Controller {

    public function applications(Request $request) {
        $user = Auth::user();
        $view = $request->get('view', 'active'); // Default to active

        $query = Application::where('idjobseeker', $user->id)
            ->with('jobOffer.employer.user');

        if ($view === 'active') {
            $query->whereNotIn('status', ['Accepted', 'Rejected'])->where('is_hidden', false);
        } elseif ($view === 'rejected') {
            $query->where('status', 'Rejected')->where('is_hidden', false);
        } else {
            $query->where('status', ucfirst($view));
        }

        $applications = $query->get();

        return view('pages.jobseeker.applications', compact('applications', 'view'));
    }

    public function hide(Request $request, $id) {
        $application = Application::findOrFail($id);
        $application->is_hidden = true;
        $application->save();

        return redirect()->route('jobseeker.applications', ['view' => 'rejected'])->with('success', 'Application hidden successfully.');
    }

    public function unhide(Request $request, $id) {
        $application = Application::findOrFail($id);
        $application->is_hidden = false;
        $application->save();

        return redirect()->route('jobseeker.applications', ['view' => 'hidden'])->with('success', 'Application restored successfully.');
    }

    public function showInterviewDetails($id) {
        $application = Application::with('scheduledInterview', 'jobOffer')
            ->where('idjobseeker', Auth::user()->id)
            ->findOrFail($id);

        if (!$application->scheduledInterview) {
            return redirect()->route('jobseeker.applications', ['view' => 'accepted'])
                ->with('error', 'No interview scheduled for this application.');
        }

        return view('pages.jobseeker.interview-details', compact('application'));
    }
}
