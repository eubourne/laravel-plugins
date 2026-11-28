<?php

namespace Modules\Catalog\Providers;

use EuBourne\LaravelPlugins\BaseServiceProvider;

final class ServiceProvider extends BaseServiceProvider
{
    public function register(): void
    {
        parent::register();

        $this->app->instance('catalog.fixture', 'registered');
    }
}
