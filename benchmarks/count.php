<?php
declare(strict_types=1);
require __DIR__ . '/../tests/bootstrap.php';
use LakruoneX\Blood\Engine;

$engines = [new Engine('php'), new Engine('ffi')];
mt_srand(123);
foreach ([1000, 10000, 100000, 1000000] as $size) {
    $values = [];
    for ($i = 0; $i < $size; $i++) $values[] = mt_rand(-1000, 1000);
    $packed = pack('l*', ...$values);
    $expected = count(array_filter($values, static fn(int $v): bool => $v >= 30));
    foreach (['countAtLeast' => $values, 'countPackedInt32' => $packed] as $method => $input) {
        $results = [];
        foreach ($engines as $engine) {
            $engine->$method($input, 30);
            $times = [];
            for ($i = 0; $i < 15; $i++) {
                $start = hrtime(true);
                $result = $engine->$method($input, 30);
                $times[] = (hrtime(true) - $start) / 1e6;
                if ($result !== $expected) throw new RuntimeException('Parity failure');
            }
            sort($times);
            $results[$engine->driver()] = $times[7];
        }
        printf("%7d items | %-17s | PHP %8.3f ms | FFI %8.3f ms | %.2fx\n", $size, $method,
            $results['php'], $results['ffi'], $results['php'] / max($results['ffi'], 0.000001));
    }
}
