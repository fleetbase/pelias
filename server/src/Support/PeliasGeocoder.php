<?php

namespace Fleetbase\Pelias\Support;

use Fleetbase\Pelias\Http\ApiKeyClient;
use Geocoder\Provider\Pelias\Pelias;
use Geocoder\Provider\Provider;
use Psr\Http\Client\ClientInterface;

/**
 * Pelias as a Fleet-Ops geocoding provider: what the system administrator
 * sees and fills in, and how a geocoder is built from those settings.
 */
class PeliasGeocoder
{
    public const KEY = 'pelias';

    public const DEFAULT_API_KEY_PARAMETER = 'api_key';

    /**
     * The configuration for a Fleet-Ops GeocoderProviderDescriptor.
     *
     * @return array<string, mixed>
     */
    public static function descriptor(): array
    {
        return [
            'key'            => static::KEY,
            'name'           => 'Pelias',
            'description'    => 'Open-source geocoder, self-hosted or from a hosted Pelias service.',
            'package'        => 'fleetbase/pelias-api',
            'provider_class' => Pelias::class,
            'docs_url'       => 'https://github.com/pelias/documentation',
            'capabilities'   => ['forward' => true, 'reverse' => true, 'nearby' => false],
            'schema'         => [
                [
                    'key'      => 'url',
                    'label'    => 'Server URL',
                    'type'     => 'url',
                    'required' => true,
                    'help'     => 'The address of the Pelias API, without /v1.',
                ],
                [
                    'key'   => 'api_key',
                    'label' => 'API key',
                    'type'  => 'secret',
                    'help'  => 'Only for a hosted server that asks for one. Sent with every request as the query parameter below.',
                ],
                [
                    'key'     => 'api_key_parameter',
                    'label'   => 'API key parameter',
                    'type'    => 'text',
                    'default' => static::DEFAULT_API_KEY_PARAMETER,
                    'help'    => 'The query parameter the server expects the API key in.',
                ],
            ],
            'factory' => [static::class, 'make'],
        ];
    }

    /**
     * The geocoder-php provider for the saved settings.
     *
     * @param array<string, mixed> $settings
     */
    public static function make(array $settings, ClientInterface $http): Provider
    {
        $url = rtrim(trim((string) ($settings['url'] ?? '')), '/');

        // The provider adds the API version itself.
        $url = (string) preg_replace('#/v1$#', '', $url);

        if ($url === '') {
            throw new \InvalidArgumentException('Pelias needs a server URL.');
        }

        return new Pelias(static::withApiKey($http, $settings), $url);
    }

    /**
     * The HTTP client, sending the API key with every request when one is set.
     *
     * @param array<string, mixed> $settings
     */
    public static function withApiKey(ClientInterface $http, array $settings): ClientInterface
    {
        $apiKey    = trim((string) ($settings['api_key'] ?? ''));
        $parameter = trim((string) ($settings['api_key_parameter'] ?? '')) ?: static::DEFAULT_API_KEY_PARAMETER;

        return $apiKey !== '' ? new ApiKeyClient($http, $parameter, $apiKey) : $http;
    }
}
