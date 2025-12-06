<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Notifications;


class NotificationsController extends Controller{


    public function show(){
        $user = Auth()->user()->id;
        $notifications = Notifications::where('id', $user) -> orderBy('timestamp', 'desc')->get();

        return view('notifications.notifications',
        [
            'notifications' => $notifications
        ]
    );

    }


}