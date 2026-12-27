<?php
declare(strict_types=1);

namespace LakruoneX\Blood\Laravel;

use Illuminate\Support\Facades\Facade;
use LakruoneX\Blood\Engine;

/**
 * @method static int sumAtLeast(array $values, int $minimum = -2147483648)
 * @method static int sumPackedInt32(string $packed, int $minimum = -2147483648)
 * @method static int countAtLeast(array $values, int $minimum = -2147483648)
 * @method static int countPackedInt32(string $packed, int $minimum = -2147483648)
 */
final class Blood extends Facade
{
    protected static function getFacadeAccessor(): string { return Engine::class; }
}
