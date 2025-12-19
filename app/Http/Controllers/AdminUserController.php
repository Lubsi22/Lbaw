<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AdminUserController extends Controller {
    public function index(Request $request) {
        $q = trim((string) $request->query('search', ''));

        $usersQuery = User::where('userstatus', '<>', 'Deleted');

        if ($q !== '') {
            $usersQuery->where(function ($qb) use ($q) {
                $tsQuery = $q;

                $qb->whereRaw(
                    "to_tsvector('english', coalesce(name,'') || ' ' || coalesce(email,'') || ' ' || coalesce(usertype::text,'') || ' ' || coalesce(userstatus::text,'')) @@ plainto_tsquery('english', ?)",
                    [$tsQuery]
                )
                    ->orWhere('name', 'ilike', "%{$q}%")
                    ->orWhere('email', 'ilike', "%{$q}%")
                    ->orWhere('usertype', 'ilike', "%{$q}%")
                    ->orWhere('userstatus', 'ilike', "%{$q}%");

                if (is_numeric($q)) {
                    $qb->orWhere('id', '=', (int)$q);
                }
            });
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
