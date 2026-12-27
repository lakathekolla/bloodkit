# LakruoneX BloodKit

An independent, community-driven toolkit for integrating the [Blood programming language](https://github.com/anomalyco/blood) with other ecosystems.

**Experimental · MIT · Contributions welcome**

BloodKit starts with Blood Core, a PHP/Laravel native-computation bridge. It is not the official Blood SDK, is not affiliated with Anomaly or Laravel, and is not the unrelated Python package named bloodkit.

## Packages

| Package | Registry | Status |
| --- | --- | --- |
| `lakruonex/blood-core` | Composer / Packagist | 0.2 alpha source; Packagist submission pending |
| `@lakruonex/bloodkit` | npm | Proposed future Node.js binding; not implemented or published |

## Quick start

See [GitHub Releases](https://github.com/lakathekolla/bloodkit/releases) for tagged experimental source releases. Packagist registration is separate and pending. Native binaries are not included in the source release.

Requires 64-bit PHP 8.2+. Native support additionally requires Blood v0.0.25 and Clang. Read [getting started](docs/getting-started.md) for installation, supported platforms, PHP fallback and Laravel examples.

```sh
git clone https://github.com/lakathekolla/bloodkit.git
cd bloodkit
composer install
composer test
./bin/build-native.sh
BLOOD_REQUIRE_NATIVE=1 php -d ffi.enable=true tests/run.php
```

```php
require 'vendor/autoload.php';

$engine = new LakruoneX\Blood\Engine('auto');
echo $engine->sumAtLeast([10, -3, 20, 7], 10); // 30
echo $engine->sumPackedInt32(pack('l*', 10, -3, 20, 7), 10); // 30
echo $engine->countAtLeast([10, -3, 20, 7], 10); // 2
```

Auto mode keeps normal PHP arrays in PHP and uses native FFI for already-packed buffers when available. The initial Linux benchmark found approximately 10.88x faster packed-buffer processing at 1 million items; array conversion made FFI slower (0.86x). See [benchmark methodology](docs/benchmarks.md) and raw measurements. These are not full-application speedups.

**Pre-alpha dependency:** native FFI crashes are not contained by PHP fallback. The optional worker backend offers process isolation; see [worker](docs/worker.md). Do not use in production without security and platform validation. [Security guidance](SECURITY.md).

## Documentation

- [Documentation index](docs/README.md)
- [Getting started and Laravel](docs/getting-started.md)
- [Architecture and ABI](docs/architecture.md)
- [API reference](docs/api.md)
- [Development and testing](docs/development.md)
- [Benchmarks](docs/benchmarks.md)
- [Roadmap](docs/roadmap.md)
- [AI coding agent skill](skills/bloodkit/SKILL.md)

## Join us

Developers from every background are welcome. Fork the repository, run tests, open an issue, improve documentation, propose a new binding or submit a pull request. See [contributing](CONTRIBUTING.md) and our [code of conduct](CODE_OF_CONDUCT.md).

## License and attribution

BloodKit's original code is MIT licensed. The upstream Blood project is MIT licensed by Anomaly; its original notices are retained in [licenses/blood](licenses/blood/). See [credits](CREDITS.md) and [third-party notices](THIRD-PARTY-NOTICES.md). The upstream compiler is not bundled.
