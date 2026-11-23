<?php

namespace Sarmadict\FilamentKit;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;

final class FilamentKitPlugin implements Plugin
{
    public static function make(): self
    {
        return new self;
    }

    public function getId(): string
    {
        return 'filament-kit';
    }

    public function register(Panel $panel): void
    {
        if ($panel->hasPlugin($this->getId())) {
            return;
        }

        $panel
            ->colors([
                'primary' => Color::Blue,
                'gray' => Color::Zinc,
            ])
            ->maxContentWidth(Width::Full)
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('18rem')
            ->collapsedSidebarWidth('4rem')
            ->unsavedChangesAlerts()
            ->databaseTransactions()
            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn () => view('filament-kit::panel-styles'),
            )
            ->renderHook(
                PanelsRenderHook::SIDEBAR_NAV_START,
                fn () => view('filament-kit::sidebar-nav-search'),
            )
            ->renderHook(
                PanelsRenderHook::SIDEBAR_FOOTER,
                fn () => view('filament-kit::sidebar-collapse-toggle'),
            )
            ->renderHook(
                PanelsRenderHook::SCRIPTS_AFTER,
                fn () => view('filament-kit::sidebar-store-fix'),
            )
            ->renderHook(
                PanelsRenderHook::SCRIPTS_AFTER,
                fn () => view('filament-kit::sidebar-nav-search-script'),
            );
    }

    public function boot(Panel $panel): void {}
}
