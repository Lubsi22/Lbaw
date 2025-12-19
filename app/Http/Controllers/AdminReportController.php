<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Report;

class AdminReportController extends Controller {

    public function index(Request $request) {

        $this->authorize('viewAny', Report::class);

        $search = trim((string) $request->input('search', ''));
        $status = $request->input('status');
        $type   = $request->input('type');
        $userId = trim((string) $request->input('user_id', ''));
        $timestamp = $request->input('date');

        $validDate = false;
        if (!empty($timestamp) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $timestamp)) {
            $validDate = true;
        }

        $sql = "
            SELECT 
                r.idReport,
                r.title,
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
        $conditions = [];

        if ($search !== '') {
            $conditions[] = "(
                to_tsvector('english', 
                    COALESCE(r.title, '') || ' ' || 
                    COALESCE(u.name, '') || ' ' || 
                    COALESCE(j.title, '')
                ) @@ plainto_tsquery('english', ?)
                OR r.title ILIKE ?
                OR u.name ILIKE ?
                OR j.title ILIKE ?
                OR CAST(r.idReport AS TEXT) ILIKE ?
            )";
            $params[] = $search;
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        if ($status === 'handled') {
            $conditions[] = "r.idAdmin IS NOT NULL";
        } elseif ($status === 'pending') {
            $conditions[] = "r.idAdmin IS NULL";
        }

        if ($type === 'job_offer') {
            $conditions[] = "r.idOffer IS NOT NULL";
        } elseif ($type === 'profile') {
            $conditions[] = "r.idOffer IS NULL";
        }

        if ($userId !== '') {
            $conditions[] = "u.id = ?";
            $params[] = $userId;
        }

        if ($validDate) {
            $conditions[] = "r.timestamp::date = ?";
            $params[] = $timestamp;
        }

        if (count($conditions) > 0) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $sql .= " ORDER BY r.timestamp DESC";

        $reports = DB::select($sql, $params);

        return view('admin.reports.index', ['reports' => $reports]);
    }
}
