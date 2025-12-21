<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOffer;
use Carbon\Carbon;     
use Illuminate\Support\Facades\Log;

class AdminJobController extends Controller {
    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request) {
        $q = trim((string) $request->query('search', ''));
        $status = $request->query('jobofferstatus');
        $userId = trim((string) $request->query('user_id', ''));
        $date = $request->query('enddate');

        $query = JobOffer::with('employer.user');
        
        if ($request->has('status')) {
        $status = $request->get('status');
        
            switch ($status) {
                case 'active':
                    $query->where('jobofferstatus', 'Approved')
                        ->where('isactive', true)
                        ->where('enddate', '>=', now());
                    break;
                case 'pending':
                    $query->where('jobofferstatus', 'Pending');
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
                default:
                    $query->where('jobofferstatus', ucfirst($status));
                    break;
            }
        }

        if ($q !== '') {
            $query->where(function ($qb) use ($q) {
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

        if (!empty($status)) {
            if ($status === 'active') {
                $query->where('jobofferstatus', 'Approved')
                    ->where('isactive', true); 
            } else {
                $query->where('jobofferstatus', ucfirst($status));
            }
        }

        if ($userId !== '') {
            $query->where('idoffer', $userId);
        }

        $endDateInput = $request->query('enddate'); 

        if (!empty($endDateInput)) {
            try {
                $parsedDate = Carbon::parse($endDateInput)->format('Y-m-d');
                $query->whereDate('enddate', $parsedDate);
            } catch (\Exception $e) {
                \Log::error("Error: " . $e->getMessage());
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


        return view('admin.jobs.index', ['jobs' => $jobs]);
    }
}
