# Benchmarks

See [raw results](../benchmarks/result-linux-x86_64.txt). Local Linux x86_64 prototype, Blood v0.0.25, PHP 8.4.29 CLI. 15 runs per case, median. Reproduce via php -d ffi.enable=true benchmarks/run.php.

At 1,000,000 items: PHP arrays 35.507 ms vs FFI arrays 41.303 ms (0.86x); already-packed PHP 54.583 ms vs FFI 5.017 ms (10.88x). Packed-input conversion excluded on both sides; never compare packed and array results as if equivalent. Native acceleration is workload-dependent; no generalized Laravel speedup is established. Record CPU, OS, PHP, Blood, flags, input sizes and repeated timings when contributing measurements.

Filtered count: reproduce with php -d ffi.enable=true benchmarks/count.php. See [count measurements](../benchmarks/count-linux-x86_64.txt). Array runs include validation and marshaling; prepacked runs exclude packing for both. The same input and threshold are used for both drivers, verified against an independent reference.

Worker latency: [local measurements](../benchmarks/worker-linux-x86_64.txt) include process startup and pipe transfer, exclude packing, and use 15-run medians. Reproduce with python3 benchmarks/worker.py dist/linux-x86_64/bloodkit-worker. It is not directly comparable to in-process FFI.
