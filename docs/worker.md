# BloodKit worker (experimental CLI)

Use a process boundary when you need to contain native faults to a dedicated child. This is a single-operation tool, not a persistent server or an existing PHP driver. The application should supervise process exit, set a time limit, cap input and output, and avoid shell interpolation. A native crash can still terminate the worker; this is not a sandbox or a substitute for resource limits and OS isolation.

Build on the target machine:

```sh
./bin/build-native.sh
sh bin/build-worker.sh
python3 tests/worker.py dist/linux-x86_64/bloodkit-worker
```

Linux x86_64 validated locally. Other build targets need validation. Keep the shared library beside the worker executable in a trusted directory.

## Protocol

Command arguments: sum or count, then signed decimal int32 minimum. Standard input is zero to one million signed 32-bit integers encoded little-endian, with no header or trailing bytes. Empty input is valid. Standard output is one signed decimal integer followed by a newline. A nonzero exit status means the operation failed; do not use partial output. Standard error contains a diagnostic. No untrusted path or executable name is accepted via input.

Example (Linux x86_64):

```sh
python3 -c 'import struct,sys; sys.stdout.buffer.write(struct.pack("<4i",10,-3,20,7))' | dist/linux-x86_64/bloodkit-worker sum 10
# 30
```

The worker validates lengths, limits and the native ABI, then transfers ownership of no buffer; the allocation is released on normal return. It reads until EOF, so callers must close stdin and enforce timeouts. Tests cover boundaries, malformed data, over-limit input and randomized correctness. See [benchmark results](../benchmarks/worker-linux-x86_64.txt).
