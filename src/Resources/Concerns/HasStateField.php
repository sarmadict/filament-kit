<?php

namespace Sarmadict\FilamentKit\Resources\Concerns;

use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\ToggleColumn;
use Illuminate\Database\Eloquent\Model;
use Sarmadict\FilamentKit\Enums\State;

/** @mixin Resource */
trait HasStateField
{
    protected static function stateToggle(bool|int $default = true): Toggle
    {
        return Toggle::make('state')
            ->label(__('filament-kit::admin.fields.state'))
            ->default($default)
            ->extraFieldWrapperAttributes(['class' => 'admin-state-toggle']);
    }

    protected static function stateToggleColumn(): ToggleColumn
    {
        return ToggleColumn::make('state')
            ->label(__('filament-kit::admin.fields.state'))
            ->state(function (Model $record): bool {
                $state = $record->getAttribute('state');

                return $state instanceof State
                    ? $state === State::Enabled
                    : (bool) $state;
            })
            ->disabled(fn (Model $record): bool => ! static::canEdit($record))
            ->afterStateUpdated(function (Model $record, mixed $state): void {
                $newState = $state instanceof State
                    ? $state
                    : ((bool) $state ? State::Enabled : State::Disabled);

                Notification::make()
                    ->success()
                    ->title(__('filament-kit::admin.notifications.state_updated'))
                    ->body(__('filament-kit::admin.notifications.state_changed_to', [
                        'state' => $newState->getLabel(),
                    ]))
                    ->send();
            })
            ->sortable();
    }
}
