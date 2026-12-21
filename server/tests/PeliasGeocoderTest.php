<?php

use Fleetbase\Pelias\Http\ApiKeyClient;
use Fleetbase\Pelias\Support\PeliasGeocoder;
use Geocoder\Provider\Pelias\Pelias;
use Geocoder\Query\GeocodeQuery;
use Geocoder\Query\ReverseQuery;

$settings = fn (array $overrides = []) => array_merge(['url' => 'https://pelias.example.test'], $overrides);

test('the descriptor describes Pelias to Fleet-Ops', function () {
    $descriptor = PeliasGeocoder::descriptor();

    expect($descriptor['key'])->toBe('pelias')
        ->and($descriptor['name'])->toBe('Pelias')
        ->and($descriptor['package'])->toBe('fleetbase/pelias-api')
        ->and($descriptor['provider_class'])->toBe(Pelias::class)
        ->and($descriptor['capabilities'])->toBe(['forward' => true, 'reverse' => true, 'nearby' => false])
        ->and(is_callable($descriptor['factory']))->toBeTrue();
});

test('the settings form asks for a server and an optional API key', function () {
    $schema = collect(PeliasGeocoder::descriptor()['schema'])->keyBy('key');

    expect($schema->keys()->all())->toBe(['url', 'api_key', 'api_key_parameter'])
        ->and($schema['url']['type'])->toBe('url')
        ->and($schema['url']['required'])->toBeTrue()
        ->and($schema['url']['default'] ?? null)->toBeNull()
        ->and($schema['api_key']['type'])->toBe('secret')
        ->and($schema['api_key']['required'] ?? false)->toBeFalse()
        ->and($schema['api_key_parameter']['default'])->toBe('api_key');
});

test('an address is looked up on the configured server', function () use ($settings) {
    $http     = fakeClient(fixture('search.json'));
    $provider = PeliasGeocoder::make($settings(['url' => 'https://pelias.example.test/']), $http);

    $address = $provider->geocodeQuery(GeocodeQuery::create('Pariser Platz 1, Berlin')->withLocale('de'))->first();
    $request = $http->lastRequest();

    expect($provider)->toBeInstanceOf(Pelias::class)
        ->and($request->getUri()->getHost())->toBe('pelias.example.test')
        ->and($request->getUri()->getPath())->toBe('/v1/search')
        ->and($http->lastQuery()['text'])->toBe('Pariser Platz 1, Berlin')
        ->and($request->getHeaderLine('Accept-Language'))->toBe('de')
        ->and($address->getStreetName())->toBe('Pariser Platz')
        ->and($address->getStreetNumber())->toBe('1')
        ->and($address->getLocality())->toBe('Berlin')
        ->and($address->getPostalCode())->toBe('10117')
        ->and($address->getCountry()->getCode())->toBe('DE')
        ->and($address->getCoordinates()->getLatitude())->toBe(52.516158)
        ->and($address->getCoordinates()->getLongitude())->toBe(13.378959);
});

test('coordinates are looked up on the configured server', function () use ($settings) {
    $http     = fakeClient(fixture('reverse.json'));
    $provider = PeliasGeocoder::make($settings(), $http);

    $address = $provider->reverseQuery(ReverseQuery::fromCoordinates(48.8588897, 2.320041))->first();

    expect($http->lastRequest()->getUri()->getPath())->toBe('/v1/reverse')
        ->and($http->lastQuery()['point_lat'])->toBe('48.8588897')
        ->and($http->lastQuery()['point_lon'])->toBe('2.320041')
        ->and($address->getStreetName())->toBe('Rue de Bourgogne')
        ->and($address->getLocality())->toBe('Paris')
        ->and($address->getCountry()->getCode())->toBe('FR');
});

test('a server URL that already ends in the API version is not doubled', function () use ($settings) {
    $http = fakeClient(fixture('search.json'));

    PeliasGeocoder::make($settings(['url' => 'https://pelias.example.test/v1/']), $http)->geocodeQuery(GeocodeQuery::create('Berlin'));

    expect($http->lastRequest()->getUri()->getPath())->toBe('/v1/search');
});

test('no API key is sent when none is set', function () use ($settings) {
    $http = fakeClient(fixture('search.json'));

    PeliasGeocoder::make($settings(['api_key' => '  ']), $http)->geocodeQuery(GeocodeQuery::create('Berlin'));

    expect(PeliasGeocoder::withApiKey($http, $settings()))->toBe($http)
        ->and($http->lastQuery())->not->toHaveKey('api_key');
});

test('the API key is sent as the default query parameter', function () use ($settings) {
    $http = fakeClient(fixture('search.json'));

    PeliasGeocoder::make($settings(['api_key' => 'secret-key', 'api_key_parameter' => '']), $http)->geocodeQuery(GeocodeQuery::create('Berlin'));

    expect(PeliasGeocoder::withApiKey($http, $settings(['api_key' => 'secret-key'])))->toBeInstanceOf(ApiKeyClient::class)
        ->and($http->lastQuery()['api_key'])->toBe('secret-key')
        ->and($http->lastQuery()['text'])->toBe('Berlin');
});

test('the API key is sent as the configured query parameter', function () use ($settings) {
    $http = fakeClient(fixture('search.json'));

    PeliasGeocoder::make($settings(['api_key' => 'secret-key', 'api_key_parameter' => 'key']), $http)->geocodeQuery(GeocodeQuery::create('Berlin'));

    expect($http->lastQuery()['key'])->toBe('secret-key')
        ->and($http->lastQuery())->not->toHaveKey('api_key');
});

test('a server URL is required', function () use ($settings) {
    PeliasGeocoder::make($settings(['url' => ' ']), fakeClient());
})->throws(InvalidArgumentException::class, 'Pelias needs a server URL.');

test('an address the server does not know resolves to no results', function () use ($settings) {
    $results = PeliasGeocoder::make($settings(), fakeClient('{"type":"FeatureCollection","features":[]}'))->geocodeQuery(GeocodeQuery::create('nowhere at all'));

    expect($results->isEmpty())->toBeTrue();
});
