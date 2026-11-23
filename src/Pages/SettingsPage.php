<?php

namespace Sarmadict\FilamentKit\Pages;

use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

abstract class SettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament-kit::pages.settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        $user = Filament::auth()->user();

        return $user !== null
            && $user->can('admin.access')
            && $user->can('settings.view');
    }

    public static function canEdit(): bool
    {
        return static::canAccess()
            && (Filament::auth()->user()?->can('settings.update') ?? false);
    }

    abstract protected function settingsClass(): string;

    /** @return array<int, mixed> */
    abstract protected function schema(): array;

    public function mount(): void
    {
        $this->form->fill(app($this->settingsClass())->toArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->disabled(fn (): bool => ! static::canEdit())
            ->components($this->schema())
            ->statePath('data');
    }

    public function save(): void
    {
        abort_unless(static::canEdit(), 403);

        $settings = app($this->settingsClass());
        $settings->fill($this->form->getState());
        $settings->save();

        Notification::make()
            ->title(__('filament-kit::settings.saved'))
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->label(__('filament-kit::settings.save'))
                ->visible(fn (): bool => static::canEdit())
                ->action(function (): void {
                    $this->save();
                }),
        ];
    }
}
