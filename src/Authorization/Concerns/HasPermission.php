<?php

namespace Sarmadict\FilamentKit\Authorization\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\Cache;

trait HasPermission
{
    /** @return class-string<Model> */
    abstract protected function getPermissionModel(): string;

    public function permissions(): MorphToMany
    {
        return $this->morphToMany(
            $this->getPermissionModel(),
            'permissible',
            'permissible',
            relatedPivotKey: 'permission_id',
        )->withPivot([
            'assigned_by',
            'assigned_at',
        ]);
    }

    public function getPermissions(): array
    {
        return Cache::remember(
            $this->permissionsCacheKey(),
            now()->addMinute(),
            function (): array {
                $permissions = $this->permissions();

                return $permissions
                    ->pluck($permissions->getRelated()->qualifyColumn('name'))
                    ->mapWithKeys(function (string $name): array {
                        return [$name => true];
                    })
                    ->all();
            },
        );
    }

    public function hasPermissionTo(string $ability): bool
    {
        return isset($this->getPermissions()[$ability]);
    }

    public function syncPermissions(array $permissionIds): void
    {
        $this->permissions()->syncWithPivotValues(
            $permissionIds,
            [
                'assigned_by' => auth()->id(),
                'assigned_at' => now(),
            ],
        );

        $this->clearPermissionsCache();
    }

    public function clearPermissionsCache(): void
    {
        Cache::forget($this->permissionsCacheKey());
    }

    protected function permissionsCacheKey(): string
    {
        return "acl.role.{$this->getKey()}.permissions";
    }
}
