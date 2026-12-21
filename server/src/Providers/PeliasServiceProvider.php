<?php

namespace Fleetbase\Pelias\Providers;

use Fleetbase\FleetOps\Support\Geocoding\GeocoderProviderDescriptor;
use Fleetbase\FleetOps\Support\Geocoding\GeocoderProviderRegistry;
use Fleetbase\Pelias\Support\PeliasGeocoder;
use Illuminate\Support\ServiceProvider;

/**
 * Adds Pelias to the geocoders a system administrator can choose under
 * Admin -> Platform -> Maps and routing.
 */
class PeliasServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // A Fleet-Ops from before the geocoder provider registry has nothing
        // to register with; the extension then does nothing.
        if (!class_exists(GeocoderProviderRegistry::class) || !class_exists(GeocoderProviderDescriptor::class)) {
            return;
        }

        $this->callAfterResolving(GeocoderProviderRegistry::class, function (GeocoderProviderRegistry $registry) {
            $registry->register(new GeocoderProviderDescriptor(PeliasGeocoder::descriptor()));
        });
    }
}
