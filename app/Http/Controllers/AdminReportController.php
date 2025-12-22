<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use Carbon\Carbon;     
use Illuminate\Support\Facades\Log;

class AdminReportController extends Controller 
{
    public function index(Request $request) 
    {
        $q = trim((string) $request->query('search', ''));
        $status = $request->query('status');
        $type = $request->query('type');
        $userId = trim((string) $request->query('user_id', ''));
        $date = $request->query('timestamp');

        $query = Report::with(['user', 'jobOffer.employer', 'admin']);

        if ($q !== '') {
            $query->where(function ($qb) use ($q) {
                $qb->whereRaw(
                    "to_tsvector('english', coalesce(title,'')) @@ plainto_tsquery('english', ?)",
                    [$q]
                )
                ->orWhere('title', 'ilike', "%{$q}%")
                ->orWhereHas('user', function ($u) use ($q) {
                    $u->where('name', 'ilike', "%{$q}%");
                })
                ->orWhereHas('jobOffer', function ($j) use ($q) {
                    $j->where('title', 'ilike', "%{$q}%");
                });

                if (is_numeric($q)) {
                    $qb->orWhere('idreport', '=', (int)$q)
                       ->orWhere('idoffer', '=', (int)$q);
                }
            });
        }

        if ($status === 'handled') {
            $query->whereNotNull('idadmin');
        } elseif ($status === 'pending') {
            $query->whereNull('idadmin');
        }

        if ($type === 'job_offer') {
            $query->whereNotNull('idoffer');
        } elseif ($type === 'profile') {
            $query->whereNull('idoffer');
        }

        if ($userId !== '') {
            $query->where(function($qb) use ($userId) {
                $qb->where('id', $userId) 
                  ->orWhereHas('jobOffer', function($j) use ($userId) {
                      $j->where('idemployer', $userId); 
                  });
            });
        }

        $date = $request->query('timestamp');

        if (!empty($date)) {
            try {
                $parsedDate = Carbon::parse($date)->toDateString();
                $query->whereDate('timestamp', $parsedDate);
            } catch (\Exception $e) {
                \Log::error("Error: " . $e->getMessage());
            }
        }

        $reports = $query->orderByRaw("
            CASE 
                WHEN idadmin IS NULL THEN 1  
                ELSE 2
            END ASC
        ")
        ->orderBy('timestamp', 'asc')->get();

        return view('admin.reports.index', compact('reports'));
    }
}