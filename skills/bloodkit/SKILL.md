---
name: bloodkit
description: Develop and maintain LakruoneX BloodKit PHP and native Blood bindings safely.
---
# BloodKit development skill

Read docs/README.md, docs/api.md and docs/architecture.md. For Blood syntax and compiler commands, consult the pinned upstream Blood v0.0.25 source and its own skill/documentation; BloodKit does not replace those instructions.

- Source: native/lib.blood, native/package.blood, src/, config/.
- Build: ./bin/build-native.sh (runs Blood test, check, lint, and builds a local cdylib/header).
- Tests: php tests/run.php; BLOOD_REQUIRE_NATIVE=1 php -d ffi.enable=true tests/run.php.
- Benchmark: php -d ffi.enable=true benchmarks/run.php.
- Add matching behavior to native and PHP drivers, including boundary and malformed input tests. Update ABI version if the binary contract changes.
- Preserve strict input limits, fallback semantics and trusted native library paths.
- Document API, usage, compatibility, tests, known limitations and performance evidence. Update CHANGELOG.md and preserve licenses.
- Do not publish registries or binaries without maintainer approval.
