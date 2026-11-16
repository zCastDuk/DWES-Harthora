<?php

namespace App\Policies;

use App\Models\Feature;
use App\Models\User;

class FeaturePolicy
{
    public function viewAny(User $user) : bool
    {
        return $user->isManager();
    }

    public function create(User $user) : bool
    {
        return $user->isManager();
    }

    public function update(User $user, Feature $feature) : bool
    {
        return $user->isManager();
    }

    public function deletey(User $user,  Feature $feature) : bool
    {
        return $user->isManager() && !$feature->properties()->exists();
    }

}
