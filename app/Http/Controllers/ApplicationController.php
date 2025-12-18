<?php

namespace App\Http\Controllers;

use App\Mail\EmployerApplicationStatus;
use App\Mail\JobSeekerApply;
use App\Models\Job_Seeker;
use App\Events\NewNotification;
use App\Models\ScheduleInterview;
use App\Models\Notifications;
use Illuminate\Http\Request;
use App\Models\JobOffer;
use App\Models\Application; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Mail;

class ApplicationController extends Controller
{   

    public function show(Request $request){
        $employer = Auth()->user()->id;

        $view = $request->get('view', 'pending');

        $applications = Application::with(['jobseeker.user', 'jobOffer'])
            ->where('idemployer', $employer)
            ->when($view === 'pending', function ($q) {
                $q->whereNotIn('status', ['Accepted', 'Rejected']);
            })
            ->when($view === 'accepted', function ($q) {
                $q->where('status', 'Accepted');
            })
            ->when($view === 'rejected', function ($q) {
                $q->where('status', 'Rejected');
            })
            ->orderByDesc('timestamp')
            ->get();

        return view('applications.applications',[
            'applications' => $applications,
            'view' => $view 
        ]);
    }
    public function interview($id){
        $application = Application::with([
            'jobOffer.employer.user',
            'scheduledInterview'
        ])->findOrFail($id);

        return view('applications.interview-details',[
            'application' => $application,
        ]);
    }
    public function apply(Request $request, $id)
    {
        $user = Auth::user();

        if (! $user || ! $user->jobSeeker) {
            return redirect()->back()->with('error', 'Only job seekers may apply to job offers.');
        }

        $jobOffer = JobOffer::findOrFail($id);

        if ($jobOffer->enddate < now() || !$jobOffer->isactive) {
            return redirect()->back()->with('error', 'This job offer has expired and is no longer accepting applications.');
        }

        $validator = Validator::make($request->all(), [
            'motivation' => 'nullable|string|max:2000',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $jobSeekerId = $user->jobSeeker->idjobseeker;

        $exists = Application::where('idoffer', $jobOffer->idoffer)
            ->where('idjobseeker', $jobSeekerId)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'You already have an active application. Delete it first if you want to submit a new one.');
        }

        $cvPath = $request->file('cv')->store('cvs', 'public');

        try {
            Application::create([
                'briefdescription' => $request->motivation,
                'cvimagepath' => $cvPath,
                'status' => 'Sent',
                'idoffer' => $jobOffer->idoffer,
                'idjobseeker' => $jobSeekerId,
                'idemployer' => $jobOffer->idemployer,
                'timestamp' => now()
            ]);
            
            Mail::to($jobOffer->employer->user->email)
                ->send(new JobSeekerApply(
                    $jobOffer,
                    $user->jobSeeker
            ));
            // Create notification for employer
            $notification = Notifications::create([
                'content' => "You have received a new application for '{$jobOffer->title}'",
                'id' => $jobOffer->idemployer,
            ]);

            broadcast(new NewNotification($notification, $notification->id))->toOthers();

        } catch (\Exception $e) {
            if (Storage::disk('public')->exists($cvPath)) {
                Storage::disk('public')->delete($cvPath);
            }
            return redirect()->back()->with('error', 'Failed to submit application. Please try again.');
        }

        return redirect()->route('job-offers.show', $jobOffer->idoffer)
            ->with('success', 'Application submitted successfully.');
    }

    public function destroy($idApplication)
    {
        $user = Auth::user();

        if (!$user || !$user->jobSeeker) {
            return redirect()->back()->with('error', 'Unauthorized.');
        }

        $application = Application::find($idApplication);

        if (!$application) {
            return redirect()->back()->with('error', 'Application not found.');
        }

        $jobSeekerId = $user->jobSeeker->idjobseeker;

        if ($application->idjobseeker != $jobSeekerId) {
            return redirect()->back()->with('error', 'You do not have permission to delete this application.');
        }

        if ($application->cvimagepath && Storage::disk('public')->exists($application->cvimagepath)) {
            Storage::disk('public')->delete($application->cvimagepath);
        }

        $application->delete();

        return redirect()->back()->with('success', 'Your application has been deleted. You can now apply again.');
    }


    public function reject($id)
    {
        $application = Application::with(['jobOffer', 'jobSeeker.user'])->findOrFail($id);
        $application->status = 'Rejected';
        $application->save();

        // Create notification for rejected application
        $notification = Notifications::create([
            'content' => "Your application for '{$application->jobOffer->title}' has been Rejected",
            'id' => $application->idjobseeker,
        ]);

        broadcast(new NewNotification($notification, $notification->id))->toOthers();

        Mail::to($application->jobSeeker->user->email)
            ->send(new EmployerApplicationStatus(
                $application->jobOffer,
                'Rejected'
            ));

        return redirect()->back()->with('success', 'Application rejected.');
    }

    public function acceptPage($id){
        $application = Application::findOrFail($id);

        return view('applications.applications_accept',[
            'application' => $application
        ]);
    }

    public function acceptApplication(Request $request, $id)
    {   

        $application = Application::with(['jobOffer', 'jobSeeker.user'])->findOrFail($id);

        $request->validate([
            'date' => ['required', 'date', function ($attribute, $value, $fail) use ($request) {
                $datetime = $value . ' ' . $request->time;
                if (\Carbon\Carbon::parse($datetime)->isPast()) {
                    $fail('The interview date and time must be in the future.');
                }
            }],
            'time' => 'required',
            'locationurl' => 'required|string|max:255'
        ]);

        $application->status = 'Accepted';
        $application->save();
        
        $datetime = $request->date . ' ' . $request->time;

        Mail::to($application->jobSeeker->user->email)
            ->send(new EmployerApplicationStatus(
                $application->jobOffer,
                'Accepted'
            ));

        ScheduleInterview::create([
            'date' => $datetime,
            'locationurl' => $request->locationurl,
            'idapplication' => $application->idapplication,
        ]);

        // Create notification with interview details
        $formattedDateTime = date('d/m/Y \a\t H:i', strtotime($datetime));
        $notification = Notifications::create([
            'content' => "Your application for '{$application->jobOffer->title}' has been Accepted. Interview scheduled for {$formattedDateTime} at {$request->locationurl}",
            'id' => $application->idjobseeker,
        ]);

        broadcast(new NewNotification($notification, $notification->id))->toOthers();

        return redirect()->route('applications.show')
                        ->with('success', 'Application accepted and interview scheduled.');
    }
}