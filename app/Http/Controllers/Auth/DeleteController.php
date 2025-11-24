<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeleteController extends Controller
{

    public function delete(Request $request)
    {
        // Log out the authenticated user.
        $user = Auth::user();

        Auth::logout();

        $user->update(['userstatus' => 'Deleted']);

        // Invalidate the current session to prevent session fixation or reuse.
        $request->session()->invalidate();

        // Regenerate the CSRF token for added security.
        $request->session()->regenerateToken();

        // Redirect to login route with a success flash message.
        return redirect()->route('login')
            ->withSuccess('You have been deleted!');
    }
}