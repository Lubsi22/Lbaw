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
     */
    public function viewAny(?User $user) {
        return true;
    }

    /**
     * View a SPECIFIC job offer
     */
    public function view(?User $user, JobOffer $jobOffer) {
        // 1. If Active & Approved -> Everyone (including guests) can view
        if ($jobOffer->isactive && $jobOffer->jobofferstatus === 'Approved') {
            return true;
        }

        // 2. If the job is NOT public, guests cannot see it
        if ($user === null) {
            return false;
        }

        // 3. Only the Owner (Employer) can view their own hidden/pending jobs
        return $user instanceof User && 
               $user->usertype === 'Employer' &&
               $user->id === $jobOffer->idemployer;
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
}