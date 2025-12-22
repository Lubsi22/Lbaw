<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Admin;
use App\Models\JobOffer;
use Illuminate\Support\Facades\Session;
use Illuminate\Auth\Access\HandlesAuthorization;

class JobOfferPolicy {
    use HandlesAuthorization;

    // Allow Admins to bypass everything
    public function before($user, $ability) {
        if (Session::get('admin_logged_in') === true) {
            return true;
        }
    }

    /**
     * View Available Job Offers List
     * Guests and Candidates can view. Employers CANNOT view.
     */
    public function viewAny(?User $user) {
        // 1. Guests (not logged in) can view the list
        if ($user === null) {
            return true;
        }

        // 2. Employers cannot view the general job list
        if ($user->usertype === 'Employer') {
            return false;
        }

        // 3. Candidates can view the list
        return true;
    }

    /**
     * View a SPECIFIC job offer
     */
    public function view(?User $user, JobOffer $jobOffer) {
        // 1. The Owner (Employer) can ALWAYS view their own job offer (regardless of status)
        if ($user instanceof User && $user->id === $jobOffer->idemployer) {
            return true;
        }

        // 2. Other Employers CANNOT view this job offer (even if it is public)
        if ($user instanceof User && $user->usertype === 'Employer') {
            return false;
        }

        // 3. Guests and Candidates can view ONLY if Active & Approved
        return $jobOffer->isactive && $jobOffer->jobofferstatus === 'Approved';
    }

    /**
     * Create: Only Employers
     */
    public function create(User $user) {
        return $user->usertype === 'Employer';
    }

    /**
     * Update: Only Owner
     */
    public function update(User $user, JobOffer $jobOffer) {
        return $user->usertype === 'Employer' &&
            $user->id === $jobOffer->idemployer;
    }

    /**
     * Close: Only Owner
     */
    public function close(User $user, JobOffer $jobOffer) {
        return $user->usertype === 'Employer' &&
            $user->id === $jobOffer->idemployer;
    }

    /**
     * Delete: Only Owner
     */
    public function delete(User $user, JobOffer $jobOffer) {
        return $user->usertype === 'Employer' &&
            $user->id === $jobOffer->idemployer;
    }

    /**
     * Custom Permission: Approve/Reject Status
     * Only Admins can do this (handled by 'before' method).
     */
    public function updateStatus(User $user, JobOffer $jobOffer) {
        return false;
    }

    /**
     * Job Seekers can add to favorites
     */
    public function toggleFavorite(User $user, JobOffer $jobOffer) {
        return $user->usertype === 'Job Seeker' &&
            $jobOffer->isactive &&
            $jobOffer->jobofferstatus === 'Approved';
    }
}
