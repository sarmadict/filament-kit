<?php

namespace Sarmadict\FilamentKit\Resources\Pages;

use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord as BaseEditRecord;
use Filament\Support\Enums\Alignment;
use Illuminate\Database\Eloquent\Model;
use Sarmadict\FilamentKit\Resources\Pages\Concerns\HasTopRelationManagerTabs;

abstract class EditRecord extends BaseEditRecord
{
    use HasTopRelationManagerTabs;

    protected ?Alignment $headerActionsAlignment = Alignment::End;

    protected function getHeaderActions(): array
    {
        return [
            $this->getSaveFormAction()
                ->formId('form'),
            $this->getCancelFormAction(),
            ActionGroup::make([
                DeleteAction::make(),
            ])
                ->label(__('filament-kit::admin.actions.more'))
                ->icon('heroicon-m-ellipsis-vertical')
                ->color('gray')
                ->button(),
        ];
    }

    protected function getFormActions(): array
    {
        return [];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->forceFill($data)->save();

        return $record;
    }
}
