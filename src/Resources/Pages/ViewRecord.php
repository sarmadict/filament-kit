<?php

namespace Sarmadict\FilamentKit\Resources\Pages;

use Filament\Resources\Pages\ViewRecord as BaseViewRecord;
use Sarmadict\FilamentKit\Resources\Pages\Concerns\HasTopRelationManagerTabs;

abstract class ViewRecord extends BaseViewRecord
{
    use HasTopRelationManagerTabs;
}
