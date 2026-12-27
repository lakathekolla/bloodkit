"""Black-box subprocess and input validation tests (stdlib only)."""
import pathlib
import random
import struct
import subprocess
import sys

worker = pathlib.Path(sys.argv[1]).resolve()

def invoke(op, minimum, data):
    return subprocess.run([str(worker), op, str(minimum)], input=data,
                          capture_output=True, timeout=10, check=False)

def packed(values):
    return struct.pack(f"<{len(values)}i", *values)

def check(op, values, minimum):
    filtered = [v for v in values if v >= minimum]
    expected = sum(filtered) if op == "sum" else len(filtered)
    result = invoke(op, minimum, packed(values))
    assert result.returncode == 0 and result.stdout == f"{expected}\n".encode(), result

rng = random.Random(42)
cases = [([], 0), ([-2**31, 2**31-1, -1, 0], -2**31),
         ([2**31-1] * 2, 0), ([-2**31] * 2, -2**31),
         ([10, -3, 20, 7], 10), ([1] * 1_000_000, 1)]
cases += [([rng.randint(-100, 100) for _ in range(rng.randrange(100))],
           rng.randint(-100, 100)) for _ in range(30)]
for op in ["sum", "count"]:
    for values, minimum in cases:
        check(op, values, minimum)
for op, minimum, data in [("unknown", 0, b""), ("sum", "bad", b""),
                           ("count", 2**31, b""), ("sum", -2**31-1, b""),
                           ("sum", 0, b"abc"), ("count", 0, b"\0" * 4_000_004)]:
    result = invoke(op, minimum, data)
    assert result.returncode != 0 and not result.stdout and result.stderr, result
print(f"PASS: {2*len(cases)} worker correctness cases and 6 invalid-input cases")
