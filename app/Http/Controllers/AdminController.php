<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOffer;
use App\Models\Admin; 
use App\Models\User; 
use App\Models\Report; 
use Illuminate\Support\Facades\Mail;
use App\Mail\AdminMail;
use App\Mail\AdminEdit;

class AdminController extends Controller {

    public function indexAdmin(Request $request) 
    {
        $admins = Admin::all();
        return view('admin.admins.index', compact('admins'));
    }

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

    public function dashboard()
    {
        $stats = Admin::getDashboardStats();
        return view('admin.dashboard', compact('stats'));
    }

    public function show($id) 
    {
        $job = JobOffer::with('employer.user')->findOrFail($id);
        return view('admin.jobs.show', compact('job'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|unique:admin,username|max:255',
            'password' => 'required|min:8|confirmed',
            'email'    => 'required|email|regex:/^.+@.+\..+$/|unique:admin,email',
        ], [
            'email.regex' => 'Your email must include "@" and . (e.g. youremail@example.pt)',
        ]);

        $plainPassword = $validated['password'];
        
        $validated['password'] = bcrypt($validated['password']);

        $admin = Admin::create($validated);

        Mail::to($admin->email)->send(
            new AdminMail($admin, $plainPassword)
        );
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Admin successfully created'], 201);
        }

        return redirect()->route('admin.admins.index')->with('success', 'Admin successfully created');
    }

    /**
     * Update Status (Approve or Reject)
    */
    public function updateStatus(Request $request, $id)
    {
        $job = JobOffer::findOrFail($id);

        if (!session('admin_logged_in') && Gate::denies('updateStatus', $job)) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:Approved,Rejected',
        ]);
        
        if ($request->status === 'Approved') {
            JobOffer::approveJobPosting($id);
        } else {
            JobOffer::rejectJobPosting($id);
        }
        
        return redirect()->back()->with('success', 'Job status updated.');
    }

    /**
     * Delete a Job Offer
    */
    public function destroy($id)
    {
        $job = JobOffer::findOrFail($id);

        if (!session('admin_logged_in')) {
            abort(403);
        }

        JobOffer::deleteJobOffer($id);
        return redirect()->route('jobs.index')->with('success', 'Job deleted.');
    }

    public function indexUsers() {
        $users = User::query()
            ->orderByRaw("
                CASE userstatus
                    WHEN 'Active' THEN 1
                    WHEN 'Blocked' THEN 2
                    WHEN 'Deleted' THEN 3
                    ELSE 4
                END ASC
            ")
        ->orderBy('id', 'asc')
        ->get();
        
        return view('admin.users.index', compact('users'));
    }

    public function showUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function editUser($id) {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $changes = [];

        if ($user->name !== $request->name) {
            $changes['name'] = [
                'old' => $user->name,
                'new' => $request->name,
            ];
            $user->name = $request->name;
        }

        if ($user->username !== $request->username) {
            $changes['username'] = [
                'old' => $user->username,
                'new' => $request->username,
            ];
            $user->username = $request->username;
        }

        if ($request->filled('password')) {
            $changes['password'] = [
                'old' => '********',
                'new' => $request->filled('password'),
            ];
            $user->password = bcrypt($request->password);
        }

        $user->save();

        if (!empty($changes)) {
            Mail::to($user->email)->send(
                new AdminEdit($user, $changes)
            );
        }
        

        return redirect()->route('users.show', $id)->with('success', 'User updated successfully.');
    }
    
    public function block($id)
    {
        User::blockUser($id);
        return redirect()->back()->with('success', 'User blocked successfully.');
    }

    public function activate($id)
    {
        User::activateUser($id);
        return redirect()->back()->with('success', 'User activated successfully.');
    }
    
    public function destroyUser($id)
    {
        User::deleteUser($id);
        return redirect()->back()->with('success', 'User deleted successfully.');
    }

    public function indexReports() {
        $reports = Report::with(['user', 'jobOffer'])->get();
        return view('admin.reports.index', compact('reports'));
    }
    
        public function showReport($id)
        {
            $report = Report::with(['user', 'joboffer'])->findOrFail($id);
            return view('admin.reports.show', compact('report'));
        }
    
    public function storeReport(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'comment' => 'required|string',
            'id' => 'nullable|integer',      
            'idOffer' => 'nullable|integer'      
        ]);

        if (empty($request->id) && empty($request->idOffer)) {
            return response()->json([
                'error' => 'You have to provide a user ID or an offer ID.'
            ], 422);
        }

        try {
            $report = new Report();
            $report->title = $request->title; 
            $report->comment = $request->comment; 
            
            if ($request->filled('id')) {
                $report->id = $request->id;
            }
            
            if ($request->filled('idOffer')) {
                $report->idoffer = $request->idOffer;
            }

            $report->idadmin = null; 
            $report->timestamp = now(); 

            $report->save();
            if ($request->filled('id')) {
                return redirect()->url('/admin/users/' . $request->id)
                                ->with('success', 'Report submitted.');
            }

            return redirect()->route('reports.index')->with('success', 'Report submitted.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors('Error: ' . $e->getMessage());
        }
    }

    public function destroyReport($id)
    {
        $report = Report::findOrFail($id);
        $report->delete();

        return redirect()->route('reports.index')->with('success', 'Report resolved and deleted.');
    }

    public function claimReport(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $admin = Admin::where('username', session('admin_name'))->first()->idadmin;
        
        $report->idadmin = $admin;
        $report->save();

        return redirect()->back()->with('success', 'Report handled.');
    }
}