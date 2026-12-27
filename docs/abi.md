# Native C ABI (major version 1)

The generated C header in dist/ is authoritative for platform declarations. Build using the pinned Blood v0.0.25 toolchain and inspect the header. This interface is still experimental, not a stable 1.0 release.

| Symbol | C type signature | Availability |
| --- | --- | --- |
| lx_blood_abi_version | uint32_t (void) | Original v1 |
| lx_blood_sum_at_least | int64_t (const int32_t *, size_t, int32_t) | Original v1 |
| lx_blood_count_at_least | int64_t (const int32_t *, size_t, int32_t) | Additive 0.2 source |
| blood_last_trap_code | int32_t (void) | Blood runtime |

Check the version and trap code immediately after initialization and each native call. Trap status is not an arithmetic result. The count symbol is an optional additive feature: probe it separately for old v1 libraries; do not change the original symbol signatures. Incompatible future changes require a new major ABI or new symbols.

## Input and ownership

The wrapper API accepts at most one million signed int32 values, encoded in host byte order. The native exports assume a valid aligned readable buffer of at least the passed element count; foreign callers must enforce the same limit and never pass arbitrary addresses, invalid lengths or concurrently mutable buffers. For empty slices use a valid pointer and length zero. No native input pointer is retained after return. The result is a signed 64-bit integer, sum or count of items >= the minimum. Results are exact within the supported limit.

The native code cannot guarantee arbitrary pointer safety; caller validation is mandatory. Never accept a shared library path supplied by untrusted input. Dynamic loading executes code in the host process. Do not claim native crash recovery. No concurrent or foreign-thread lifecycle support is validated yet; inspect upstream runtime entry/leave semantics before implementing threaded SDKs.

## Verification

Build then run sh bin/test-native-abi.sh. This uses the generated header independently of PHP. The PHP test suite also exercises original library compatibility when BLOOD_LEGACY_LIBRARY points to a trusted old build. Only Linux x86_64 tested locally; other targets remain pending.
