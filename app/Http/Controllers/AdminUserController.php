<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AdminUserController extends Controller {
    public function index(Request $request) {
        $q = trim((string) $request->query('search', ''));
        $status = $request->query('userstatus');
        $type = $request->query('usertype'); 
        $userId = trim((string) $request->query('user_id', ''));

        $usersQuery = User::where('userstatus', '<>', 'Deleted');

        if ($q !== '') {
            $usersQuery->where(function ($qb) use ($q) {
                $qb->whereRaw(
                    "to_tsvector('english', coalesce(name,'') || ' ' || coalesce(email,'') || ' ' || coalesce(usertype::text,'') || ' ' || coalesce(userstatus::text,'')) @@ plainto_tsquery('english', ?)",
                    [$q]
                )
                ->orWhere('name', 'ilike', "%{$q}%")
                ->orWhere('email', 'ilike', "%{$q}%");

                if (is_numeric($q)) {
                    $qb->orWhere('id', '=', (int)$q);
                }
            });
        }

        if ($status === 'active') {
            $usersQuery->where('userstatus', 'Active');
        } elseif ($status === 'blocked') {
            $usersQuery->where('userstatus', 'Blocked');
        }

        if ($type === 'job_seeker') {
            $usersQuery->where('usertype', 'Job Seeker');
        } elseif ($type === 'employer') {
            $usersQuery->where('usertype', 'Employer');
        } 
        
        if ($userId !== '') {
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