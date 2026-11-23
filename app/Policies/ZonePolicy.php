<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\Sale;
use App\Models\User;
use App\Models\Visit;
use App\Models\Zone;

class ZonePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isManager();
    }

    public function create(User $user): bool
    {
        return $user->isManager();
    }

    public function update(User $user, Zone $zone): bool
    {
        return $user->isManager()
            && !$zone->properties()->exists();
    }

    public function delete(User $user, Zone $zone): bool
    {
        return $user->isManager()
            && !$zone->properties()->existS();
    }
}
