<?php

namespace Sarmadict\FilamentKit\Tests;

use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Schema;
use Orchestra\Testbench\TestCase;
use Sarmadict\FilamentKit\Enums\State;
use Sarmadict\FilamentKit\FilamentKitPlugin;
use Sarmadict\FilamentKit\FilamentKitServiceProvider;
use Sarmadict\FilamentKit\Models\Concerns\HasCreatorAndUpdater;
use Sarmadict\FilamentKit\Models\Concerns\HasState;

class KitIntegrationTest extends TestCase
{
    protected $enablesPackageDiscoveries = true;

    protected function getPackageProviders($app): array
    {
        return [FilamentKitServiceProvider::class];
    }

    public function test_a_new_panel_renders_the_menu_controls_and_styles_from_the_package(): void
    {
        $panel = Panel::make()->id('backoffice')->path('backoffice');
        Filament::registerPanel($panel);
        Filament::setCurrentPanel($panel);
        $panel->boot();

        $this->assertStringContainsString('Search navigation', FilamentView::renderHook(PanelsRenderHook::SIDEBAR_NAV_START)->toHtml());
        $this->assertStringContainsString('admin-sidebar-collapse-btn', FilamentView::renderHook(PanelsRenderHook::SIDEBAR_FOOTER)->toHtml());
        $this->assertStringContainsString('<style', FilamentView::renderHook(PanelsRenderHook::STYLES_AFTER)->toHtml());
        $this->assertStringContainsString('alpine:init', FilamentView::renderHook(PanelsRenderHook::SCRIPTS_AFTER)->toHtml());
    }

    public function test_a_host_can_enable_the_plugin_for_a_single_panel(): void
    {
        config(['filament-kit.auto_register_plugin' => false]);
        $this->assertFalse(Panel::make()->hasPlugin('filament-kit'));

        $panel = Panel::make()->plugin(FilamentKitPlugin::make());
        $this->assertTrue($panel->hasPlugin('filament-kit'));
    }

    public function test_auditing_uses_the_hosts_auth_model_and_preserves_the_original_creator(): void
    {
        config([
            'auth.providers.users.model' => KitEditor::class,
            'auth.providers.readers' => ['driver' => 'eloquent', 'model' => KitReader::class],
            'auth.guards.reader' => ['driver' => 'session', 'provider' => 'readers'],
        ]);

        Schema::create('kit_editors', function (Blueprint $table): void {
            $table->id();
        });
        Schema::create('kit_readers', function (Blueprint $table): void {
            $table->id();
        });
        Schema::create('kit_articles', function (Blueprint $table): void {
            $table->id();
            $table->boolean('state');
            $table->foreignId('created_by');
            $table->foreignId('updated_by');
            $table->timestamps();
        });

        $author = KitEditor::create();
        $editor = KitEditor::create();
        $this->actingAs($author);
        $article = KitArticle::forceCreate([]);
        $this->assertTrue(KitArticle::enabled()->whereKey($article->getKey())->exists());

        $this->actingAs($editor);
        $article->forceFill(['state' => State::Disabled])->save();

        $this->assertTrue($article->fresh()->creator->is($author));
        $this->assertTrue($article->fresh()->updater->is($editor));
        $this->assertFalse(KitArticle::enabled()->whereKey($article->getKey())->exists());

        $reader = KitReader::forceCreate(['id' => $author->getKey()]);
        $this->actingAs($reader, 'reader');
        $article->forceFill(['state' => State::Enabled])->save();

        $this->assertTrue($article->fresh()->creator->is($author));
        $this->assertTrue($article->fresh()->updater->is($editor));
    }
}

class KitEditor extends Authenticatable
{
    public $timestamps = false;
}

class KitReader extends Authenticatable
{
    public $timestamps = false;
}

class KitArticle extends Model
{
    use HasCreatorAndUpdater;
    use HasState;

    protected function casts(): array
    {
        return ['state' => State::class];
    }
}
