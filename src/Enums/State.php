<?php

namespace Sarmadict\FilamentKit\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum State: int implements HasColor, HasLabel
{
    use EnumHelpers;

    case Disabled = 0;
    case Enabled = 1;

    public function getLabel(): string
    {
        return __('filament-kit::enums.State.'.$this->name);
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Disabled => 'gray',
            self::Enabled => 'success',
        };
    }
}
