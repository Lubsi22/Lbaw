<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOffer; 

class JobOfferController extends Controller
{
    public function index()
    {
        // Fetch active job offers from the database and eager-load employer->user
        $cards = JobOffer::where('isActive', true)
            ->with('employer.user')
            ->orderBy('startDate', 'desc')
            ->get();

        return view('pages.cards', compact('cards'));
    }
}