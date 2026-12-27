# Security policy

BloodKit is experimental and has no production support commitment. Treat native libraries and build tools as trusted code. Report suspected vulnerabilities privately using GitHub private vulnerability reporting if enabled; otherwise contact the maintainer privately before sharing exploit details. Include a minimal reproduction, version, platform and impact.

Never accept an FFI library path from untrusted input. Do not globally enable FFI on shared PHP-FPM infrastructure. A missing or disabled FFI binding can fall back to PHP, but native memory faults or process crashes cannot be caught this way. Isolated workers and secure preloading are future design work.
