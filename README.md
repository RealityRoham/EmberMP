<p align="center"><a href="https://realityroham.github.io/EmberMP/"><img src="docs/assets/watchtower.webp" alt="EmberMP • a beacon above a voxel valley at dusk" width="100%"></a></p>

# EmberMP

A community fork of **PocketMine-MP** for Minecraft Bedrock. Build a test world, wire a lamp and refresh active plugins from the console.

[**Download Preview 2**](https://github.com/RealityRoham/EmberMP/releases/download/v5.53.1-ember.2/PocketMine-MP.phar) · [Checksums and releases](https://github.com/RealityRoham/EmberMP/releases) · [Website](https://realityroham.github.io/EmberMP/) · [راهنمای فارسی](https://realityroham.github.io/EmberMP/?lang=fa) · [Test report](VALIDATION.md)

> [!WARNING]
> Both builds are experimental. Use a copy of your world and plugin data. Preview 2 targets Bedrock 26.70 with the PocketMine 5.53.1 development API. Test plugin compatibility before opening a public server.

| Build | What you can try |
| --- | --- |
| [Preview 2](https://github.com/RealityRoham/EmberMP/releases/tag/v5.53.1-ember.2) | All lighting changes, timed reload, dust, lamps, repeaters and basic comparator logic |
| [Preview 1](https://github.com/RealityRoham/EmberMP/releases/tag/v5.53.1-ember.1) | Sky and block light, propagation pruning and cache accounting |

## First start

1. Install a [PM5 PHP runtime](https://github.com/pmmp/PHP-Binaries/releases) with the required native extensions. The test machine ran 64-bit Linux and PHP 8.4 ZTS using RakNet.
2. Save the PHAR and its matching SHA256SUMS in a new directory. On Linux, run `sha256sum -c SHA256SUMS`.
3. With the PM5 binary on PATH, run `php PocketMine-MP.phar --no-wizard`. The initial development-build check can stop the process after creating the configuration.
4. In `pocketmine.yml`, set `enable-dev-builds: true` **under settings** in this test directory. Repeat the command. Use `status` to check the running server and `stop` to shut it down.

## What happens during live reload?

An operator can type `/reload 10` in game or `reload 10` in the console. The permission is `pocketmine.command.reload`. Supply one integer between 1 and 3600. The number sets the countdown. Actual work begins at the next tick after the deadline and can take longer with heavy plugins.

- The core keeps ticking and leaves active worlds and network sessions open. Only one countdown can run at a time.
- The server stages the pack stack, whitelist and server configuration and checks existing plugin YAML files. Invalid packs abort the refresh before plugins are disabled.
- Active plugins shut down in reverse enable order. The server reloads existing config files, re-enables plugins in order and refreshes available commands. Check console errors for failures. Plugin side effects cannot be rolled back.
- A plugin can still disconnect players, hold stale state or block the main thread. A real Bedrock player session has yet to be verified. Test each plugin on a staging server.

**Restart the process** after changing PHP code, plugin files, network bindings, workers or other startup settings. Online clients receive changed resource packs on reconnect.

## Try a circuit

Place a redstone block, two pieces of dust and a lamp in a line on stone. The dust should read 15 and 14. Remove the source and the lamp should go dark after its scheduled delay. The [test fixture](tests/ember/CircuitProbe.php) also exercises stepped wire and directional components.

This preview implements a subset of Bedrock redstone. Indirect conduction, pistons, torch inversion, container comparators and exact short pulse behaviour are outside the tested scope.

## Development

[Build from source](BUILDING.md) · [Contributing](CONTRIBUTING.md) · [Source history](https://github.com/RealityRoham/EmberMP/commits/main/) · [Upstream README](UPSTREAM.md)

Based on [RoyalLandMc/PocketMine-MP](https://github.com/RoyalLandMc/PocketMine-MP/tree/d748a1f189e6972efc63471592d927f6f4381faf), with the original history, notices and submodule references preserved. Thanks to the PocketMine, NetherGames, Axolotl and RoyalLand contributors. Distributed under [LGPL-3.0](LICENSE). Independent of Mojang and Microsoft.

The site uses original AI-generated voxel artwork. [Jersey 10](docs/assets/Jersey10-OFL.txt) and [Vazirmatn](docs/assets/Vazirmatn-OFL.txt) ship under the SIL Open Font License.
