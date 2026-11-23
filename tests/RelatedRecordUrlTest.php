<?php

namespace Sarmadict\FilamentKit\Tests;

use Filament\Facades\Filament;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Gate;
use Orchestra\Testbench\TestCase;
use Sarmadict\FilamentKit\FilamentKitServiceProvider;
use Sarmadict\FilamentKit\Resources\LocalizedResource;

class RelatedRecordUrlTest extends TestCase
{
    protected $enablesPackageDiscoveries = true;

    protected function getPackageProviders($app): array
    {
        return [FilamentKitServiceProvider::class, LinkTestPanelProvider::class];
    }

    public function test_related_links_prefer_edit_then_view_and_require_an_accessible_destination(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('backoffice'));
        Gate::policy(LinkTestArticle::class, LinkTestArticlePolicy::class);
        $author = (new User)->forceFill(['id' => 19]);
        $this->actingAs($author);

        $article = (new LinkTestArticle)->forceFill(['id' => 27, 'author_id' => 19, 'published' => true]);
        $this->assertSame(url('backoffice/articles/27/edit'), LocalizedResource::relatedRecordUrl($article));

        $article->author_id = 8;
        $this->assertSame(url('backoffice/articles/27'), LocalizedResource::relatedRecordUrl($article));

        $article->published = false;
        $this->assertNull(LocalizedResource::relatedRecordUrl($article));
        $this->assertNull(LocalizedResource::relatedRecordUrl($author));
    }
}

class LinkTestPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel->default()->id('backoffice')->path('backoffice')->resources([LinkTestArticleResource::class]);
    }
}

class LinkTestArticle extends Model {}

class LinkTestArticlePolicy
{
    public function update(User $user, LinkTestArticle $article): bool
    {
        return $article->author_id === $user->getKey();
    }

    public function view(User $user, LinkTestArticle $article): bool
    {
        return $article->published;
    }
}

class LinkTestArticleResource extends LocalizedResource
{
    protected static ?string $model = LinkTestArticle::class;

    protected static ?string $slug = 'articles';

    public static function getPages(): array
    {
        return [
            'edit' => EditLinkTestArticle::route('/{record}/edit'),
            'view' => ViewLinkTestArticle::route('/{record}'),
        ];
    }
}

class EditLinkTestArticle extends EditRecord
{
    protected static string $resource = LinkTestArticleResource::class;
}

class ViewLinkTestArticle extends ViewRecord
{
    protected static string $resource = LinkTestArticleResource::class;
}
