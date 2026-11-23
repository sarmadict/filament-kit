<?php

namespace Sarmadict\FilamentKit\Authorization\Concerns;

trait CanAuthorize
{
    public function hasPermissionTo(string $ability): ?bool
    {
        foreach ($this->roles as $role) {
            if ($role->hasPermissionTo($ability)) {
                return true;
            }
        }

        // Returning null is intentional: Gate::before() must allow Laravel
        // to continue to the registered policy when no exact Gate ability matches.
        return null;
    }
}
