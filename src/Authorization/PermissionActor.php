<?php

namespace Sarmadict\FilamentKit\Authorization;

use Illuminate\Contracts\Auth\Authenticatable;

interface PermissionActor extends Authenticatable
{
    public function hasPermissionTo(string $ability): ?bool;
}
