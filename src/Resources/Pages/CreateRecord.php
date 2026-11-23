<?php

namespace Sarmadict\FilamentKit\Resources\Pages;

use Filament\Resources\Pages\CreateRecord as BaseCreateRecord;
use Filament\Support\Enums\Alignment;
use Illuminate\Database\Eloquent\Model;

abstract class CreateRecord extends BaseCreateRecord
{
    protected ?Alignment $headerActionsAlignment = Alignment::End;

    protected function getHeaderActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->formId('form'),
            ...($this->canCreateAnother() ? [$this->getCreateAnotherFormAction()->formId('form')] : []),
            $this->getCancelFormAction(),
        ];
    }

    protected function getFormActions(): array
    {
        return [];
    }

    protected function handleRecordCreation(array $data): Model
    {
        $record = (new ($this->getModel()))->forceFill($data);

        if ($parentRecord = $this->getParentRecord()) {
            return $this->associateRecordWithParent($record, $parentRecord);
        }

        $record->save();

        return $record;
    }
}
