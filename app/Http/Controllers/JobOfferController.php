<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOffer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class JobOfferController extends Controller
{
    public function create()
    {
        return view('pages.job-offers.create');
    }

    public function index()
    {
        $cards = JobOffer::where('isactive', true)
            ->with('employer.user')
            ->orderBy('startdate', 'desc')
            ->get();

        return view('pages.cards', compact('cards'));
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('query', ''));

        $cardsQuery = JobOffer::with('employer.user')
            ->where('isactive', true);

        if ($q !== '') {
            $cardsQuery->where(function ($qb) use ($q) {
                $qb->whereRaw(
                    "job_offer_weighted_tsvector(coalesce(title,''), coalesce(tag,''), coalesce(details,''), coalesce(description,''), coalesce(companycontext,''), coalesce(listofrequirements,ARRAY[]::text[]), coalesce(listofcontacts,ARRAY[]::text[])) @@ plainto_tsquery('english', ?)",
                    [$q]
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

        $cards = $cardsQuery->orderBy('startdate', 'desc')->get();

        return view('pages.cards', compact('cards'));
    }

    public function store(Request $request)
    {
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
            'startDate' => 'required|date',
            'endDate' => 'required|date|after:startDate',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = Auth::user();
        if ($user->usertype !== 'Employer') {
            abort(403, 'Unauthorized');
        }

        $employer = $user->employer;

        // Process textarea input into arrays
        $requirements = $request->listOfRequirements 
            ? array_filter(array_map('trim', explode("\n", $request->listOfRequirements))) 
            : [];
            
        $contacts = $request->listOfContacts 
            ? array_filter(array_map('trim', explode("\n", $request->listOfContacts))) 
            : [];

        JobOffer::create([
            'tag' => $request->tag,
            'title' => $request->title,
            'details' => $request->details,
            'companycontext' => $request->companyContext,
            'description' => $request->description,
            'listofrequirements' => $requirements,
            'listofcontacts' => $contacts,    
            'salary' => $request->salary,
            'schedule' => $request->schedule,
            'startdate' => $request->startdate,
            'enddate' => $request->enddate,
            'isactive' => true,
            'idemployer' => $employer->idemployer,
        ]);

        return redirect()->route('profile.show')->with('success', 'Job offer created successfully!');
    }

    public function show($id)
    {
        $job_offer = JobOffer::findOrFail($id);
        return view('pages.job-offers.show', compact('job_offer'));
    }

    public function showApply($id)
    {
        $jobOffer = JobOffer::findOrFail($id);
        return view('pages.job-offers.apply', compact('jobOffer'));
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if ($user->usertype !== 'Employer') {
            abort(403, 'Unauthorized');
        }

        $employer = $user->employer;
        $jobOffer = JobOffer::findOrFail($id);

        if ($jobOffer->idemployer !== $employer->idemployer) {
            abort(403, 'Unauthorized');
        }

        $jobOffer->delete();

        return redirect()->route('profile.show')->with('success', 'Job offer deleted successfully!');
    }
}