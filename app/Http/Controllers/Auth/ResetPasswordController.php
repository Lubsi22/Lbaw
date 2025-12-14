<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PasswordResetToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ResetPasswordController extends Controller
{
    public function showResetForm(Request $request, $token)
    {
        return view('auth.reset', [
            'token' => $token,
            'email' => $request->email
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
        ]);

        $tokenData = PasswordResetToken::where('email', $request->email)->first();

        if (!$tokenData || $tokenData->token !== $request->token) {
            return back()->withErrors(['email' => 'Invalid reset link.']);
        }

        if (Carbon::parse($tokenData->created_at)->addMinutes(60)->isPast()) {
            return back()->withErrors(['email' => 'Reset link expired.']);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) return back()->withErrors(['email' => 'User not found.']);

        $user->password = Hash::make($request->password);
        $user->save();

        PasswordResetToken::where('email', $user->email)->delete();

        return redirect()->route('login')->with('status', 'Password reset successfully.');
    }
}