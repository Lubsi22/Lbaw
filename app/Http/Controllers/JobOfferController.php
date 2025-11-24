<?php

namespace App\Http\Controllers;

use App\Models\Job_Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class JobOfferController extends Controller
{
    public function create()
    {
        return view('pages.job-offers.create');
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

        // Process arrays
        $requirements = $request->listOfRequirements ? array_filter(array_map('trim', explode("\n", $request->listOfRequirements))) : [];
        $contacts = $request->listOfContacts ? array_filter(array_map('trim', explode("\n", $request->listOfContacts))) : [];

        // Convert to PostgreSQL array format
        $requirements_pg = '{' . implode(',', array_map(fn($r) => '"' . str_replace(['"', '\\'], ['\\"', '\\\\'], $r) . '"', $requirements)) . '}';
        $contacts_pg = '{' . implode(',', array_map(fn($c) => '"' . str_replace(['"', '\\'], ['\\"', '\\\\'], $c) . '"', $contacts)) . '}';

        Job_Offer::create([
            'tag' => $request->tag,
            'title' => $request->title,
            'details' => $request->details,
            'companycontext' => $request->companyContext,
            'description' => $request->description,
            'listofrequirements' => $requirements_pg,
            'listofcontacts' => $contacts_pg,
            'salary' => $request->salary,
            'schedule' => $request->schedule,
            'startdate' => $request->startDate,
            'enddate' => $request->endDate,
            'isactive' => true,
            'idemployer' => $employer->idemployer,
        ]);

        return redirect()->route('profile.show')->with('success', 'Job offer created successfully!');
    }

    public function show($id)
    {
        $job_offer = Job_Offer::findOrFail($id);
        return view('pages.job-offers.show', compact('job_offer'));
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if ($user->usertype !== 'Employer') {
            abort(403, 'Unauthorized');
        }

        $employer = $user->employer;
        $jobOffer = Job_Offer::findOrFail($id);

        if ($jobOffer->idemployer !== $employer->idemployer) {
            abort(403, 'Unauthorized');
        }

        $jobOffer->delete();

        return redirect()->route('profile.show')->with('success', 'Job offer deleted successfully!');
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->usertype !== 'Employer') {
            abort(403, 'Unauthorized');
        }

        $employer = $user->employer;
        $jobOffer = Job_Offer::findOrFail($id);

        if ($jobOffer->idemployer !== $employer->idemployer) {
            abort(403, 'Unauthorized');
        }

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
            'startdate' => $request->startDate,
            'enddate' => $request->endDate,
        ]);

        return redirect()->route('job-offers.show', $id)->with('success', 'Job offer updated successfully!');
    }
}
