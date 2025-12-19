<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Admin;
use App\Models\JobOffer;
use Illuminate\Auth\Access\HandlesAuthorization;

class JobOfferPolicy {
    use HandlesAuthorization;


    public function before($user, $ability) {
        if ($user instanceof Admin) {
            return true;
        }
    }

    /**
     * View Available Job Offers
     */
    public function viewAny($user) {
        return true;
    }

    /**
     * View a SPECIFIC job offer
     */
    public function view($user, JobOffer $jobOffer) {
        // 1. If Active & Approved -> Everyone can view
        if ($jobOffer->isactive && $jobOffer->jobofferstatus === 'Approved') {
            return true;
        }

        // 2. If user is not logged in, they can't see hidden jobs
        if (!$user) {
            return false;
        }

        // 3. Only the Owner (Employer) can view hidden jobs
        // (Admins are already handled by 'before')
        return $user instanceof User && 
               $user->usertype === 'Employer' &&
               $user->id === $jobOffer->idemployer;
    }

    /**
     * Create: Only Employers
     */
    public function create($user) {
        return $user instanceof User && $user->usertype === 'Employer';
    }

    /**
     * Update: Only Owner
     */
    public function update($user, JobOffer $jobOffer) {
        return $user instanceof User && 
               $user->usertype === 'Employer' &&
               $user->id === $jobOffer->idemployer;
    }

    /**
     * Delete: Only Owner
     */
    public function delete($user, JobOffer $jobOffer) {
        return $user instanceof User && 
               $user->usertype === 'Employer' &&
               $user->id === $jobOffer->idemployer;
    }

    /**
     * Custom Permission: Approve/Reject Status
     * Only Admins can do this.
     */
    public function updateStatus($user, JobOffer $jobOffer) {
        return false; 
    }
}