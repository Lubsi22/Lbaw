<?php

namespace App\Http\Controllers;

use App\Events\NewNotification;
use App\Mail\InterviewChangeRequestMail;
use App\Models\Application;
use App\Models\InterviewChangeRequest;
use App\Models\Notifications;
use App\Models\ScheduleInterview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;

class InterviewChangeRequestController extends Controller
{
    public function create($applicationId)
    {
        $user = Auth::user();
        if ($user->userstatus !== 'Active') {
            abort(403, 'Your account is not active.');
        }

        $application = Application::with(['scheduledInterview', 'jobOffer'])->findOrFail($applicationId);

        // Ensure the user is the job seeker
        if ($application->idjobseeker !== Auth::id()) {
            abort(403);
        }

        // Ensure application is accepted and has scheduled interview
        if ($application->status !== 'Accepted' || !$application->scheduledInterview) {
            abort(404);
        }

        return view('pages.jobseeker.request_change', compact('application'));
    }

    public function store(Request $request, $applicationId)
    {
        $user = Auth::user();
        if ($user->userstatus !== 'Active') {
            abort(403, 'Your account is not active.');
        }

        $application = Application::with(['scheduledInterview', 'jobOffer', 'jobSeeker.user', 'employer.user'])->findOrFail($applicationId);

        // Ensure the user is the job seeker
        if ($application->idjobseeker !== Auth::id()) {
            abort(403);
        }

        // Ensure application is accepted and has scheduled interview
        if ($application->status !== 'Accepted' || !$application->scheduledInterview) {
            abort(404);
        }

        $request->validate([
            'requested_date' => ['required', 'date', 'after:today'],
            'requested_time' => 'required',
            'requested_location' => 'required|string|max:255',
        ]);

        // Additional validation: ensure combined date and time is in the future
        $datetime = $request->requested_date . ' ' . $request->requested_time;
        if (\Carbon\Carbon::parse($datetime)->isPast()) {
            return redirect()->back()
                ->withErrors(['requested_time' => 'The requested date and time must be in the future.'])
                ->withInput();
        }

        $changeRequest = InterviewChangeRequest::create([
            'id_schedule' => $application->scheduledInterview->idschedule,
            'requested_date' => $datetime,
            'requested_location' => $request->requested_location,
            'status' => 'Pending',
            'id_job_seeker' => Auth::id(),
        ]);

        // Send notification to employer
        $formattedDateTime = date('d/m/Y \a\t H:i', strtotime($datetime));

        $notification = Notifications::create([
            'content' => "Job seeker {$application->jobSeeker->user->name} has requested a change for the interview of '{$application->jobOffer->title}'. New proposed time: {$formattedDateTime} at {$request->requested_location}",
            'id' => $application->idemployer,
        ]);

        try {
            error_log('✓ BROADCAST (Request Change): Attempting to send notification');
            broadcast(new NewNotification($notification, $notification->id))->toOthers();
            error_log('✓ BROADCAST (Request Change): Success!');
        } catch (\Exception $broadcastException) {
            error_log('✗ BROADCAST (Request Change): Failed - ' . $broadcastException->getMessage());
            \Log::warning('Notification broadcast failed: ' . $broadcastException->getMessage());
        }

        // Send email to employer
        Mail::to($application->employer->user->email)
            ->send(new InterviewChangeRequestMail($application, $changeRequest));

        return redirect()->route('jobseeker.applications', ['view' => 'accepted'])
            ->with('success', 'Change request sent successfully.');
    }
}
