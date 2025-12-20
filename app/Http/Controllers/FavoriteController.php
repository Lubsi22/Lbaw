<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class FavoriteController extends Controller {
    public function toggle($id) {
        $user = Auth::user();

        // 1. Check if user is a Job Seeker
        if ($user->usertype !== 'Job Seeker') {
            return redirect()->back()->with('error', 'Employers cannot favorite jobs.');
        }

        // 2. Toggle the favorite
        $user->favorites()->toggle($id);

        // 3. Reload the page so the heart icon updates (Red/Empty)
        return redirect()->back();
    }
}
