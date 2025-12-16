<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\AppealUnblock;
use App\Mail\NewAppealUnblock;
use Illuminate\Support\Facades\Mail;
use App\Models\Admin;

class AppealUnblockController extends Controller
{
    public function create()
    {
        return view('appeal.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email'   => 'required|email|max:255',
            'message' => 'required|string|max:2000',
        ]);

        AppealUnblock::create([
            'email'      => $request->email,
            'message'    => $request->message,
            'created_at' => now(),
        ]);

        $pdo = DB::connection()->getPdo();

        $adminModel = new Admin($pdo);
        $adminEmails = $adminModel->getAllAdminEmails();

        if (!empty($adminEmails)) {
            Mail::to($adminEmails)->send(new NewAppealUnblock());
        }

        return redirect()->back()->with(
            'success',
            'Your appeal has been submitted. Our team will review it.'
        );
    }
}
