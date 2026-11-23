<?php

namespace Sarmadict\FilamentKit\Resources\Pages\Concerns;

use Filament\Support\Components\Attributes\Unexposed;

trait HasTopRelationManagerTabs
{
    #[Unexposed]
    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return $this->getCachedRelationManagers() !== [];
    }

    #[Unexposed]
    public function getContentTabLabel(): ?string
    {
        return __('filament-kit::admin.tabs.general');
    }
}
