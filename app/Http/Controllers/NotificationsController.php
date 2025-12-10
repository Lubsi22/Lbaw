<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Notifications;


class NotificationsController extends Controller{


    public function show(){
        $user = Auth()->user()->id;
        $notifications = Notifications::where('id', $user)->orderBy('timestamp', 'desc')->get();

        return view('notifications.notifications',
        [
            'notifications' => $notifications
        ]
    );

    }

    public function markRead($id){
        $notification = Notifications::findOrFail($id);
        if ($notification->id != auth()->id()) {
            return response()->json(['success' => false], 403);
        }
        if (!$notification->isread) {
            $notification->isread = true;
            $notification->save();
        }

        return response()->json(['success' => true, 'isread' => $notification->isread]);
    }

    public function destroy($id){
        $notification = Notifications::findOrFail($id);
        if ($notification->id != auth()->id()) {
            return response()->json(['success' => false], 403);
        }
        $notification->delete();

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