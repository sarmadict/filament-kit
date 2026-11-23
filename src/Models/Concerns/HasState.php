<?php

namespace Sarmadict\FilamentKit\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Sarmadict\FilamentKit\Enums\State;

trait HasState
{
    public function initializeHasState(): void
    {
        $this->attributes['state'] ??= State::Enabled->value;
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeEnabled(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('state'), State::Enabled->value);
    }
}
