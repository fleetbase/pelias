<p align="center">
    <a href="https://pelias.io"><img src="https://raw.githubusercontent.com/pelias/design/master/logo/pelias_github/Github_markdown_hero.png" alt="Pelias" height="100" /></a>
</p>
<p align="center">
    <strong>Pelias for Fleetbase</strong>
</p>
<p align="center">
    Geocode with a <a href="https://pelias.io">Pelias</a> server, with no Google account.
</p>

---

## Overview

This extension adds [Pelias](https://pelias.io), an open-source geocoder built on open data, as a geocoding provider for [Fleetbase](https://github.com/fleetbase/fleetbase) Fleet-Ops. Use your own Pelias server or a hosted Pelias service.

Once installed, Pelias appears as a choice under **System admin → Platform → Maps & routing → Geocoder**. Every address search, address-to-coordinates lookup and coordinates-to-address lookup in Fleet-Ops then goes through it.

Free and open source, under the AGPL-3.0 license.

## Requirements

* Fleetbase v0.10.0 or later, with Fleet-Ops installed. Earlier versions have no geocoder registry; on those the extension installs but does nothing.
* PHP 8.2 or later

## Installation

**From the console.** Open **Extensions**, find **Pelias** and choose **Install**.

**With Composer.** In the `api/extensions` directory of a source install, where Fleetbase's registry is already set up:

```bash
composer require fleetbase/pelias-api
```

There is nothing to build for the console.

## Setup

1. Sign in as a system administrator and open **System admin → Platform → Maps & routing**.
2. Under **Geocoder**, choose **Pelias**.
3. Fill in the settings below.
4. Use **Test lookup** to try an address before saving.
5. Save.

| Setting | Required | Default | What it is |
| --- | --- | --- | --- |
| Server URL | Yes | | The address of the Pelias API, without `/v1`. A trailing `/v1` is removed for you. |
| API key | No | | Only for a hosted server that asks for one. Stored encrypted and never sent back to the console. |
| API key parameter | No | `api_key` | The query parameter the server expects the API key in. |

### Choosing a server

There is no free public Pelias server, so the Server URL has no default.

**Your own server.** The [Pelias Docker projects](https://github.com/pelias/docker) set one up for a city, a country or the planet. Enter the address of its API service as the Server URL, for example `http://pelias.internal:4000`.

**A hosted service.** [Geocode Earth](https://geocode.earth), run by the Pelias maintainers, is one. Enter the service's base address as the Server URL and your key as the API key. The default `api_key` parameter is the one Pelias itself uses.

### What to expect

* **Addresses and coordinates both work.** Creating a place from an address, importing orders with addresses, and dropping a pin on the map all use Pelias.
* **Keyword search around a point is not available.** A search for a keyword near a location (a business name near a driver, for example) is answered as a plain address search, without the nearby results Google gives. Saved places are searched as always.
* **Results come back in the language set for Fleetbase** when the server has names in that language. The language is sent as the `Accept-Language` header.
* **Wrong or missing key.** The lookup fails with "Invalid or missing api key". **Test lookup** shows it before you save.
* **Attribution.** Follow the terms of the data your Pelias server was built from. For OpenStreetMap data that is © OpenStreetMap contributors under the [ODbL](https://www.openstreetmap.org/copyright).

## Development

This is a server-only extension: there is no Ember engine, because Fleet-Ops draws the settings form from the fields the provider declares.

```bash
composer install
```

```bash
composer test
```

`composer test` runs the code style check (`composer test:lint`), static analysis (`composer test:types`) and the unit tests (`composer test:unit`). `composer lint` fixes code style.

The tests need neither Fleet-Ops nor a geocoding server. They use recorded responses, and stand-ins for the two Fleet-Ops registry classes in `server/stubs/fleetops.php` when Fleet-Ops is not installed.

```
├── server
│   ├── src
│   │   ├── Http/ApiKeyClient.php            adds the API key to each request
│   │   ├── Providers/PeliasServiceProvider.php registers the provider with Fleet-Ops
│   │   └── Support/PeliasGeocoder.php          the settings fields and the geocoder factory
│   ├── stubs                                Fleet-Ops stand-ins for tests and static analysis
│   └── tests
├── docs/listing.md                          the text of the registry listing
├── composer.json
└── extension.json
```

## How it works

Fleet-Ops keeps a registry of geocoding providers. This extension's service provider adds one entry to it:

```php
$this->callAfterResolving(GeocoderProviderRegistry::class, function (GeocoderProviderRegistry $registry) {
    $registry->register(new GeocoderProviderDescriptor(PeliasGeocoder::descriptor()));
});
```

The descriptor names the provider, lists its settings fields, and gives a factory that builds a [geocoder-php](https://github.com/geocoder-php/pelias-provider) provider from the saved settings. Fleet-Ops does the rest: it renders the form, stores the settings (secrets encrypted), applies the request timeout, and sends every address and coordinate lookup through the chosen provider.

The same pattern works for any geocoder. To add another, copy this repository and change the descriptor.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Bug reports and pull requests are welcome.

## License

[AGPL-3.0-or-later](LICENSE.md). Free to use, change and share under its terms.

The Pelias name and logo belong to the Pelias project and are shown here only to identify it. This extension is made by Fleetbase and is not affiliated with or endorsed by the Pelias project.
