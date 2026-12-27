<?php
declare(strict_types=1);
require __DIR__ . '/../vendor/autoload.php';
$engine = new LakruoneX\Blood\Engine('auto');
echo $engine->sumAtLeast([10, -3, 20, 7], 10), PHP_EOL;
echo $engine->sumPackedInt32(pack('l*', 10, -3, 20, 7), 10), PHP_EOL;
