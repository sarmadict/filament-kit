<?php

namespace Sarmadict\FilamentKit\Models;

use Illuminate\Database\Eloquent\Model;
use LogicException;

final class AuditActor
{
    /** @return class-string<Model> */
    public static function model(): string
    {
        $guard = config('auth.defaults.guard');
        $provider = config("auth.guards.{$guard}.provider");
        $model = config('filament-kit.audit_user_model')
            ?? config("auth.providers.{$provider}.model")
            ?? config('auth.providers.users.model');

        if (! is_string($model) || ! is_subclass_of($model, Model::class)) {
            throw new LogicException('Set filament-kit.audit_user_model to the Eloquent model referenced by your audit columns.');
        }

        return $model;
    }
}
