<?php

namespace App\Policies;

use App\Models\User;
use App\Models\JobOffer;

class JobOfferPolicy {
    /**
     * Admin Override
     * Todo: mudar isto pq o admin n é um tipo de user
     */
    public function before(User $user, $ability) {
        if ($user->usertype === 'Admin') {
            return true;
        }
    }

    /**
     * Any user can view Available Job Offers
     */
    public function viewAny(?User $user) {
        return true;
    }

    /**
     * Determine whether the user can view a SPECIFIC job offer
     * 1. If Active & Approved -> Everyone can view
     * 2. If Draft/Pending/Closed -> Only the Owner (Employer) can view
     */
    public function view(?User $user, JobOffer $jobOffer) {
        // Publicly visible
        if ($jobOffer->isactive && $jobOffer->jobofferstatus === 'Approved') {
            return true;
        }

        // If hidden, only allow the Owner
        if (!$user) {
            return false;
        }

        return $user->usertype === 'Employer' &&
            $user->id === $jobOffer->idemployer;
    }

    /**
     * Only Employers can create job offers
     */
    public function create(User $user) {
        return $user->usertype === 'Employer';
    }

    /**
     * Only the Employer can update their job offer
     */
    public function update(User $user, JobOffer $jobOffer) {
        return $user->usertype === 'Employer' &&
            $user->id === $jobOffer->idemployer;
    }

    /**
     * Only the Employer can delete their job offer
     */
    public function delete(User $user, JobOffer $jobOffer) {
        return $user->usertype === 'Employer' &&
            $user->id === $jobOffer->idemployer;
    }

    /**
     * Only the Employer can close their own job offer
     */
    public function close(User $user, JobOffer $jobOffer) {
        return $user->usertype === 'Employer' &&
            $user->id === $jobOffer->idemployer;
    }

    /**
     * Only Job Seekers can favorite job offers
     */
    public function toggleFavorite(User $user, JobOffer $jobOffer) {
        return $user->usertype === 'Job Seeker';
    }
}
