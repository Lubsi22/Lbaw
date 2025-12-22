<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOffer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Services\JobMatchingService;
use Illuminate\Support\Facades\Gate;

use Illuminate\Support\Facades\DB;


class JobOfferController extends Controller {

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

        if ($request->filled('category')) {
            $queryBuilder->whereIn('tag', $request->category);
        }
        if ($request->filled('type')) {
            $queryBuilder->whereIn('schedule', $request->type);
        }
        if ($request->filled('location')) {
            $queryBuilder->whereHas('employer.user', function ($query) use ($request) {
                $query->whereIn('location', $request->location);
            });
        }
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

        $cards = $queryBuilder->paginate(20);

        // Data for faceted search
        $categories = JobOffer::where('isactive', true)->where('jobofferstatus', 'Approved')->distinct()->pluck('tag')->filter()->sort();
        $types = ['Full-Time', 'Part-Time', 'Remote', 'Hybrid'];
        $locations = \App\Models\User::whereHas('employer')->whereNotNull('location')->distinct()->pluck('location')->filter()->sort();

        return view('pages.cards', compact('cards', 'categories', 'types', 'locations'));
    }

    public function search(Request $request) {
        return $this->index($request);
    }

    public function show($id) {
        $job_offer = JobOffer::findOrFail($id);
        Gate::authorize('view', arguments: $job_offer);
        $sessionKey = 'viewed_job_' . $id;

        if (!session()->has($sessionKey)) {
            $job_offer->increment('views');
            session()->put($sessionKey, true);
        }
        return view('pages.job-offers.show', compact('job_offer'));
    }

    public function create() {
        Gate::authorize('create', JobOffer::class);
        return view('pages.job-offers.create');
    }

    public function store(Request $request, JobMatchingService $jobMatchingService) {
        Gate::authorize('create', JobOffer::class);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'tag' => 'required|string|max:255',
            'details' => 'required|string',
            'companyContext' => 'required|string',
            'description' => 'required|string',
            'listOfRequirements' => 'required|string',
            'listOfContacts' => 'required|string',
            'salary' => 'required|numeric|min:0',
            'schedule' => 'required|in:Full-Time,Part-Time,Remote,Hybrid',
            'startdate' => 'required|date|after_or_equal:today',
            'enddate' => 'required|date|after:startdate',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = Auth::user();
        $employer = $user->employer;

        // Process arrays
        $requirements = $request->listOfRequirements ? array_filter(array_map('trim', explode("\n", $request->listOfRequirements))) : [];
        $contacts = $request->listOfContacts ? array_filter(array_map('trim', explode("\n", $request->listOfContacts))) : [];
        $requirements_pg = '{' . implode(',', array_map(fn($r) => '"' . str_replace(['"', '\\'], ['\\"', '\\\\'], $r) . '"', $requirements)) . '}';
        $contacts_pg = '{' . implode(',', array_map(fn($c) => '"' . str_replace(['"', '\\'], ['\\"', '\\\\'], $c) . '"', $contacts)) . '}';

        $job_offer = JobOffer::create([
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

        $jobMatchingService->notifyMatchingJobSeeker($job_offer);

        return redirect()->route('profile.show')->with('success', 'Job offer created successfully!');
    }

    public function edit($id) {
        $jobOffer = JobOffer::findOrFail($id);
        Gate::authorize('update', $jobOffer);

        return view('pages.job-offers.edit', compact('jobOffer'));
    }

    public function update(Request $request, $id) {
        $jobOffer = JobOffer::findOrFail($id);
        Gate::authorize('update', $jobOffer);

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
        ]);

        if ($validator->fails()) return redirect()->back()->withErrors($validator)->withInput();

        $requirements = $request->listOfRequirements ? array_filter(array_map('trim', explode("\n", $request->listOfRequirements))) : [];
        $contacts = $request->listOfContacts ? array_filter(array_map('trim', explode("\n", $request->listOfContacts))) : [];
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
            'jobofferstatus' => 'Pending',
            'isactive' => false
        ]);

        return redirect()->route('job-offers.show', $id)->with('success', 'Job offer updated successfully!');
    }

    public function destroy($id) {
        $jobOffer = JobOffer::findOrFail($id);
        Gate::authorize('delete', $jobOffer);

        DB::transaction(function () use ($jobOffer) {

            if (method_exists($jobOffer, 'favorites')) {
                $jobOffer->favorites()->detach();
            } else {
                DB::table('favorite')->where('idoffer', $jobOffer->idoffer)->delete();
            }

            DB::table('application')->where('idoffer', $jobOffer->idoffer)->delete();

            DB::table('report')->where('idoffer', $jobOffer->idoffer)->delete();

            $jobOffer->delete();
        });

        return redirect()->route('profile.show')->with('success', 'Job offer deleted successfully!');
    }

    public function close($id) {
        $jobOffer = JobOffer::findOrFail($id);
        Gate::authorize('close', $jobOffer);

        $jobOffer->update(['jobofferstatus' => 'Closed', 'isactive' => false]);

        return redirect()->back()->with('success', 'Job offer closed successfully!');
    }

    public function showApply($id) {
        $jobOffer = JobOffer::findOrFail($id);
        if (!$jobOffer->isactive || $jobOffer->jobofferstatus !== 'Approved') {
            abort(404, 'Job offer is not available for applications.');
        }
        if ($jobOffer->startdate > now()) {
            return redirect()->back()->with('error', 'This job offer has not started yet. Applications open on ' . $jobOffer->startdate->format('M d, Y'));
        }
        if ($jobOffer->enddate < now()) {
            return redirect()->back()->with('error', 'This job offer has closed. The application deadline was ' . $jobOffer->enddate->format('M d, Y'));
        }
        return view('pages.job-offers.apply', compact('jobOffer'));
    }
    public function favorites() {
        $favoritedOffers = Auth::user()->favorites()
            ->where('jobofferstatus', 'Approved')
            ->where('isactive', true)
            ->paginate(20);
        return view('pages.favorites', ['jobOffers' => $favoritedOffers]);
    }

    public function toggleFavorite($id) {
        $jobOffer = JobOffer::findOrFail($id);

        Gate::authorize('toggleFavorite', $jobOffer);

        $user = Auth::user();

        $user->favorites()->toggle($jobOffer->idoffer);

        return redirect()->back();
    }
}
