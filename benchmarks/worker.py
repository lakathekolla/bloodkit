"""Measure end-to-end worker latency including process launch and input transfer."""
import pathlib
import statistics
import struct
import subprocess
import sys
import time

worker = pathlib.Path(sys.argv[1]).resolve()
for size in (1000, 100000, 1000000):
    data = struct.pack(f"<{size}i", *([1] * size))
    for operation in ("sum", "count"):
        times = []
        for _ in range(15):
            start = time.perf_counter_ns()
            result = subprocess.run([str(worker), operation, "1"], input=data,
                                    capture_output=True, check=True, timeout=10)
            times.append((time.perf_counter_ns() - start) / 1e6)
            assert result.stdout == f"{size}\n".encode()
        print(f"{size:7d} items | {operation:5s} | median {statistics.median(times):8.3f} ms")
