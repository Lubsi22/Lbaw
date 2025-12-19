<?php

namespace App\Http\Controllers;

use App\Models\AppealUnblock;
use App\Models\Admin;
use App\Mail\NewAppealUnblock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AppealUnblockController extends Controller
{
    public function create()
    {
        return view('appeal.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email'   => 'required|email|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $appeal = AppealUnblock::create(array_merge($validated, [
            'created_at' => now(),
            'status' => 'pending', 
        ]));

        $adminEmails = Admin::pluck('email');

        if ($adminEmails->isNotEmpty()) {
            Mail::to($adminEmails)->send(new NewAppealUnblock($appeal));
        }

        return redirect()->back()->with(
            'success',
            'Your appeal has been submitted. Our team will review it.'
        );
    }
}