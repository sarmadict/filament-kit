<?php

namespace Sarmadict\FilamentKit\Authorization;

use Illuminate\Support\ServiceProvider;

class AclServiceProvider extends ServiceProvider
{
    public function boot(PermissionRegistrar $permissionRegistrar): void
    {
        $permissionRegistrar->registerPermissions();
    }
}
