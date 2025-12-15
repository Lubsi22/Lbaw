<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Employer;
use App\Models\User;

class InfoController extends Controller {
    public function showInfo() {
        $topCompanies = User::join('employer', 'users.id', '=', 'employer.idemployer')
                            ->orderBy('employer.activejoboffers', 'desc')
                            ->take(5)
                            ->select('users.*', 'employer.activejoboffers')
                            ->get();

        return view('pages.info', compact('topCompanies'));
    }
}
