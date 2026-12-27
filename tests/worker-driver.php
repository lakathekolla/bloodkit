<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

use LakruoneX\Blood\Engine;
use LakruoneX\Blood\Drivers\WorkerDriver;
use LakruoneX\Blood\Drivers\NativeUnavailable;

$workerPath = $argv[1] ?? throw new InvalidArgumentException('Pass worker executable path');
$engine = new Engine('worker', worker: $workerPath);
$reference = new Engine('php');
function check(mixed $expected, mixed $actual): void {
    if ($expected !== $actual) throw new RuntimeException('Worker parity mismatch');
}
check('worker', $engine->driver());
mt_srand(42);
$cases = [[], [PHP_INT_SIZE === 8 ? -2147483648 : -2147483647, 2147483647], [10, -3, 20, 7], array_fill(0, 1000000, -2147483648)];
for ($i = 0; $i < 25; $i++) {
    $values = [];
    for ($j = 0, $n = mt_rand(0, 50); $j < $n; $j++) $values[] = mt_rand(-100, 100);
    $cases[] = $values;
}
foreach ($cases as $values) {
    foreach ([-2147483648, 0, 10, 2147483647] as $minimum) {
        $packed = pack('l*', ...$values);
        foreach (['sumAtLeast', 'countAtLeast', 'sumPackedInt32', 'countPackedInt32'] as $method) {
            $input = str_contains($method, 'Packed') ? $packed : $values;
            check($reference->$method($input, $minimum), $engine->$method($input, $minimum));
        }
    }
}
try {
    new Engine('worker', worker: '/nonexistent/bloodkit-worker');
    throw new LogicException('Expected unavailable worker');
} catch (NativeUnavailable) {}
try {
    $engine->sumPackedInt32('abc');
    throw new LogicException('Expected validation error');
} catch (InvalidArgumentException) {}
// Trusted local test executable: emulate a stalled child and invalid output.
$fixture = tempnam(sys_get_temp_dir(), 'bloodkit-test-');
try {
    file_put_contents($fixture, "#!/bin/sh\nexec sleep 5\n");
    chmod($fixture, 0700);
    $slow = new WorkerDriver($fixture, 50);
    try { $slow->sumAtLeast([1], 0); throw new LogicException('Expected timeout'); }
    catch (RuntimeException $e) { check('Native worker timed out.', $e->getMessage()); }
    file_put_contents($fixture, "#!/bin/sh\nprintf 'bad\\n'\n");
    try { (new WorkerDriver($fixture))->sumAtLeast([1], 0); throw new LogicException('Expected malformed result rejection'); }
    catch (RuntimeException $e) { check('Invalid native worker result.', $e->getMessage()); }
} finally {
    unlink($fixture);
}
echo "PASS: PHP worker driver parity, validation, missing executable, timeout and malformed response\n";
