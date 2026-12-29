<img src=".github/logo.png" align="right" width="128" alt="PersonaSkin logo">

# PersonaSkin

[![Build](https://github.com/newlandpe/PersonaSkin/actions/workflows/build.yml/badge.svg?branch=main)](https://github.com/newlandpe/PersonaSkin/actions/workflows/build.yml)

A lightweight PocketMine-MP 5 plugin that preserves Bedrock Persona skins instead of replacing them with solid-color placeholders.

## Features

- **Preserves Persona `SkinData`:** Caches the original `SkinData` (texture, pieces, tint colors, and flags) using a `WeakMap<Skin, SkinData>` so Persona skins are forwarded intact without memory leaks.
- **Zero Configuration:** Works immediately out of the box with no config files required.
- **Early Initialization:** Loads on `STARTUP` so the custom `PersonaSkinAdapter` is registered before players join.
- **Clean Restore:** Restores the original `SkinAdapter` when the plugin is disabled.

## Installation

Install PersonaSkin on your PocketMine-MP server by following these steps:

1. Download the latest `PersonaSkin.phar` from the [Build](https://github.com/newlandpe/PersonaSkin/actions/workflows/build.yml) workflow artifacts or [Releases](https://github.com/newlandpe/PersonaSkin/releases).
2. Place `PersonaSkin.phar` into the `plugins/` folder of your PocketMine-MP server.
3. Restart your server.

## Contributing

Contributions are welcome and appreciated! Here's how you can contribute:

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

Please make sure to update tests as appropriate and adhere to the existing coding style.

## License

This project is licensed under the CSSM Unlimited License v2.0 (CSSM-ULv2). Please note that this is a custom license. See the [LICENSE](LICENSE) file for details.
