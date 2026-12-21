> v0.0.1 ~ "Pelias as a geocoder for Fleet-Ops"

---
## Highlights

- **Pelias is a geocoding provider.** Choose it under System admin → Platform → Maps & routing → Geocoder.
- **Any Pelias server.** Set the Server URL to your own server or a hosted service. A trailing `/v1` is removed.
- **Optional API key** for hosted services, sent as a query parameter you can name (`api_key` by default). It is stored encrypted and never sent back to the console.

## Requirements

- Fleetbase v0.10.0 or later with Fleet-Ops. On earlier versions the extension installs but does nothing.
- PHP 8.2 or later.
