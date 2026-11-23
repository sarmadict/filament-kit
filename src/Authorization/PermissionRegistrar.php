<?php

namespace Sarmadict\FilamentKit\Authorization;

use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Contracts\Auth\Authenticatable;

class PermissionRegistrar
{
    public function __construct(
        protected Gate $gate,
    ) {}

    public function registerPermissions(): void
    {
        $this->gate->before(function (Authenticatable $user, string $ability): ?bool {
            if (! $user instanceof PermissionActor) {
                return null;
            }

            return $user->hasPermissionTo($ability);
        });
    }
}
