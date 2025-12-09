<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Notifications;


class NotificationsController extends Controller{


    public function show(){
        $user = Auth()->user()->id;
        $notifications = Notifications::where('id', $user)->where('isread', false)->orderBy('timestamp', 'desc')->get();

        return view('notifications.notifications',
        [
            'notifications' => $notifications
        ]
    );

    }

    public function markRead($id){
        $notification = Notifications::findOrFail($id);
        $notification->isread = true;
        $notification->save();

        return response()->json(['success' => true]);
    }

    public function detail($id){
        $notification = Notifications::findOrFail($id);
        // Ensure the notification belongs to the current user
        if ($notification->id != auth()->user()->id) {
            abort(403);
        }

        return view('notifications.detail', compact('notification'));
    }


}