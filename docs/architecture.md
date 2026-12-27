# Architecture

PHP callers (including Laravel facade) call Engine, which validates input and selects PHP or FFI. FfiDriver loads the generated shared library and checks ABI version. PhpDriver supplies a portable reference implementation. Auto uses PHP for arrays and native for packed buffers when available.

Native source lives in native/lib.blood; exports and package metadata in native/package.blood. Build script produces platform-specific dist/ artifacts, including a generated C header. The native ABI exports lx_blood_abi_version, lx_blood_sum_at_least and the additive lx_blood_count_at_least; the runtime also exposes blood_last_trap_code, checked after native calls. Inspect the generated header for exact declarations. Keep the version, symbol names, argument types, ownership and validation synchronized with src/Drivers/FfiDriver.php. No native buffer is retained across calls; PHP owns the input allocation. Native failures can crash the process: fallback covers initialization failures only.

Future ecosystem bindings should share documented versioned ABI semantics rather than depend on PHP. Node native addon, WASM, mobile wrappers are proposals, not existing capabilities.

See [ABI contract](abi.md) for symbol signatures, versioning, safety and compatibility.

A separate one-operation process, [bloodkit-worker](worker.md), accepts bounded little-endian data and returns a decimal result. Its process boundary isolates a native crash from a supervising caller, but it is not a security sandbox. PHP Engine supports explicit worker mode through WorkerDriver; auto remains PHP/FFI only.
