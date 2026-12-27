# Development and testing

Fork, clone, branch and read CONTRIBUTING.md. Use Blood v0.0.25, 64-bit PHP and Clang; inspect native/.blood-version before upgrading. Native build runs blood test, blood check, blood lint and generates the cdylib and C header. Never commit dist/ output.

```sh
php tests/run.php
php -d ffi.enable=false tests/run.php
./bin/build-native.sh
BLOOD_REQUIRE_NATIVE=1 php -d ffi.enable=true tests/run.php
php -d ffi.enable=true benchmarks/run.php
```

The PHP test harness verifies fallback, strict native failure, fixed inputs, invalid inputs and deterministic randomized parity. Strict mode must fail if native initialization is unavailable. Add regression tests for changes; do not rely on benchmarks for correctness. Verify new APIs on both drivers and include input/output examples and error semantics in docs/api.md.
Keep documentation with code. Track compatibility, ABI changes, version pins and changelog; review upstream notices before changing versions. For a release, verify clean builds, test supported runtimes, review dependencies, document limitations and obtain maintainer approval before publishing.
