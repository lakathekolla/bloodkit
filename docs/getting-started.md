# Getting started

## Requirements

64-bit PHP 8.2+, Composer for autoloading; ext-ffi and Blood v0.0.25 plus Clang 16+ for native builds. Linux x86_64 tested locally. Linux ARM64 and Apple Silicon build targets exist but are not verified. Other hosts can use the PHP fallback.
Install Blood by following the [pinned upstream instructions](https://github.com/anomalyco/blood/tree/v0.0.25), then check blood --version. Install Clang from your OS package manager.

```sh
git clone https://github.com/lakathekolla/bloodkit.git
cd bloodkit
composer install
php tests/run.php
./bin/build-native.sh
BLOOD_REQUIRE_NATIVE=1 php -d ffi.enable=true tests/run.php
```

For a local Laravel application, configure a Composer path repository pointing to your checkout:

```sh
composer config repositories.blood-core path /absolute/path/to/bloodkit
composer require lakruonex/blood-core:@dev
php artisan vendor:publish --tag=blood-config
```

If Composer cannot infer the version, configure the path repository options.versions mapping for lakruonex/blood-core to 0.2.0-alpha.1. No Packagist release exists yet. Composer installation is validated locally. Laravel 12.78.0 and 13.49.0 PHP-mode integration passed via [CI run 9](https://github.com/lakathekolla/bloodkit/actions/runs/52178913342), including package discovery, facade alias, config publishing and cached config. Laravel 12 FFI also passed [CI run 10](https://github.com/lakathekolla/bloodkit/actions/runs/52179228921).

```php
use LakruoneX\Blood\Laravel\Blood;
Blood::sumAtLeast([10, -3, 20, 7], 10); // 30
Blood::sumPackedInt32(pack('l*', 10, -3, 20, 7), 10); // 30
```

Set BLOOD_DRIVER=php, auto, ffi or worker in trusted environment config. BLOOD_LIBRARY may specify an administrator-controlled absolute path. Auto falls back when FFI initialization fails. Explicit ffi throws NativeUnavailable. Avoid globally enabling FFI on shared hosts. See [security](../SECURITY.md).

Troubleshooting: ensure Blood and Clang are in PATH; build on your target architecture; check PHP_INT_SIZE == 8 and extension_loaded('FFI'); for CLI tests enable FFI with -d ffi.enable=true; inspect fallbackReason(). Never download unknown shared libraries.

For optional isolated worker mode, run sh bin/build-worker.sh after the native build, then configure BLOOD_WORKER as a trusted absolute executable path. See [worker](worker.md).
