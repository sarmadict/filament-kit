<?php

namespace Sarmadict\FilamentKit\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Sarmadict\FilamentKit\Models\AuditActor;

trait HasCreatorAndUpdater
{
    public static function bootHasCreatorAndUpdater(): void
    {
        static::creating(function (Model $model): void {
            $actor = auth()->user();

            if ($actor instanceof Model && is_a($actor, AuditActor::model())) {
                $model->setAttribute('created_by', $model->getAttribute('created_by') ?? $actor->getAuthIdentifier());
                $model->setAttribute('updated_by', $model->getAttribute('updated_by') ?? $actor->getAuthIdentifier());
            }
        });

        static::updating(function (Model $model): void {
            $actor = auth()->user();

            if ($actor instanceof Model && is_a($actor, AuditActor::model())) {
                $model->setAttribute('updated_by', $actor->getAuthIdentifier());
            }
        });
    }

    /** @return BelongsTo<Model, $this> */
    public function creator(): BelongsTo
    {
        return $this->auditActorRelation('created_by', __FUNCTION__);
    }

    /** @return BelongsTo<Model, $this> */
    public function updater(): BelongsTo
    {
        return $this->auditActorRelation('updated_by', __FUNCTION__);
    }

    /** @return BelongsTo<Model, $this> */
    private function auditActorRelation(string $foreignKey, string $relationName): BelongsTo
    {
        $actor = AuditActor::model();
        $relation = $this->belongsTo($actor, $foreignKey, relation: $relationName);

        if (in_array(SoftDeletes::class, class_uses_recursive($actor), true)) {
            $relation->withTrashed();
        }

        return $relation;
    }
}
