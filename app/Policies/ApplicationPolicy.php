<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Application;
use App\Models\JobOffer;

class ApplicationPolicy
{
    /**
     * Who can view the list of applications?
     * The Employer who owns said application
     */
    public function viewAny(User $user)
    {
        return $user->usertype === 'Employer';
    }

    public function view(User $user, Application $application)
    {
        return $user->id === $application->idjobseeker || 
               $user->id === $application->idemployer;
    }

    public function viewEmployer(User $user, Application $application)
    {
        return $user->usertype === 'Employer' && 
               $user->id === $application->idemployer;
    }
    /**
     * Who can CREATE an application?
     * 1. Must be a Job Seeker
     * 2. Must NOT have applied to this specific job before
     */
    public function create(User $user, JobOffer $jobOffer)
    {
        // 1. Only Job Seekers
        if ($user->usertype !== 'Job Seeker') {
            return false;
        }

        // 2. Check for Duplicate Application
        $alreadyApplied = Application::where('idjobseeker', $user->id)
                                     ->where('idoffer', $jobOffer->idoffer)
                                     ->exists();

        // Allow only if they haven't applied yet
        return !$alreadyApplied;
    }

    /**
     * Who can DELETE (withdraw) an application?
     * Only the Job Seeker who owns it
     */
    public function delete(User $user, Application $application)
    {
        return $user->usertype === 'Job Seeker' && 
               $user->id === $application->idjobseeker;
    }

    /**
     * Who can REVIEW (Accept/Reject/Schedule Interview)?
     * Only the Employer who owns the job offer attached to this application
     */
    public function update(User $user, Application $application)
    {
        return $user->usertype === 'Employer' && 
               $user->id === $application->idemployer;
    }
}