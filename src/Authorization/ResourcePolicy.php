<?php

namespace Sarmadict\FilamentKit\Authorization;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

abstract class ResourcePolicy
{
    protected string $permissionPrefix;

    public function viewAny(Authenticatable $user): bool
    {
        return $this->allows($user, 'view-any');
    }

    public function view(Authenticatable $user, Model $record): bool
    {
        return $this->allows($user, 'view');
    }

    public function create(Authenticatable $user): bool
    {
        return $this->allows($user, 'create');
    }

    public function update(Authenticatable $user, Model $record): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(Authenticatable $user, Model $record): bool
    {
        return $this->allows($user, 'delete');
    }

    public function restore(Authenticatable $user, Model $record): bool
    {
        return $this->allows($user, 'restore');
    }

    public function restoreAny(Authenticatable $user): bool
    {
        return $this->allows($user, 'restore');
    }

    public function forceDelete(Authenticatable $user, Model $record): bool
    {
        return $this->allows($user, 'force-delete');
    }

    public function reorder(Authenticatable $user): bool
    {
        return $this->allows($user, 'reorder');
    }

    protected function allows(Authenticatable $user, string $action): bool
    {
        return $user instanceof PermissionActor && $user->hasPermissionTo("{$this->permissionPrefix}.{$action}") === true;
    }
}
