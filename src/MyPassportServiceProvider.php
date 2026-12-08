<?php

declare(strict_types=1);

namespace BeSmartAndPro\MyPassport\Laravel;

use BeSmartAndPro\MyPassport\ClientFactory;
use BeSmartAndPro\MyPassport\MyPassportClient;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;

final class MyPassportServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/mypassport.php', 'mypassport');
        $this->app->singleton(MyPassportClient::class, static fn (Application $app): MyPassportClient => ClientFactory::create(
            $app['config']->get('mypassport.issuer'),
            $app['config']->get('mypassport.client_id'),
            $app['config']->get('mypassport.client_secret'),
            $app['config']->get('mypassport.redirect_uri'),
        ));
    }

    public function boot(): void
    {
        $this->loadJsonTranslationsFrom(__DIR__ . '/../resources/lang');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'mypassport');
        $this->publishes([__DIR__ . '/../config/mypassport.php' => config_path('mypassport.php')], 'mypassport-config');
        $this->publishes([__DIR__ . '/../public' => public_path('vendor/mypassport')], 'mypassport-assets');
    }
}
