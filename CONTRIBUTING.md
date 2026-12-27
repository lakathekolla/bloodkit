# Contributing

Everyone is invited to fork and improve BloodKit. No prior approval is required for ordinary bug fixes or docs; discuss substantial API, ABI, licensing and package changes in an issue first.

1. Fork on GitHub, clone your fork and create a feature branch.
2. Read [development](docs/development.md), [architecture](docs/architecture.md) and [agent skill](skills/bloodkit/SKILL.md).
3. Build and run both PHP and strict native test paths. Add regression tests for every behavior change.
4. Keep PHP and native implementations equivalent; preserve existing APIs and ABI or propose a versioned change. Never bypass input validation.
5. Update API docs, changelog, credits/third-party notices where appropriate. Include reproducible benchmark methodology for performance claims.
6. Open a pull request describing the motivation, changes, tests, platform/toolchain and known limitations. Maintain a respectful discussion.

Use original or properly licensed code only. By contributing, you agree your original contribution may be distributed under the repository MIT license. Do not commit credentials, production data, generated binaries or unreviewed dependencies.
