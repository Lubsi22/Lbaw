<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOffer;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class JobOfferController extends Controller {
    public function create() {
        return view('pages.job-offers.create');
    }

    public function index(Request $request) {
        $queryBuilder = JobOffer::where('isactive', true)
            ->where('jobofferstatus', 'Approved')
            ->with('employer.user');

        // Search query
        if ($request->filled('query')) {
            $q = trim($request->input('query'));
            $queryBuilder->where(function ($qb) use ($q) {
                $tsQuery = $q;
                $qb->whereRaw(
                    "to_tsvector('english', coalesce(title,'') || ' ' || coalesce(description,'')) @@ plainto_tsquery('english', ?)",
                    [$tsQuery]
                )
                    ->orWhere('title', 'ilike', "%{$q}%")
                    ->orWhere('description', 'ilike', "%{$q}%")
                    ->orWhereHas('employer.user', function ($u) use ($q) {
                        $u->whereRaw("to_tsvector('english', coalesce(name,'')) @@ plainto_tsquery('english', ?)", [$q])
                            ->orWhere('name', 'ilike', "%{$q}%");
                    });
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $queryBuilder->whereIn('tag', $request->category);
        }

        // Type filter
        if ($request->filled('type')) {
            $queryBuilder->whereIn('schedule', $request->type);
        }

        // Location filter
        if ($request->filled('location')) {
            $queryBuilder->whereHas('employer.user', function ($query) use ($request) {
                $query->whereIn('location', $request->location);
            });
        }

        // Salary range filter
        if ($request->filled('min_salary')) {
            $queryBuilder->where('salary', '>=', $request->min_salary);
        }
        if ($request->filled('max_salary')) {
            $queryBuilder->where('salary', '<=', $request->max_salary);
        }

        $sort = $request->input('sort');

        switch ($sort) {
            case 'startdate_asc':
                $queryBuilder->orderBy('startdate', 'asc');
                break;

            case 'enddate_asc':
                $queryBuilder->orderBy('enddate', 'asc');
                break;

            case 'enddate_desc':
                $queryBuilder->orderBy('enddate', 'desc');
                break;

            case 'salary_asc':
                $queryBuilder->orderBy('salary', 'asc');
                break;

            case 'salary_desc':
                $queryBuilder->orderBy('salary', 'desc');
                break;

            case 'date_desc':
            default:
                $queryBuilder->orderBy('startdate', 'desc');
                break;
        }


        // Data for filters
        $categories = JobOffer::where('isactive', true)->where('jobofferstatus', 'Approved')->distinct()->pluck('tag')->filter()->sort();
        $types = ['Full-Time', 'Part-Time', 'Remote', 'Hybrid'];
        $locations = \App\Models\User::whereHas('employer')->whereNotNull('location')->distinct()->pluck('location')->filter()->sort();

        $cards = $queryBuilder->paginate(20);

        return view('pages.cards', compact('cards', 'categories', 'types', 'locations'));
    }

    public function search(Request $request) {
        $q = trim((string) $request->query('query', ''));

        $cardsQuery = JobOffer::with('employer.user')
            ->where('isactive', true)
            ->where('jobofferstatus', 'Approved');;

        if ($q !== '') {
            $cardsQuery->where(function ($qb) use ($q) {
                $tsQuery = $q;

                $qb->whereRaw(
                    "to_tsvector('english', coalesce(title,'') || ' ' || coalesce(description,'')) @@ plainto_tsquery('english', ?)",
                    [$tsQuery]
                )
                    ->orWhere('title', 'ilike', "%{$q}%")
                    ->orWhere('description', 'ilike', "%{$q}%")
                    ->orWhereHas('employer.user', function ($u) use ($q) {
                        $u->whereRaw("to_tsvector('english', coalesce(name,'')) @@ plainto_tsquery('english', ?)", [$q])
                            ->orWhere('name', 'ilike', "%{$q}%")
                            ->orWhere('name', '=', $q);
                    });
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $cardsQuery->whereIn('tag', $request->category);
        }

        // Type filter
        if ($request->filled('type')) {
            $cardsQuery->whereIn('schedule', $request->type);
        }

        // Location filter
        if ($request->filled('location')) {
            $cardsQuery->whereHas('employer.user', function ($query) use ($request) {
                $query->whereIn('location', $request->location);
            });
        }

        // Salary range filter
        if ($request->filled('min_salary')) {
            $cardsQuery->where('salary', '>=', $request->min_salary);
        }
        if ($request->filled('max_salary')) {
            $cardsQuery->where('salary', '<=', $request->max_salary);
        }

        $cards = $cardsQuery->orderBy('startdate', 'desc')->paginate(20);

        // Data for filters
        $categories = JobOffer::where('isactive', true)->distinct()->pluck('tag')->filter()->sort();
        $types = ['Full-Time', 'Part-Time', 'Remote', 'Hybrid'];
        $locations = \App\Models\User::whereHas('employer')->whereNotNull('location')->distinct()->pluck('location')->filter()->sort();

        return view('pages.job-offers.faceted-search', [
            'cards' => $cards,
            'categories' => $categories,
            'types' => $types,
            'locations' => $locations
        ]);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'tag' => 'nullable|string|max:255',
            'details' => 'nullable|string',
            'companyContext' => 'nullable|string',
            'description' => 'nullable|string',
            'listOfRequirements' => 'nullable|string',
            'listOfContacts' => 'nullable|string',
            'salary' => 'nullable|numeric|min:0',
            'schedule' => 'required|in:Full-Time,Part-Time,Remote,Hybrid',
            'startdate' => 'required|date',
            'enddate' => 'required|date|after:startDate',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = Auth::user();
        if ($user->usertype !== 'Employer') {
            abort(403, 'Unauthorized');
        }

        $employer = $user->employer;

        // Process arrays
        $requirements = $request->listOfRequirements ? array_filter(array_map('trim', explode("\n", $request->listOfRequirements))) : [];
        $contacts = $request->listOfContacts ? array_filter(array_map('trim', explode("\n", $request->listOfContacts))) : [];

        // Convert to PostgreSQL array format
        $requirements_pg = '{' . implode(',', array_map(fn($r) => '"' . str_replace(['"', '\\'], ['\\"', '\\\\'], $r) . '"', $requirements)) . '}';
        $contacts_pg = '{' . implode(',', array_map(fn($c) => '"' . str_replace(['"', '\\'], ['\\"', '\\\\'], $c) . '"', $contacts)) . '}';

        JobOffer::create([
            'tag' => $request->tag,
            'title' => $request->title,
            'details' => $request->details,
            'companycontext' => $request->companyContext,
            'description' => $request->description,
            'listofrequirements' => $requirements_pg,
            'listofcontacts' => $contacts_pg,
            'salary' => $request->salary,
            'schedule' => $request->schedule,
            'startdate' => $request->startdate,
            'enddate' => $request->enddate,
            'jobofferstatus' => 'Pending', 
            'isactive' => false,
            'idemployer' => $employer->idemployer,
        ]);

        return redirect()->route('profile.show')->with('success', 'Job offer created successfully!');
    }

    public function show($id) {
        $job_offer = JobOffer::findOrFail($id);
        return view('pages.job-offers.show', compact('job_offer'));
    }

    public function showApply($id) {
        $jobOffer = JobOffer::findOrFail($id);
        if (!$jobOffer->isactive || $jobOffer->jobofferstatus !== 'Approved') {
            abort(404, 'Job offer is closed.');
        }
        return view('pages.job-offers.apply', compact('jobOffer'));
    }

    public function destroy($id) {
        $user = Auth::user();
        if ($user->usertype !== 'Employer') {
            abort(403, 'Unauthorized');
        }

        $employer = $user->employer;
        $jobOffer = JobOffer::findOrFail($id);

        if ($jobOffer->idemployer !== $employer->idemployer) {
            abort(403, 'Unauthorized');
        }

        $jobOffer->favorites()->detach();

        $jobOffer->delete();

        return redirect()->route('profile.show')->with('success', 'Job offer deleted successfully!');
    }

    public function edit($id) {
        $user = Auth::user();
        if ($user->usertype !== 'Employer') {
            abort(403, 'Unauthorized');
        }

        $employer = $user->employer;
        $jobOffer = JobOffer::findOrFail($id);

        if ($jobOffer->idemployer !== $employer->idemployer) {
            abort(403, 'Unauthorized');
        }

        return view('pages.job-offers.edit', compact('jobOffer'));
    }

    public function update(Request $request, $id) {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'tag' => 'nullable|string|max:255',
            'details' => 'nullable|string',
            'companyContext' => 'nullable|string',
            'description' => 'nullable|string',
            'listOfRequirements' => 'nullable|string',
            'listOfContacts' => 'nullable|string',
            'salary' => 'nullable|numeric|min:0',
            'schedule' => 'required|in:Full-Time,Part-Time,Remote,Hybrid',
            'startdate' => 'required|date',
            'enddate' => 'required|date|after:startdate',
            'jobofferstatus' => 'Pending',
            'isactive' => false
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = Auth::user();
        if ($user->usertype !== 'Employer') {
            abort(403, 'Unauthorized');
        }

        $employer = $user->employer;
        $jobOffer = JobOffer::findOrFail($id);

        if ($jobOffer->idemployer !== $employer->idemployer) {
            abort(403, 'Unauthorized');
        }

        // Process arrays
        $requirements = $request->listOfRequirements ? array_filter(array_map('trim', explode("\n", $request->listOfRequirements))) : [];
        $contacts = $request->listOfContacts ? array_filter(array_map('trim', explode("\n", $request->listOfContacts))) : [];

        // Convert to PostgreSQL array format
        $requirements_pg = '{' . implode(',', array_map(fn($r) => '"' . str_replace(['"', '\\'], ['\\"', '\\\\'], $r) . '"', $requirements)) . '}';
        $contacts_pg = '{' . implode(',', array_map(fn($c) => '"' . str_replace(['"', '\\'], ['\\"', '\\\\'], $c) . '"', $contacts)) . '}';

        $jobOffer->update([
            'tag' => $request->tag,
            'title' => $request->title,
            'details' => $request->details,
            'companycontext' => $request->companyContext,
            'description' => $request->description,
            'listofrequirements' => $requirements_pg,
            'listofcontacts' => $contacts_pg,
            'salary' => $request->salary,
            'schedule' => $request->schedule,
            'startdate' => $request->startdate,
            'enddate' => $request->enddate,
        ]);

        return redirect()->route('job-offers.show', $id)->with('success', 'Job offer updated successfully!');
    }

    public function close($id) {
        $user = Auth::user();
        if ($user->usertype !== 'Employer') {
            abort(403, 'Unauthorized');
        }

        $employer = $user->employer;
        $jobOffer = JobOffer::findOrFail($id);

        if ($jobOffer->idemployer !== $employer->idemployer) {
            abort(403, 'Unauthorized');
        }

        $jobOffer->update(['jobofferstatus' => 'Closed', 'isactive' => false]);

        return redirect()->back()->with('success', 'Job offer closed successfully!');
    }

    public function favorites()
    {
        $favoritedOffers = Auth::user()->favorites()
            ->where('jobofferstatus', 'Approved')
            ->where('isactive', true)
            ->paginate(20);
        return view('pages.favorites', ['jobOffers' => $favoritedOffers]);
    }

    public function adminJobs(Request $request) 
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

    public function adminUpdateStatus(Request $request, $id)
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

        return redirect()->route('admin.jobs')->with('success', 'Job status updated to ' . $request->status);
    }

    public function adminDestroy($id)
    {
        $adminModel = new Admin(DB::connection()->getPdo());
        $adminModel->deleteJobOffer($id);

        return redirect()->route('admin.jobs')->with('success', 'Job offer deleted successfully.');
    }
}
