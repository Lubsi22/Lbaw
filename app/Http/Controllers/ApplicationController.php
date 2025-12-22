<?php

namespace App\Http\Controllers;

use App\Mail\EmployerApplicationStatus;
use App\Mail\JobSeekerApply;
use App\Events\NewNotification;
use App\Models\ScheduleInterview;
use App\Models\Notifications;
use Illuminate\Http\Request;
use App\Models\JobOffer;
use App\Models\Application;
use App\Models\InterviewChangeRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;

class ApplicationController extends Controller {

    /**
     * Show list of applications received (Employer View)
     */
    public function show(Request $request) {
        // Policy: Check if user is allowed to view applications list
        Gate::authorize('viewAny', Application::class);

        $employer = Auth::id(); 
        $view = $request->get('view', 'pending');

        $applicationsQuery = Application::with(['jobseeker.user', 'jobOffer'])
            ->where('idemployer', $employer);

        if ($view === 'pending') {
            $applicationsQuery->whereNotIn('status', ['Accepted', 'Rejected'])
                ->whereHas('jobOffer', function ($q) {
                    $q->where('isactive', true); 
                });

        } elseif ($view === 'accepted') {
            $applicationsQuery->where('status', 'Accepted')
                ->whereHas('jobOffer', function ($q) {
                    $q->where('isactive', true);
                });

        } elseif ($view === 'rejected') {
            $applicationsQuery->where('status', 'Rejected')
                ->whereHas('jobOffer', function ($q) {
                    $q->where('isactive', true);
                });

        } elseif ($view === 'archived') {
            $applicationsQuery->where(function ($q) {
                $q->whereDoesntHave('jobOffer')
                ->orWhereHas('jobOffer', function ($q2) {
                    $q2->where('isactive', false); 
                });
            });
        }

        $applications = $applicationsQuery->orderByDesc('timestamp')->get();

        return view('applications.applications', [
            'applications' => $applications,
            'view' => $view 
        ]);
    }

    /**
     * Show Interview Details
     */
    public function interview($id) {
        $application = Application::with([
            'jobOffer.employer.user',
            'scheduledInterview.changeRequests'
        ])->findOrFail($id);

        // Policy: Check if user is allowed to view this specific interview/application
        Gate::authorize('viewEmployer', $application);

        return view('applications.interview-details', [
            'application' => $application,
        ]);
    }

    /**
     * Submit an Application (Job Seeker)
     */
    public function apply(Request $request, $id)
    {
        $user = Auth::user();

        if (! $user || ! $user->jobSeeker) {
            return redirect()->back()->with('error', 'Only job seekers may apply to job offers.');
        }

        if ($user->userstatus !== 'Active') {
            return redirect()->back()->with('error', 'Your account is not active. You cannot apply to job offers.');
        }

        $jobOffer = JobOffer::findOrFail($id);

        // Check if already applied
        $alreadyApplied = Application::where('idjobseeker', $user->jobSeeker->idjobseeker)
                                     ->where('idoffer', $jobOffer->idoffer)
                                     ->exists();
        
        if ($alreadyApplied) {
            return redirect()->back()->with('error', 'You have already applied to this job offer.');
        }

        // Policy: Can this user apply to this specific job offer
        Gate::authorize('create', [Application::class, $jobOffer]);

        if ($jobOffer->enddate < now() || $jobOffer->startdate > now() || !$jobOffer->isactive) {
            return redirect()->back()->with('error', 'This job offer is not currently accepting applications.');
        }

        $validator = Validator::make($request->all(), [
            'motivation' => 'nullable|string|max:2000',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $cvPath = $request->file('cv')->store('cvs', 'public');
        $jobSeekerId = $user->jobSeeker->idjobseeker;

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
            
            // Send Email to Employer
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

            try {
                error_log('✓ BROADCAST (Apply): Attempting to send notification');
                broadcast(new NewNotification($notification, $notification->id))->toOthers();
                error_log('✓ BROADCAST (Apply): Success!');
            } catch (\Exception $broadcastException) {
                error_log('✗ BROADCAST (Apply): Failed - ' . $broadcastException->getMessage());
                // Log broadcast failure but don't stop the application process
                \Log::warning('Notification broadcast failed: ' . $broadcastException->getMessage());
            }

        } catch (\Exception $e) {
            // Clean up file if DB insert fails
            if (Storage::disk('public')->exists($cvPath)) {
                Storage::disk('public')->delete($cvPath);
            }
            \Log::error('Application submission failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to submit application. Please try again. Error: ' . $e->getMessage());
        }

        return redirect()->route('job-offers.show', $jobOffer->idoffer)
            ->with('success', 'Application submitted successfully.');
    }

    /**
     * Delete an Application (Job Seeker)
     */
    public function destroy($idApplication) {
        $application = Application::find($idApplication);

        if (!$application) {
            return redirect()->back()->with('error', 'Application not found.');
        }

        // Policy: Only the owner can delete their application
        Gate::authorize('delete', $application);

        if ($application->cvimagepath && Storage::disk('public')->exists($application->cvimagepath)) {
            Storage::disk('public')->delete($application->cvimagepath);
        }

        $application->delete();

        return redirect()->back()->with('success', 'Your application has been deleted. You can now apply again.');
    }

    /**
     * Reject an Application (Employer)
     */
    public function reject($id) {
        $application = Application::with(['jobOffer', 'jobSeeker.user'])->findOrFail($id);

        // Policy: Only Employer who owns the job offer can update/reject it
        Gate::authorize('update', $application);

        $application->status = 'Rejected';
        $application->save();

        // Create notification for rejected application
        $notification = Notifications::create([
            'content' => "Your application for '{$application->jobOffer->title}' has been Rejected",
            'id' => $application->idjobseeker, // Send to Job Seeker
        ]);

        broadcast(new NewNotification($notification, $notification->id))->toOthers();

        // Send Email
        Mail::to($application->jobSeeker->user->email)
            ->send(new EmployerApplicationStatus(
                $application->jobOffer,
                'Rejected'
            ));

        return redirect()->back()->with('success', 'Application rejected.');
    }

    /**
     * Show Accept Form (Employer)
     */
    public function acceptPage($id) {
        $application = Application::findOrFail($id);

        // Policy: Only Employer who owns the job offer can view accept page
        Gate::authorize('update', $application);

        return view('applications.applications_accept', [
            'application' => $application
        ]);
    }

    /**
     * Process Acceptance & Schedule Interview (Employer)
     */
    public function acceptApplication(Request $request, $id) {

        $application = Application::with(['jobOffer', 'jobSeeker.user'])->findOrFail($id);

        // Policy: Only Employer who owns the job offer can accept it
        Gate::authorize('update', $application);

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

        // Send Email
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

        // Create notification with interview details for Job Seeker
        $formattedDateTime = date('d/m/Y \a\t H:i', strtotime($datetime));
        
        $notification = Notifications::create([
            'content' => "Your application for '{$application->jobOffer->title}' has been Accepted. Interview scheduled for {$formattedDateTime} at {$request->locationurl}",
            'id' => $application->idjobseeker,
        ]);

        try {
            broadcast(new NewNotification($notification, $notification->id))->toOthers();
        } catch (\Exception $broadcastException) {
            \Log::warning('Notification broadcast failed: ' . $broadcastException->getMessage());
        }

        return redirect()->route('applications.show')
            ->with('success', 'Application accepted and interview scheduled.');
    }

    public function acceptChangeRequest($changeId) {
        $changeRequest = InterviewChangeRequest::with(['scheduleInterview.application'])->findOrFail($changeId);

        // Ensure the employer owns the application
        Gate::authorize('update', $changeRequest->scheduleInterview->application);

        $changeRequest->status = 'Accepted';
        $changeRequest->save();

        // Update the scheduled interview
        $schedule = $changeRequest->scheduleInterview;
        $schedule->date = $changeRequest->requested_date;
        $schedule->locationurl = $changeRequest->requested_location;
        $schedule->save();

        // Notify job seeker
        $formattedDateTime = $changeRequest->requested_date->format('d/m/Y \a\t H:i');
        $notification = Notifications::create([
            'content' => "Your change request for the interview of '{$changeRequest->scheduleInterview->application->jobOffer->title}' has been accepted. New schedule: {$formattedDateTime} at {$changeRequest->requested_location}",
            'id' => $changeRequest->id_job_seeker,
        ]);

        try {
            error_log('✓ BROADCAST (Accept Change): Attempting to send notification');
            broadcast(new NewNotification($notification, $notification->id))->toOthers();
            error_log('✓ BROADCAST (Accept Change): Success!');
        } catch (\Exception $broadcastException) {
            error_log('✗ BROADCAST (Accept Change): Failed - ' . $broadcastException->getMessage());
            \Log::warning('Notification broadcast failed: ' . $broadcastException->getMessage());
        }

        return redirect()->route('applications.show', ['view' => 'accepted'])
            ->with('success', 'Change request accepted and interview updated.');
    }

    public function rejectChangeRequest($changeId) {
        $changeRequest = InterviewChangeRequest::with(['scheduleInterview.application'])->findOrFail($changeId);

        // Ensure the employer owns the application
        Gate::authorize('update', $changeRequest->scheduleInterview->application);

        $changeRequest->status = 'Rejected';
        $changeRequest->save();

        // Notify job seeker
        $notification = Notifications::create([
            'content' => "Your change request for the interview of '{$changeRequest->scheduleInterview->application->jobOffer->title}' has been rejected.",
            'id' => $changeRequest->id_job_seeker,
        ]);

        try {
            error_log('✓ BROADCAST (Reject Change): Attempting to send notification');
            broadcast(new NewNotification($notification, $notification->id))->toOthers();
            error_log('✓ BROADCAST (Reject Change): Success!');
        } catch (\Exception $broadcastException) {
            error_log('✗ BROADCAST (Reject Change): Failed - ' . $broadcastException->getMessage());
            \Log::warning('Notification broadcast failed: ' . $broadcastException->getMessage());
        }

        return redirect()->route('applications.show', ['view' => 'accepted'])
            ->with('success', 'Change request rejected.');
    }
}