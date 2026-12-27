# Development and testing

Fork, clone, branch and read CONTRIBUTING.md. Use Blood v0.0.25, 64-bit PHP and Clang; inspect native/.blood-version before upgrading. Native build runs blood test, blood check, blood lint and generates the cdylib and C header. Never commit dist/ output.

```sh
php tests/run.php
php -d ffi.enable=false tests/run.php
./bin/build-native.sh
sh bin/test-native-abi.sh
BLOOD_REQUIRE_NATIVE=1 php -d ffi.enable=true tests/run.php
php -d ffi.enable=true benchmarks/run.php
```

The independent C ABI smoke test uses the generated C header to verify version, signed bounds, empty slices, filtered sums and trap checks without PHP. It has been validated locally on Linux x86_64; other build targets remain unverified.

The PHP test harness verifies fallback, strict native failure, fixed inputs, invalid inputs and deterministic randomized parity. Strict mode must fail if native initialization is unavailable. Add regression tests for changes; do not rely on benchmarks for correctness. Verify new APIs on both drivers and include input/output examples and error semantics in docs/api.md.
Keep documentation with code. Track compatibility, ABI changes, version pins and changelog; review upstream notices before changing versions. For a release, verify clean builds, test supported runtimes, review dependencies, document limitations and obtain maintainer approval before publishing.

## Integration testing

Use sh bin/test-laravel.sh '^12.0' (or '^13.0') for a disposable real Laravel application. The script installs the local Composer package as a copy and checks discovery, singleton, config, facade aliases, sum/count and cached configuration under PHP fallback. It requires Composer, PHP 8.4 and network access to dependencies. CI runs both versions. Local Laravel dependency downloads were blocked, but [GitHub Actions run 9](https://github.com/lakathekolla/bloodkit/actions/runs/52178913342) verified Laravel 12.78.0 and 13.49.0 in PHP mode, including cached config.
