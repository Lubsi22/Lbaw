<?php

namespace App\Http\Controllers;

use App\Models\AppealUnblock;
use App\Models\Admin;
use App\Mail\NewAppealUnblock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AppealUnblockController extends Controller {
    public function create() {
        return view('appeal.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'email'   => 'required|email|max:255|exists:users,email',
            'message' => 'required|string|max:2000',
        ], [
            'email.exists' => 'No account is registered under this email.',
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();
        if ($user && $user->userstatus !== 'Blocked') {
            return back()->withInput()->withErrors(['email' => 'This account is not blocked.']);
        }

        $appeal = AppealUnblock::create([
            'email'      => $request->email,
            'message'    => $request->message,
            'status'     => 'pending',
            'created_at' => now(),
        ]);

        $adminEmails = Admin::pluck('email');

        if ($adminEmails->isNotEmpty()) {
            Mail::to($adminEmails)->send(new NewAppealUnblock($appeal));
        }

        return redirect()->back()->with(
            'success',
            'Your appeal has been submitted. Our team will now review it.'
        );
    }
}