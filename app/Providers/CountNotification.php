<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use App\Models\Notifications;

class CountNotification extends ServiceProvider{
    public function boot()
{
    View::composer('*', function ($view) {
        if (Auth::check()) {
            $unreadCount = Notifications::where('id', Auth::id())
                ->where('isread', false)
                ->count();

            $view->with('unreadNotificationsCount', $unreadCount);
        }
    });
}
}
