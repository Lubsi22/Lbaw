<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOffer;

class AdminJobController extends Controller {
    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request) {
        $q = trim((string) $request->query('search', ''));

        $jobsQuery = JobOffer::with('employer.user')
            ->where('isactive', true)
            ->where('enddate', '>', now());

        if ($q !== '') {
            $jobsQuery->where(function ($qb) use ($q) {
                $tsQuery = $q;

                $qb->whereRaw(
                    "to_tsvector('english', coalesce(title,'') || ' ' || coalesce(description,'') || ' ' || coalesce(tag,'') || ' ' || coalesce(schedule::text,'')) @@ plainto_tsquery('english', ?)",
                    [$tsQuery]
                )
                    ->orWhere('title', 'ilike', "%{$q}%")
                    ->orWhere('description', 'ilike', "%{$q}%")
                    ->orWhereHas('employer.user', function ($u) use ($q) {
                        $u->where('name', 'ilike', "%{$q}%");
                    });

                if (is_numeric($q)) {
                    $qb->orWhere('idoffer', '=', (int)$q);
                }
            });
        }

        $jobs = $jobsQuery->orderBy('idoffer', 'desc')->get();

        return view('admin.jobs.index', ['jobs' => $jobs]);
    }
}
