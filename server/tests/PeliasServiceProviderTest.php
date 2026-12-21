<?php

use Fleetbase\FleetOps\Support\Geocoding\GeocoderProviderRegistry;
use Fleetbase\Pelias\Providers\PeliasServiceProvider;
use Geocoder\Provider\Pelias\Pelias;
use Illuminate\Container\Container;

function peliasApp(): Container
{
    $app = new Container();
    $app->singleton(GeocoderProviderRegistry::class, fn () => new GeocoderProviderRegistry());

    return $app;
}

test('Pelias is registered when the geocoder registry is resolved', function () {
    $app = peliasApp();
    (new PeliasServiceProvider($app))->register();

    $descriptor = $app->make(GeocoderProviderRegistry::class)->findByKey('pelias');

    expect($descriptor)->not->toBeNull()
        ->and($descriptor->key)->toBe('pelias');
});

test('Pelias is registered when the registry was resolved first', function () {
    $app      = peliasApp();
    $registry = $app->make(GeocoderProviderRegistry::class);

    (new PeliasServiceProvider($app))->register();

    expect($registry->findByKey('pelias'))->not->toBeNull();
});

test('the registered provider builds a Pelias geocoder from saved settings', function () {
    $app = peliasApp();
    (new PeliasServiceProvider($app))->register();

    $provider = $app->make(GeocoderProviderRegistry::class)->findByKey('pelias')->make(
        ['url' => 'https://pelias.example.test'],
        fakeClient()
    );

    expect($provider)->toBeInstanceOf(Pelias::class);
});
