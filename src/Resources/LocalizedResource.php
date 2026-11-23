<?php

namespace Sarmadict\FilamentKit\Resources;

use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Lang;
use Sarmadict\FilamentKit\Resources\Concerns\HasAuditFields;
use Sarmadict\FilamentKit\Resources\Concerns\HasRelatedRecordLinks;
use Sarmadict\FilamentKit\Resources\Concerns\HasResourceFormLayout;
use Sarmadict\FilamentKit\Resources\Concerns\HasStateField;

abstract class LocalizedResource extends Resource
{
    protected static string $translationKey;

    protected static bool $hasTitleCaseModelLabel = false;

    use HasAuditFields;
    use HasRelatedRecordLinks;
    use HasResourceFormLayout;
    use HasStateField;

    public static function configureTable(Table $table): void
    {
        parent::configureTable($table);

        $key = (new (static::getModel()))->getKeyName();

        $table
            ->defaultPaginationPageOption(50)
            ->defaultSort($key, 'desc')
            ->searchable([$key])
            ->recordUrl(fn (Model $record): ?string => static::relatedRecordUrl($record));
    }

    public static function getModelLabel(): string
    {
        if (isset(static::$translationKey)) {
            $key = 'admin.resources.'.static::$translationKey.'.singular';

            if (Lang::has($key)) {
                return __($key);
            }
        }

        return parent::getModelLabel();
    }

    public static function getPluralModelLabel(): string
    {
        if (isset(static::$translationKey)) {
            $key = 'admin.resources.'.static::$translationKey.'.plural';

            if (Lang::has($key)) {
                return __($key);
            }
        }

        return parent::getPluralModelLabel();
    }

    public static function getNavigationLabel(): string
    {
        return static::getPluralModelLabel();
    }

    protected static function idColumn(): TextColumn
    {
        return TextColumn::make((new (static::getModel()))->getKeyName())
            ->label(__('filament-kit::admin.fields.id'))
            ->searchable()
            ->numeric()
            ->sortable();
    }
}
