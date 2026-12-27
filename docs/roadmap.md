# BloodKit ecosystem roadmap

Goal: make Blood-powered native processing accessible through public, independently maintainable SDKs and useful standalone tools. BloodKit is independent from Anomaly and Laravel. All new work requires appropriate attribution, tests and documentation.

## Milestones

| Version target | Scope | Status |
| --- | --- | --- |
| 0.1 | Public source, MIT, upstream credits, PHP/FFI prototype and contributor docs | Completed (source only) |
| 0.2 | Reusable ABI, checked buffers, reference parity, numeric/data processing modules | In progress |
| 0.3 | Verified PHP and Laravel integration; Packagist release | Laravel 12/13 PHP + Laravel 12 FFI verified; registry pending |
| 0.4 | Reproducible multi-platform native artifacts, verification and distribution | Planned |
| 0.5 | Node.js/TypeScript SDK and npm release | Planned |
| 0.6 | Python, Go, Rust, .NET, Ruby, Java, C/C++ SDKs/registries | Planned |
| 0.7 | Swift, Kotlin, Flutter, Capacitor and React Native | Feasibility pending |
| 0.8 | WebAssembly/browser and original CLI/file/data/search tools | Feasibility pending |
| 0.9 | Security/stability/compatibility and release review | Planned |
| 1.0 | Verified supported public ecosystem | Planned |

## Native core and modules

Versioned C ABI, buffer ownership, limits, errors, thread lifecycle, crash isolation and safe data conversion. Expand math, collection, statistics, CSV, JSON, string, search, hash, compression, images and structured data operations in measured increments. Use established audited algorithms/dependencies where applicable. Preserve fallbacks and API compatibility. Benchmark like-for-like workloads, including conversion costs.

## Package registry plan

Publish each validated experimental SDK when ready; do not wait for 1.0. Proposed names require availability and ownership verification. A workflow, tag or source checkout alone is not registry availability.

| SDK | Registry | Candidate name |
| --- | --- | --- |
| PHP/Laravel | Packagist | lakruonex/blood-core |
| Node.js | npm | @lakruonex/bloodkit |
| Python | PyPI | lakruonex-bloodkit |
| Rust | crates.io | lakruonex-bloodkit |
| .NET | NuGet | LakruoneX.BloodKit |
| Go | Go modules | bloodkit-go (module path to be verified) |
| Ruby | RubyGems | lakruonex-bloodkit |
| Java/Kotlin | Maven Central | io.github.lakathekolla:bloodkit |
| C/C++ | Conan/vcpkg | bloodkit (distinct name if necessary) |
| Swift/iOS | Swift Package Manager | BloodKit |
| Flutter | pub.dev | lakruonex_bloodkit |
| Capacitor | npm | @lakruonex/capacitor-bloodkit |
| React Native | npm | @lakruonex/react-native-bloodkit |
| WASM | npm | @lakruonex/bloodkit-wasm |
| CLI | Homebrew/GitHub Releases | bloodkit (availability pending) |

## Release gates

- Clean install, unit/integration/native-reference parity and negative tests.
- Verified platform matrix, versioned ABI, reproducible artifacts and checksums.
- Accurate benchmarks, documentation, examples, changelog, credits and licenses.
- Actual public registry installation verified; no secrets in repository.
- Confirm upstream compiler/runtime feasibility before promising mobile, platform or WASM support.
- Keep public status current and mark blocked/unsupported targets explicitly.

## Maintenance

Keep language-specific instructions, generated ABI references, security guidance and AI agent skills versioned with source. Invite forks, issues and pull requests. Follow a staged monorepo migration if useful, preserving existing Composer install paths and history. Do not mark the ecosystem complete until supported public packages and release gates are verified.
