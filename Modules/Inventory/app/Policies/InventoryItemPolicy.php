<?php

namespace Modules\Inventory\App\Policies;

use Modules\TeamManagement\App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class InventoryItemPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view inventory');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage inventory');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('manage inventory');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('manage inventory');
    }
}
