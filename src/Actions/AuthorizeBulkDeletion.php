<?php

namespace Sarmadict\FilamentKit\Actions;

use Filament\Actions\Contracts\HasActions;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Facades\Filament;
use Filament\Resources\RelationManagers\RelationManager;

final class AuthorizeBulkDeletion
{
    public static function perRecord(): void
    {
        DeleteBulkAction::configureUsing(function (DeleteBulkAction $action): void {
            $action
                ->authorize(fn (HasActions $livewire): bool => Filament::auth()->check()
                    && (! $livewire instanceof RelationManager || ! $livewire->isReadOnly()))
                ->authorizeIndividualRecords('delete')
                ->fetchSelectedRecords();
        }, isImportant: true);

        ForceDeleteBulkAction::configureUsing(function (ForceDeleteBulkAction $action): void {
            $action
                ->authorize(fn (HasActions $livewire): bool => Filament::auth()->check()
                    && (! $livewire instanceof RelationManager || ! $livewire->isReadOnly()))
                ->authorizeIndividualRecords('forceDelete')
                ->fetchSelectedRecords();
        }, isImportant: true);
    }
}
