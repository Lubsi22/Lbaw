<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Application;
use Illuminate\Support\Facades\Storage;


class JobSeekerApplicationController extends Controller {

    public function applications(Request $request) {
        $user = Auth::user();
        $view = $request->get('view', 'active');

        $query = Application::where('idjobseeker', $user->id)
            ->with('jobOffer.employer.user');
            
        $activeJobCondition = function ($q) {
            $q->whereHas('jobOffer', function ($job) {
                $job->where('isactive', true)
                    ->where('jobofferstatus', '!=', 'Closed');
            });
        };

        if ($view === 'active') {
            $query->whereNotIn('status', ['Accepted', 'Rejected'])
                ->where('is_hidden', false)
                ->where($activeJobCondition);

        } elseif ($view === 'rejected') {
            $query->where('status', 'Rejected')
                ->where('is_hidden', false)
                ->where($activeJobCondition);

        } elseif ($view === 'accepted') {
            $query->where('status', 'Accepted')
                ->where('is_hidden', false)
                ->where($activeJobCondition) 
                ->with('scheduledInterview.changeRequests');

        } elseif ($view === 'archived') {
            $query->where(function ($q) {
                $q->whereDoesntHave('jobOffer')
                ->orWhereHas('jobOffer', function ($job) {
                    $job->where('jobofferstatus', 'Closed')
                        ->orWhere('isactive', false);
                });
            });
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
        $application = Application::with('scheduledInterview.changeRequests', 'jobOffer')
            ->where('idjobseeker', Auth::user()->id)
            ->findOrFail($id);

        if (!$application->scheduledInterview) {
            return redirect()->route('jobseeker.applications', ['view' => 'accepted'])
                ->with('error', 'No interview scheduled for this application.');
        }

        return view('pages.jobseeker.interview-details', compact('application'));
    }


    public function update(Request $request, $id) {
        $application = Application::findOrFail($id);

        if ($application->status !== 'Sent') {
            return back()->with('error', 'You can only edit applications that are pending review.');
        }

        $request->validate([
            'brief_description' => 'required|string|max:10000',
            'cv' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', 
        ]);

        // Update Description
        $application->briefdescription = $request->input('brief_description');

        // Update CV if new file is uploaded
        if ($request->hasFile('cv')) {
            // 1. Delete old file
            if ($application->cvimagepath && Storage::exists('public/' . $application->cvimagepath)) {
                Storage::delete('public/' . $application->cvimagepath);
            }

            // 2. Store new file
            $path = $request->file('cv')->store('applications', 'public');
            $application->cvimagepath = $path;
        }

        $application->save();

        return back()->with('success', 'Application updated successfully.');
    }
}
