<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JobOffer;
use App\Models\Application;
use Illuminate\Support\Facades\DB;
use App\Models\ScheduleInterview;
use App\Models\InterviewChangeRequest;

class EmployerDashboardController extends Controller {
    public function index() {
        $user = Auth::user();

        $employerId = $user->id;

        $stats = [
            'unread_notifications' => DB::table('notification')
                ->where('id', $user->id)
                ->where('isread', false)
                ->count(),

            'active_jobs' => JobOffer::where('idemployer', $employerId)
                ->where('isactive', true)
                ->count(),

            'pending_applications' => Application::where('idemployer', $employerId)
                ->where('status', 'Sent')
                ->whereHas('jobOffer')
                ->count(),

            'total_views' => JobOffer::where('idemployer', $employerId)
                ->sum('views'),
            'scheduled_interviews' => ScheduleInterview::whereHas('application', function ($q) use ($employerId) {
                $q->where('idemployer', $employerId);
            })->count(),
            'pending_changes' => InterviewChangeRequest::where('status', 'Pending')
                ->whereHas('scheduleInterview.application', function ($q) use ($employerId) {
                    $q->where('idemployer', $employerId);
                })->count(),
        ];

        return view('pages.employer.dashboard', compact('stats'));
    }

    public function manageJobs() {
        $employerId = Auth::user()->id;

        $job_offers = JobOffer::where('idemployer', $employerId)
            ->orderBy('idoffer', 'desc')
            ->get();

        $user = Auth::user();
        $isOwner = true;

        return view('pages.employer.active-jobs', compact('job_offers', 'user', 'isOwner'));
    }
}
