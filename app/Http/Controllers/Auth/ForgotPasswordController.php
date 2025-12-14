<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\User;
use App\Models\PasswordResetToken;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordResetMail;                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 
class ForgotPasswordController extends Controller
{
    public function showRequestForm()
    {
        return view('auth.email');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
                                                                                                     
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('status', 'If that email exists, a reset link was sent.');
        }

        $token = Str::random(60);

        PasswordResetToken::updateOrCreate(
            ['email' => $user->email],
            ['token' => $token, 'created_at' => Carbon::now()]
        );

        Mail::to($user->email)->send(new PasswordResetMail($token, $user->email));

        return back()->with('status', 'A reset link has been sent to your email.');
    }
}
