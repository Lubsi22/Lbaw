<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOffer;
use App\Models\Admin; 
use Illuminate\Support\Facades\DB;

class AdminJobOfferController extends Controller {

    /**
     * List all jobs for the Admin Panel
     */
    public function index(Request $request) 
    {
        $query = JobOffer::with('employer.user');

        if ($request->has('status')) {
            $status = $request->get('status');
            
            switch ($status) {
                case 'active':
                    $query->where('jobofferstatus', 'Approved')
                        ->where('isactive', true)
                        ->where('enddate', '>=', now());
                    break;

                case 'rejected':
                    $query->where('jobofferstatus', 'Rejected');
                    break;

                case 'closed':
                    $query->where(function($q) {
                        $q->where('jobofferstatus', 'Closed')
                        ->orWhere('enddate', '<', now());
                    });
                    break;

                case 'pending':
                    $query->where('jobofferstatus', 'Pending');
                    break;
            }
        }

        $jobs = $query->orderByRaw("
            CASE jobofferstatus
                WHEN 'Approved' THEN 1
                WHEN 'Pending' THEN 2
                WHEN 'Rejected' THEN 3
                WHEN 'Closed' THEN 4
                ELSE 5
            END ASC
        ")->orderBy('idoffer', 'asc')->get();

        return view('admin.jobs.index', compact('jobs'));
    }

    /**
     * Show a single job details for Admin
     */
    public function show($id) {
        $job = JobOffer::with('employer.user')->findOrFail($id);
        return view('admin.jobs.show', compact('job'));
    }

    /**
     * Update Status (Approve or Reject)
     * Uses the custom Admin model with PDO
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Approved,Rejected',
        ]);
        
        $adminModel = new Admin(DB::connection()->getPdo());
        
        if ($request->status === 'Approved') {
            $adminModel->approveJobPosting($id);
        } else {
            $adminModel->rejectJobPosting($id);
        }

        return redirect()->back()->with('success', 'Job status updated to ' . $request->status);
    }

    /**
     * Delete a Job Offer
     * Uses Admin model to handle report cleanup first
     */
    public function destroy($id)
    {
        $adminModel = new Admin(DB::connection()->getPdo());
        $adminModel->deleteJobOffer($id);
        return redirect()->route('admin.jobs.index')->with('success', 'Job offer deleted successfully.');
    }
}