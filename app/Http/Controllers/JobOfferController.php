<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOffer; 

class JobOfferController extends Controller
{
    public function index()
    {
        $cards = JobOffer::all();
        return view('pages.cards', compact('cards'));
    }
}