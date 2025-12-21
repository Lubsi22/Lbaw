<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminUserController extends Controller {
    public function index(Request $request) {
        $q = trim((string) $request->query('search', ''));
        $status = $request->query('userstatus');
        $type = $request->query('usertype'); 
        $userId = $request->query('user_id');

        $usersQuery = User::query();

        if ($q !== '') {
            $usersQuery->where(function ($qb) use ($q) {
                $qb->whereRaw(
                    "to_tsvector('english', coalesce(name,'') || ' ' || coalesce(email,'')) @@ plainto_tsquery('english', ?)",
                    [$q]
                )
                ->orWhere('name', 'ilike', "%{$q}%")
                ->orWhere('email', 'ilike', "%{$q}%");

                if (is_numeric($q)) {
                    $qb->orWhere('id', '=', (int)$q);
                }
            });
        }

        if (!empty($status)) {
            $usersQuery->where('userstatus', ucfirst(strtolower($status)));
        }

        if ($type === 'job_seeker') {
            $usersQuery->where('usertype', 'Job Seeker');
        } elseif ($type === 'employer') {
            $usersQuery->where('usertype', 'Employer');
        } 
        
        if (!empty($userId)) {
            $usersQuery->where('id', (int)$userId);
        }

        $users = $usersQuery->orderByRaw("
            CASE userstatus
                WHEN 'Active' THEN 1
                WHEN 'Blocked' THEN 2
                WHEN 'Deleted' THEN 3
                ELSE 4
            END ASC
        ")
        ->orderBy('id', 'asc')
        ->get();

        return view('admin.users.index', ['users' => $users]);
    }
}