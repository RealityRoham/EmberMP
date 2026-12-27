# Build EmberMP from a checkout

[Release files](https://github.com/RealityRoham/EmberMP/releases) · [Running a test server](README.md#first-start) · [Test procedures](VALIDATION.md)

## 1. Prepare PHP

Use Git, Composer 2 and a 64-bit thread-safe [PM5 PHP binary](https://github.com/pmmp/PHP-Binaries/releases). The Linux test build used PHP 8.4.16. Verify that both PHP and Composer use this runtime. If needed, replace each Composer invocation with `/path/to/php /path/to/composer.phar`.

```bash
git clone https://github.com/RealityRoham/EmberMP.git
cd EmberMP
git checkout v5.53.1-ember.2
php -v
php -m
```

Omit checkout to follow main. The release tag points at the exact source used for Preview 2. Run `git submodule update --init --recursive` for the upstream PHP build scripts, DevTools and ExamplePlugin. Building the server archive itself does not use those test and example directories.

## 2. Install locked dependencies

```bash
composer install --no-dev --classmap-authoritative --prefer-dist
composer check-platform-reqs --no-dev
```

NetherNet needs ext-webrtc. For a RakNet-only test runtime missing **only** that extension, append `--ignore-platform-req=ext-webrtc` to the install command. Confirm that the platform check reports no other missing requirements. Keep the lockfile. Repeat install after changing revisions so the loader and build metadata agree.

## 3. Package and inspect

```bash
php -dphar.readonly=0 build/server-phar.php --git="$(git rev-parse HEAD)" --build=2 --out="$PWD/PocketMine-MP.phar"
sha256sum PocketMine-MP.phar
php tests/ember/light.php
```

The archive contains generated classes, resources, source and production dependencies. File timestamps can change a rebuild's checksum. Compare the published checksum to the published binary. For local builds, record the digest of your own output.

## 4. Work on the source

Switch to main, then run `composer install` with development dependencies for PHPUnit and PHPStan. Remove development dependencies with the production install before packaging again. Keep runtime data in a separate directory and use a disposable world for [circuit tests](VALIDATION.md).

The site is static. Preview it with `python3 -m http.server 8000 --directory docs --bind 127.0.0.1` and open [localhost](http://127.0.0.1:8000/). The Persian view is available at [localhost in Persian](http://127.0.0.1:8000/?lang=fa).
