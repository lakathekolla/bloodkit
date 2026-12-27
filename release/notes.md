# BloodKit v0.2.0-alpha.1

First tagged experimental source prerelease. MIT licensed, independent of Anomaly and Laravel. Upstream notices are retained.

- Filtered signed int32 sum and count, arrays and native-endian packed buffers.
- PHP reference fallback, optional FFI, opt-in isolated worker with bounded input, timeout and protocol validation.
- PHP 8.2–8.4 tests; Laravel 12/13 PHP integration and Laravel 12 FFI integration.
- Standalone C ABI and worker tests; exploratory Linux x86_64 benchmarks.
- Blood v0.0.25 compiler and Clang required for native source builds. No prebuilt libraries are included.
- Experimental: no production or cross-platform native support claims, no Packagist registration yet. See docs/ and SECURITY.md.

The release workflow runs the complete CI suite before creating this tag and prerelease.