<?php

namespace Sarmadict\FilamentKit\Resources\Concerns;

use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;

trait HasResourceFormLayout
{
    /**
     * @param  list<Component>  $main
     * @param  list<Component>  $sidebar
     * @param  8|9  $mainColumnSpan
     */
    protected static function formColumns(array $main, array $sidebar, int $mainColumnSpan = 9): Grid
    {
        return Grid::make(['default' => 1, 'lg' => 12])
            ->columnSpanFull()
            ->schema([
                Grid::make(1)
                    ->schema($main)
                    ->columnSpan([
                        'default' => 1,
                        'lg' => $mainColumnSpan,
                    ]),

                Grid::make(1)
                    ->schema($sidebar)
                    ->columnSpan([
                        'default' => 1,
                        'lg' => 12 - $mainColumnSpan,
                    ]),
            ]);
    }

    protected static function formSection(string $heading): Section
    {
        return Section::make($heading)
            ->columns(1)
            ->collapsible();
    }
}
