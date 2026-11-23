<?php

namespace Sarmadict\FilamentKit\Models;

use Illuminate\Database\Eloquent\Model;
use LogicException;

final class AuditActor
{
    /** @return class-string<Model> */
    public static function model(): string
    {
        $providers = config('auth.providers', []);
        $models = array_unique(array_column($providers, 'model'));
        $model = config('filament-kit.audit_user_model')
            ?? ($providers['users']['model'] ?? null)
            ?? (count($models) === 1 ? reset($models) : null);

        if (! is_string($model) || ! is_subclass_of($model, Model::class)) {
            throw new LogicException('Set filament-kit.audit_user_model to the Eloquent model referenced by your audit columns.');
        }

        return $model;
    }
}
