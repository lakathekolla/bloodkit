# API reference

Namespace: LakruoneX\Blood.

| Method | Behavior |
| --- | --- |
| Engine(string driver = 'auto', ?string library = null) | Select backend; 64-bit PHP required |
| driver(): string | Selected available backend (php or ffi); auto arrays still use PHP |
| fallbackReason(): ?string | FFI initialization failure reason in auto mode |
| sumAtLeast(array values, int minimum = -2147483648): int | Sum list elements >= minimum |
| sumPackedInt32(string packed, int minimum = -2147483648): int | Same operation over native-endian signed int32 bytes |

All values and minimum must be signed int32, max 1,000,000 items (4,000,000 bytes). Empty input returns 0. Result is exact signed int64. Packed length must be divisible by four. Use PHP pack('l*', ...$values) for host-endian data; do not assume network byte order. Invalid input throws InvalidArgumentException. Explicit ffi unavailable throws Drivers\NativeUnavailable. PHP fallback does not catch native crashes.

Laravel facade mirrors engine methods. Example: sumAtLeast([10, -3, 20, 7], 10) returns 30. See [getting started](getting-started.md).
