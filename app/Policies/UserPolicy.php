<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy {
    public function before($user, $ability) {
        if ($user instanceof \App\Models\Admin) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model
     * usually, logged-in users can view other profiles (Employer viewing JobSeeker)
     */
    public function view(User $user, User $model) {
        // Only allow viewing if the target user is active
        // OR if the user is viewing their own profile
        return $model->userstatus === 'Active' || $user->id === $model->id;
    }

    /**
     * Determine whether the user can update the model
     * Users can only edit their OWN profile
     */
    public function update(User $user, User $model) {
        return $user->id === $model->id;
    }

    /**
     * Determine whether the user can delete the model
     * Users can only delete their OWN account
     */
    public function delete($user, User $model) {
        return $user->id === $model->id;
    }

    /**
     * Determine whether the user can see the "Admin Dashboard" or list of users
     * Since we have the 'before' method handling Admins, we just return false here
     * for everyone else
     */
    public function viewAny(User $user) {
        return false; // Only Admins (caught by 'before') can do this
    }
}
