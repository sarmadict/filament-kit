<?php

namespace Sarmadict\FilamentKit\Resources\Concerns;

use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Hidden;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

trait HasRelatedRecordLinks
{
    public static function relatedRecordUrl(?Model $record): ?string
    {
        if ($record === null) {
            return null;
        }

        $resource = Filament::getModelResource($record);

        if ($resource === null) {
            return null;
        }

        if ($resource::hasPage('edit') && $resource::canEdit($record)) {
            return $resource::getUrl('edit', ['record' => $record]);
        }

        if ($resource::hasPage('view') && $resource::canView($record)) {
            return $resource::getUrl('view', ['record' => $record]);
        }

        return null;
    }

    public static function relatedRecordTitle(?Model $record): ?string
    {
        if ($record === null) {
            return null;
        }

        foreach (['title', 'name', 'origin', 'label', 'question', 'original_name', 'file_name'] as $attribute) {
            if ($record->hasAttribute($attribute) && filled($title = $record->getAttribute($attribute))) {
                return (string) $title;
            }
        }

        return '#'.$record->getKey();
    }

    /** @param class-string<Model> $model */
    public static function relatedRecordAction(string $field, string $model): Action
    {
        return Action::make('open_'.$field)
            ->label(__('filament-kit::admin.actions.open'))
            ->icon('heroicon-o-arrow-top-right-on-square')
            ->url(fn (Get $get): ?string => static::relatedRecordUrl(self::findRelatedRecord($model, $get($field))))
            ->openUrlInNewTab()
            ->visible(
                fn (Get $get): bool => static::relatedRecordUrl(self::findRelatedRecord($model, $get($field))) !== null
            );
    }

    /** @param class-string<Model> $model */
    protected static function relatedRecordsEntry(string $field, string $model, string $label): TextEntry
    {
        return TextEntry::make($field.'_links')
            ->label($label)
            ->state(fn (Get $get): array => $get($field) ?? [])
            ->formatStateUsing(
                fn (mixed $state): ?string => static::relatedRecordTitle(self::findRelatedRecord($model, $state))
            )
            ->url(fn (mixed $state): ?string => static::relatedRecordUrl(self::findRelatedRecord($model, $state)))
            ->openUrlInNewTab()
            ->listWithLineBreaks()
            ->visible(fn (Get $get): bool => filled($get($field)))
            ->saved(false);
    }

    /** @param class-string<Model> $model */
    protected static function relatedRecordEntry(string $field, string $model, string $label): Group
    {
        return Group::make([
            Hidden::make($field)->saved(false),

            TextEntry::make($field.'_title')
                ->label($label)
                ->state(
                    fn (Get $get): ?string => static::relatedRecordTitle(self::findRelatedRecord($model, $get($field)))
                )
                ->url(fn (Get $get): ?string => static::relatedRecordUrl(self::findRelatedRecord($model, $get($field))))
                ->openUrlInNewTab()
                ->placeholder('—')
                ->saved(false),
        ]);
    }

    /** @param class-string<Model> $model */
    private static function findRelatedRecord(string $model, mixed $id): ?Model
    {
        if ((! is_int($id) && ! is_string($id)) || blank($id)) {
            return null;
        }

        $resource = Filament::getModelResource($model);
        $query = $resource === null ? $model::query() : $resource::getRecordRouteBindingEloquentQuery();

        return $query->withoutGlobalScope(SoftDeletingScope::class)->find($id);
    }
}
