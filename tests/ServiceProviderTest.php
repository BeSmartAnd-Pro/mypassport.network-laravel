<?php

declare(strict_types=1);

namespace BeSmartAndPro\MyPassport\Laravel\Tests;

use BeSmartAndPro\MyPassport\Laravel\MyPassportServiceProvider;
use BeSmartAndPro\MyPassport\MyPassportClient;
use Orchestra\Testbench\TestCase;

final class ServiceProviderTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->app->register(MyPassportServiceProvider::class);
    }

    public function testClientIsSingletonAndUsesLaravelConfiguration(): void
    {
        $this->app['config']->set('mypassport', ['issuer' => 'https://passport.example', 'client_id' => 'client', 'client_secret' => 'secret', 'redirect_uri' => 'https://shop.example/callback']);
        $client = $this->app->make(MyPassportClient::class);
        self::assertSame($client, $this->app->make(MyPassportClient::class));
        self::assertStringStartsWith('https://passport.example/mobile/authorize?', $client->begin()->getUrl());
    }

    public function testBladeUsesTheRequestedLocaleAndEscapesCustomLabels(): void
    {
        $this->app->setLocale('pl');
        $html = $this->app['view']->make('mypassport::sign-in', ['loginUrl' => '/login', 'iconOnly' => true, 'locale' => 'en-US'])->render();
        self::assertStringContainsString('aria-label="Log in with mypassport.network"', $html);
        $custom = $this->app['view']->make('mypassport::sign-in', ['loginUrl' => '/login', 'label' => '<script>unsafe</script>'])->render();
        self::assertStringNotContainsString('<script>', $custom);
    }

    public function testBladeViewSupportsLogoOnlyAndEscapesTheUrl(): void
    {
        $this->app->setLocale('pl');
        $html = $this->app['view']->make('mypassport::sign-in', ['loginUrl' => '/login?x=" onclick="bad', 'iconOnly' => true])->render();
        self::assertStringContainsString('mypassport-signin--icon', $html);
        self::assertStringContainsString('aria-label="Zaloguj się przez mypassport.network"', $html);
        self::assertStringNotContainsString('<span>', $html);
        self::assertStringContainsString('&quot;', $html);
    }
}
