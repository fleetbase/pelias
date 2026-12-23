Pelias is an open-source geocoder that combines several open data sources. With this extension Fleet-Ops uses it for every address search, address-to-coordinates lookup and coordinates-to-address lookup, instead of Google.

## What it does

- **Any Pelias server.** Your own, or a hosted service such as Geocode Earth.
- **Languages.** Results come back in the language Fleetbase is set to, when the server has names in that language.
- **Test lookup.** Try an address with the settings before you save them. A wrong or missing key shows here.
- **API key.** For hosted services that ask for one. It is stored encrypted and never sent back to the console.

## What you need

- Fleetbase 0.10.0 or later, with Fleet-Ops.
- A Pelias server: your own, or an account with a hosted service. There is no free public server.

## What is not supported

- Keyword search near a point, such as a business name close to a driver. It is answered as a plain address search. Saved places are searched as always.
- Maps and routing. This extension only looks up addresses and coordinates; the map and the routing engine have their own settings.

Follow the terms of the data your Pelias server was built from. OpenStreetMap data is © OpenStreetMap contributors under the ODbL.

The Pelias name belongs to the Pelias project and is used here only to identify it. This extension is made by Fleetbase and is not affiliated with or endorsed by the Pelias project.
