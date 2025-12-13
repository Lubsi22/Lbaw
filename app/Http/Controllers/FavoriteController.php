<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class FavoriteController extends Controller
{
    public function toggle($id)
    {
        Auth::user()->favorites()->toggle($id);
        return response()->json(['status' => 'success']);
    }
}