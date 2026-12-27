<?php
declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use LakruoneX\Blood\Engine;
use LakruoneX\Blood\Laravel\Blood;
use LakruoneX\Blood\Laravel\BloodServiceProvider;

require getcwd() . '/vendor/autoload.php';
$app = require getcwd() . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

function check(mixed $expected, mixed $actual): void
{
    if ($expected !== $actual) {
        throw new RuntimeException('Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
    }
}

check(true, isset($app->getLoadedProviders()[BloodServiceProvider::class]));
$engine = $app->make(Engine::class);
check(true, $engine === $app->make(Engine::class));
check(getenv('BLOOD_DRIVER'), $engine->driver());
check(30, Blood::sumAtLeast([10, -3, 20, 7], 10));
check(30, \Blood::sumPackedInt32(pack('l*', 10, -3, 20, 7), 10));
check(2, Blood::countAtLeast([10, -3, 20, 7], 10));
check(2, \Blood::countPackedInt32(pack('l*', 10, -3, 20, 7), 10));
check(true, is_file(config_path('blood.php')));
echo 'PASS: Laravel ' . $app->version() . " provider, singleton, config, facade/alias and both operations\n";
