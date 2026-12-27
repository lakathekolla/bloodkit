# Changelog

## 0.2.0-alpha.1 (experimental source)
- Add filtered signed int32 count for array and packed inputs, native and PHP.
- Keep original ABI v1 sum compatible; auto count falls back when the count symbol is absent.
- Add standalone C ABI tests, expanded fallback/validation/randomized tests and count benchmark.

- Add bounded one-shot native worker CLI, correctness and invalid-input tests, measured process latency.
- Add real Laravel 12/13 integration CI (both passed) and validate Composer installation locally.
- Add opt-in process-isolated PHP worker backend with timeout and protocol validation.

## 0.1.0 (prototype; source only)
- PHP engine with auto, php and ffi modes.
- Signed int32 filtered sums for arrays and native-endian packed buffers.
- Blood C ABI, PHP fallback, Laravel provider and facade.
- Native tests, PHP parity and validation tests, benchmark script and Linux measurements.
- Public documentation, contribution guidance and upstream attribution.

Not a stable release. Composer registry, npm, cross-platform builds remain future work. Laravel 12/13 PHP mode and Laravel 12 FFI passed CI.
