> v0.1.0 ~ "Pelias as a geocoder for Fleet-Ops"

---
## Highlights

- **Pelias is a geocoding provider.** Choose it under System admin → Platform → Maps & routing → Geocoder.
- **Any Pelias server.** Set the Server URL to your own server or a hosted service. A trailing `/v1` is removed.
- **In the Extensions Registry.** Install it from the Extensions page of the console. It is server-only, so installing it never rebuilds the console.
- **Optional API key** for hosted services, sent as a query parameter you can name (`api_key` by default). It is stored encrypted and never sent back to the console.

## Requirements

- Fleetbase v0.10.0 or later with Fleet-Ops. On earlier versions the extension installs but does nothing.
- PHP 8.2 or later.

## Need help?

- [GitHub Discussions](https://github.com/fleetbase/fleetbase/discussions)
- [Discord](https://discord.gg/HnTqQ6zAVn)
