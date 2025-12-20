<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Admin;
use App\Models\Report;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReportPolicy
{
    use HandlesAuthorization;

    /**
     * Only Admins interact with reports
     */
    public function before($user, $ability)
    {
        if ($user instanceof Admin) {
            return true;
        }
    }

    public function viewAny($user)
    {
        return false;
    }

    public function view($user, Report $report)
    {
        return false;
    }

    public function create($user)
    {
        return false;
    }

    public function update($user, Report $report)
    {
        return false;
    }

    public function delete($user, Report $report)
    {
        return false;
    }
}