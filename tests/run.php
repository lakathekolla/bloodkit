<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

use LakruoneX\Blood\Engine;
use LakruoneX\Blood\Drivers\NativeUnavailable;
function same(mixed $expected, mixed $actual): void {
    if ($expected !== $actual) throw new RuntimeException('Mismatch: '.var_export([$expected, $actual], true));
}
$php = new Engine('php');
$auto = new Engine('auto', '/nonexistent/blood-core.so');
same('php', $auto->driver());
same(true, $auto->fallbackReason() !== null);
try { new Engine('ffi', '/nonexistent/blood-core.so'); throw new LogicException('Expected error'); } catch (NativeUnavailable) {}
$engines = [$php];
try { $engines[] = new Engine('ffi'); } catch (NativeUnavailable $e) {
    if (getenv('BLOOD_REQUIRE_NATIVE') === '1') throw $e;
    echo "Native unavailable: {$e->getMessage()}\n";
}
$cases = [[[], 0, 0], [[-7, 0, 3, 9], 3, 12], [[-7, 0, 3, 9], -7, 5], [[2147483647, 2147483647], 0, 4294967294], [[-2147483648, -2147483648], -2147483648, -4294967296]];
mt_srand(42);
foreach ($engines as $engine) {
    foreach ($cases as [$values, $minimum, $expected]) {
        same($expected, $engine->sumAtLeast($values, $minimum));
        same($expected, $engine->sumPackedInt32(pack('l*', ...$values), $minimum));
    }
    try { $engine->sumPackedInt32("abc"); throw new LogicException('Expected packed length error'); } catch (InvalidArgumentException) {}
    foreach ([[1, '2'], [1 => 2], [2147483648], [1.0]] as $bad) {
        try { $engine->sumAtLeast($bad); throw new LogicException('Expected validation error'); } catch (InvalidArgumentException) {}
    }
    mt_srand(42);
    for ($i = 0; $i < 100; $i++) {
        $values = [];
        for ($j = 0, $n = mt_rand(0, 200); $j < $n; $j++) $values[] = mt_rand(-100000, 100000);
        $minimum = mt_rand(-100000, 100000);
        same($php->sumAtLeast($values, $minimum), $engine->sumAtLeast($values, $minimum));
        same($php->sumAtLeast($values, $minimum), $engine->sumPackedInt32(pack('l*', ...$values), $minimum));
    }
    echo "PASS: {$engine->driver()} (10 fixed, 5 invalid, 200 randomized checks)\n";
}
echo "PASS: auto fallback and strict native failure\n";
