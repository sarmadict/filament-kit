<?php

namespace Sarmadict\FilamentKit\Resources\Concerns;

use DateTimeInterface;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Sarmadict\FilamentKit\Models\AuditActor;

trait HasAuditFields
{
    protected static function createdAtColumn(): TextColumn
    {
        return TextColumn::make('created_at')
            ->label(__('filament-kit::admin.fields.created_at'))
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true);
    }

    protected static function auditSection(): Section
    {
        return Section::make(__('filament-kit::admin.sections.audit'))
            ->columns(1)
            ->collapsed()
            ->collapsible()
            ->visible(fn (?Model $record): bool => $record !== null)
            ->schema([
                static::relatedRecordEntry('created_by', AuditActor::model(), __('filament-kit::admin.fields.created_by')),

                static::relatedRecordEntry('updated_by', AuditActor::model(), __('filament-kit::admin.fields.updated_by')),

                TextInput::make('created_at')
                    ->label(__('filament-kit::admin.fields.created_at'))
                    ->formatStateUsing(fn (mixed $state): string => self::auditTimestampLabel($state))
                    ->readOnly()
                    ->saved(false),

                TextInput::make('updated_at')
                    ->label(__('filament-kit::admin.fields.updated_at'))
                    ->formatStateUsing(fn (mixed $state): string => self::auditTimestampLabel($state))
                    ->readOnly()
                    ->saved(false),

                TextInput::make('deleted_at')
                    ->label(__('filament-kit::admin.fields.deleted_at'))
                    ->formatStateUsing(fn (mixed $state): string => self::auditTimestampLabel($state))
                    ->readOnly()
                    ->saved(false),
            ]);
    }

    private static function auditTimestampLabel(mixed $state): string
    {
        if ($state instanceof DateTimeInterface) {
            return $state->format('Y-m-d H:i:s');
        }

        return filled($state)
            ? Date::parse((string) $state)->format('Y-m-d H:i:s')
            : '—';
    }
}
