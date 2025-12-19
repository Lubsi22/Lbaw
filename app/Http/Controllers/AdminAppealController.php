<?php

namespace App\Http\Controllers;

use App\Models\AppealUnblock;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminAppealController extends Controller {
    public function index() {
        $appeals = AppealUnblock::orderBy('created_at', 'desc')->get();
        return view('admin.appeals.index', compact('appeals'));
    }

    public function show($id) {
        $appeal = AppealUnblock::findOrFail($id);
        return view('admin.appeals.show', compact('appeal'));
    }

    public function accept($id) {
        $appeal = AppealUnblock::findOrFail($id);

        if ($appeal->status !== 'pending') return back();

        $appeal->update([
            'status'      => 'accepted',
            'resolved_at' => now(),
            'idAdmin'     => Auth::id(),
        ]);

        $cleaned_email = strtolower(trim($appeal->email));
        $user = User::whereRaw('LOWER(email) = ?', [$cleaned_email])->first();
        if ($user) {
            User::activateUser($user->id);
        }

        return redirect()->route('admin.appeals.index')
            ->with('success', 'User unblocked successfully.');
    }

    public function reject($id) {
        $appeal = AppealUnblock::findOrFail($id);

        if ($appeal->status !== 'pending') return back();

        $appeal->update([
            'status'      => 'rejected',
            'resolved_at' => now(),
            'idAdmin'     => Auth::id(),
        ]);

        return redirect()->route('admin.appeals.index')
            ->with('success', 'Appeal rejected.');
    }
}
