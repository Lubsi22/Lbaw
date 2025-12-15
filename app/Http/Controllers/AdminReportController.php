<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReportController extends Controller {
    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request) {
        $q = trim((string) $request->query('search', ''));

        $query = "
            SELECT 
                r.idReport,
                r.comment,
                r.timestamp,
                r.idAdmin,
                u.id as user_id,
                u.name as user_name,
                u.userType,
                u.userStatus,
                j.title as job_title,
                j.idOffer
            FROM lbaw2524.report r
            LEFT JOIN lbaw2524.job_offer j ON r.idOffer = j.idOffer
            LEFT JOIN lbaw2524.users u ON u.id = COALESCE(r.id, j.idEmployer)
        ";

        $params = [];

        if ($q !== '') {
            $tsQuery = $q;
            $query .= " WHERE to_tsvector('english', coalesce(r.comment,'') || ' ' || coalesce(u.name,'') || ' ' || coalesce(j.title,'')) @@ plainto_tsquery('english', ?)";
            $params[] = $tsQuery;
        }

        $query .= " ORDER BY r.timestamp DESC";

        $reports = DB::select($query, $params);

        return view('admin.reports.index', ['reports' => $reports]);
    }
}
