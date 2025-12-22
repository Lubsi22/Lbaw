<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\JobOffer;

class FavoriteController extends Controller {

    public function index(Request $request) {
        $user = Auth::user();
        Gate::authorize('viewAny', JobOffer::class);

        $query = $user->favorites()
            ->where('jobofferstatus', 'Approved')
            ->where('isactive', true)
            ->with('employer.user');

        if ($request->filled('query')) {
            $q = trim($request->input('query'));

            $query->where(function ($qb) use ($q) {
                $qb->whereRaw(
                    "to_tsvector('english', coalesce(title,'') || ' ' || coalesce(description,'')) @@ plainto_tsquery('english', ?)",
                    [$q]
                )
                    ->orWhere('title', 'ilike', "%{$q}%")
                    ->orWhere('description', 'ilike', "%{$q}%")

                    ->orWhere('tag', 'ilike', "%{$q}%")

                    ->orWhere('schedule', 'ilike', "%{$q}%")

                    ->orWhereHas('employer.user', function ($u) use ($q) {
                        $u->where(function ($userQuery) use ($q) {
                            $userQuery->where('name', 'ilike', "%{$q}%")
                                ->orWhere('location', 'ilike', "%{$q}%");
                        });
                    });
            });
        }

        $favorites = $query->paginate(12)->withQueryString();

        return view('pages.favorites', compact('favorites'));
    }

    public function toggle($id) {
        $user = Auth::user();
        $jobOffer = JobOffer::findOrFail($id);
        Gate::authorize('toggleFavorite', $jobOffer);

        $user->favorites()->toggle($jobOffer->idoffer);
        return redirect()->back();
    }
}
