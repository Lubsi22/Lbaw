<?php

namespace App\Policies;

use App\Models\Notifications;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class NotificationsPolicy
{
    /**
     * Any authenticated user can access the "list" page (filtered by their ID in controller)
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view a specific notification
     */
    public function view(User $user, Notifications $notification): bool
    {
        return $user->id === $notification->id;
    }

    /**
     * Determine whether the user can mark the notification as read
     */
    public function update(User $user, Notifications $notification): bool
    {
        return $user->id === $notification->id;
    }

    /**
     * Determine whether the user can delete the notification
     */
    public function delete(User $user, Notifications $notification): bool
    {
        return $user->id === $notification->id;
    }
}