<?php

namespace Sarmadict\FilamentKit\Authorization\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasRole
{
    /** @return class-string<Model> */
    abstract protected function getRoleModel(): string;

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            $this->getRoleModel(),
            'role_user',
            'user_id',
            'role_id',
        );
    }
}
