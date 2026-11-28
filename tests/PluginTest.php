<?php

namespace EuBourne\LaravelPlugins\Tests;

use EuBourne\LaravelPlugins\Contracts\PluginManager;
use EuBourne\LaravelPlugins\PluginLoader;
use EuBourne\LaravelPlugins\PluginServiceProvider;
use Illuminate\Support\Facades\Route;
use InvalidArgumentException;
use Modules\Catalog\CatalogModule;
use Orchestra\Testbench\TestCase;

final class PluginTest extends TestCase
{
    public static function applicationBasePath(): string
    {
        return __DIR__ . '/Fixtures';
    }

    protected function getPackageProviders($app): array
    {
        return [PluginServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('plugins.cache_store', 'array');
    }

    public function testItDiscoversPluginsThroughTheManagerBinding(): void
    {
        $manager = $this->app->make(PluginManager::class);

        self::assertSame($manager, $this->app->make('plugin.manager'));
        self::assertSame(['modules.catalog'], $manager->getKeys());
        self::assertSame(1, $manager->count());
        self::assertSame('catalog', $manager->getFromPlugin('modules.catalog', 'key'));
        self::assertInstanceOf(CatalogModule::class, $manager->getPlugin('modules.catalog'));
    }

    public function testItRejectsUnknownPluginKeys(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Plugin "modules.missing" was not found.');

        $this->app->make(PluginManager::class)->getPluginData('modules.missing');
    }

    public function testItSkipsGroupsWithoutAScanPath(): void
    {
        self::assertTrue((new PluginLoader('modules', []))->discoverPlugins()->isEmpty());
    }

    public function testItRegistersPluginProvidersRoutesAndTranslations(): void
    {
        self::assertSame('registered', $this->app->make('catalog.fixture'));
        self::assertContains('api', Route::getRoutes()->getByName('fixture.catalog')->middleware());
        $this->getJson('/fixture/catalog')->assertOk()->assertExactJson(['plugin' => 'catalog']);
        self::assertSame('Catalog', trans('modules.catalog::messages.title', [], 'en'));
    }

    public function testArtisanCanListCacheAndClearPlugins(): void
    {
        $manager = $this->app->make(PluginManager::class);

        $this->artisan('plugin:list')->expectsOutputToContain('modules.catalog')->assertSuccessful();
        self::assertFalse($manager->pluginsAreCached());

        $this->artisan('plugin:cache')->assertSuccessful();
        self::assertTrue($manager->pluginsAreCached());
        self::assertSame(['modules.catalog'], $manager->getKeys());

        $this->artisan('plugin:clear')->assertSuccessful();
        self::assertFalse($manager->pluginsAreCached());
    }
}
