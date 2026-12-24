<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    public function moderate(User $user): bool
    {
        return $user->can('moderate reports');
    }

    public function update(User $user, Report $report): bool
    {
        return $user->can('moderate reports');
    }
}
