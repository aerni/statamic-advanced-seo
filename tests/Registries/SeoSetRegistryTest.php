<?php

use Aerni\AdvancedSeo\Facades\Seo;
use Aerni\AdvancedSeo\SeoSets\SeoSet;
use Aerni\AdvancedSeo\SeoSets\SeoSetGroup;
use Illuminate\Support\Collection;
use Statamic\Facades\Collection as StatamicCollection;
use Statamic\Facades\Taxonomy;
use Statamic\Testing\Concerns\PreventsSavingStacheItemsToDisk;

uses(PreventsSavingStacheItemsToDisk::class);

beforeEach(function () {
    StatamicCollection::make('pages')->saveQuietly();
    StatamicCollection::make('blog')->icon('alt')->saveQuietly();
    StatamicCollection::make('products')->saveQuietly();

    Taxonomy::make('tags')->saveQuietly();
    Taxonomy::make('categories')->saveQuietly();
});

it('can get all seo sets', function () {
    expect(Seo::all())->toHaveCount(6);
});

it('can find an seo set', function () {
    expect(Seo::find('site::defaults'))->toBeInstanceOf(SeoSet::class);
});

it('returns null for non-existent set', function () {
    expect(Seo::find('collections::nonexistent'))->toBeNull();
});

it('can get sets by type', function () {
    $sets = Seo::whereType('collections');
    $types = $sets->map->type()->unique()->all();

    expect($sets)->toBeInstanceOf(Collection::class);
    expect($types)->toBe(['collections']);
});

it('can get set groups', function () {
    $groups = Seo::groups();

    expect($groups)->toBeInstanceOf(Collection::class)
        ->and($groups->count())->toBe(3)
        ->and($groups->map->type()->all())->toBe(['site', 'collections', 'taxonomies'])
        ->and($groups->first())->toBeInstanceOf(SeoSetGroup::class);
});

it('can get a default value from specific set', function () {
    expect(Seo::defaultValue('site::defaults.separator'))->toBe('|');
});

it('can get a default value by type', function () {
    expect(Seo::defaultValue('collections.seo_noindex'))->toBe(false);
});

it("returns a fallback when field doesn't exist", function () {
    expect(Seo::defaultValue('site::defaults.nonexistent', 'fallback_value'))->toBe('fallback_value');
});

it('sorts sets by handle', function () {
    expect(Seo::whereType('collections')->map->handle()->all())->toBe(['blog', 'pages', 'products']);
    expect(Seo::whereType('taxonomies')->map->handle()->all())->toBe(['categories', 'tags']);
});

it('finds a collection created after the registry was cached', function () {
    expect(Seo::all())->not->toBeEmpty();

    StatamicCollection::make('events')->save();

    expect(Seo::find('collections::events'))->not->toBeNull();
});

it('does not find a collection deleted after the registry was cached', function () {
    expect(Seo::find('collections::pages'))->not->toBeNull();

    StatamicCollection::find('pages')->delete();

    expect(Seo::find('collections::pages'))->toBeNull();
});

it('finds a taxonomy created after the registry was cached', function () {
    expect(Seo::all())->not->toBeEmpty();

    Taxonomy::make('authors')->save();

    expect(Seo::find('taxonomies::authors'))->not->toBeNull();
});

it('does not find a taxonomy deleted after the registry was cached', function () {
    expect(Seo::find('taxonomies::tags'))->not->toBeNull();

    Taxonomy::find('tags')->delete();

    expect(Seo::find('taxonomies::tags'))->toBeNull();
});

it('creates all statically defined site sets', function () {
    expect(Seo::whereType('site')->map->handle()->all())
        ->toBe(['defaults']);
});
