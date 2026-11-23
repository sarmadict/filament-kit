<?php

namespace Sarmadict\FilamentKit\Resources\Concerns;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Illuminate\Database\Eloquent\Model;

trait HasJsonFields
{
    protected static function textListField(string $name, ?string $label = null, bool $required = false): Repeater
    {
        return Repeater::make($name)
            ->label($label)
            ->helperText(__('filament-kit::admin.helpers.text_list'))
            ->defaultItems(0)
            ->simple(
                Textarea::make('text')
                    ->label($label)
                    ->rows(2)
                    ->trim(false)
                    ->extraInputAttributes(['dir' => 'auto'])
                    ->required($required)
                    ->rules(['nullable', 'string']),
            )
            ->mutateDehydratedStateUsing(function (
                Repeater $component,
                ?array $state,
                ?Model $record
            ) use ($name): ?array {
                $items = $component->dehydrateItems($state);

                return $items === [] && $record?->getAttribute($name) === null ? null : $items;
            });
    }
}
