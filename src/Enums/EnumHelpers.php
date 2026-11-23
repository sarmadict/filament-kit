<?php

namespace Sarmadict\FilamentKit\Enums;

trait EnumHelpers
{
    public function getLabel(): string
    {
        return __('enums.'.class_basename(static::class).'.'.$this->name);
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'value' => $this instanceof \BackedEnum ? $this->value : $this->name,
            'label' => $this->getLabel(),
        ];
    }
}
