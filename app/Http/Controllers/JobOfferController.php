<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOffer; 

class JobOfferController extends Controller
{
    public function index()
    {
        $cards = JobOffer::where('isActive', true)
            ->with('employer.user')
            ->orderBy('startDate', 'desc')
            ->get();

        return view('pages.cards', compact('cards'));
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('query', ''));

        $cardsQuery = JobOffer::with('employer.user')
            ->where('isActive', true);

        if ($q !== '') {
            $cardsQuery->where(function ($qb) use ($q) {
                $tsQuery = $q;

                $qb->whereRaw(
                    "to_tsvector('english', coalesce(title,'') || ' ' || coalesce(description,'')) @@ plainto_tsquery('english', ?)",
                    [$tsQuery]
                )
                ->orWhere('title', 'ilike', "%{$q}%")
                ->orWhere('description', 'ilike', "%{$q}%")
                ->orWhereHas('employer.user', function ($u) use ($q) {
                    $u->whereRaw("to_tsvector('english', coalesce(name,'')) @@ plainto_tsquery('english', ?)", [$q])
                        ->orWhere('name', 'ilike', "%{$q}%")
                        ->orWhere('name', '=', $q);
                });
            });
        }

        $cards = $cardsQuery->orderBy('startDate', 'desc')->get();

        return view('pages.cards', compact('cards'));
    }

}