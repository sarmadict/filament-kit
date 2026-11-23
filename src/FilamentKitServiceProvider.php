<?php

namespace Sarmadict\FilamentKit;

use Filament\Panel;
use Illuminate\Support\ServiceProvider;

class FilamentKitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/filament-kit.php', 'filament-kit');

        $this->app->resolving(Panel::class, function (Panel $panel): void {
            if (config('filament-kit.auto_register_plugin')) {
                $panel->plugin(FilamentKitPlugin::make());
            }
        });
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'filament-kit');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'filament-kit');
    }
}
