<?php
declare(strict_types=1);

namespace LakruoneX\Blood\Drivers;

use LakruoneX\Blood\Driver;

final class PhpDriver implements Driver
{
    public function name(): string { return 'php'; }

    public function sumPackedInt32(string $packed, int $minimum): int
    {
        if ($packed === '') return 0;
        return $this->sumAtLeast(array_values(unpack('l*', $packed)), $minimum);
    }

    public function sumAtLeast(array $values, int $minimum): int
    {
        $sum = 0;
        foreach ($values as $value) {
            if ($value >= $minimum) {
                $sum += $value;
            }
        }
        return $sum;
    }

    public function countPackedInt32(string $packed, int $minimum): int
    {
        if ($packed === '') return 0;
        return $this->countAtLeast(array_values(unpack('l*', $packed)), $minimum);
    }

    public function countAtLeast(array $values, int $minimum): int
    {
        $count = 0;
        foreach ($values as $value) {
            if ($value >= $minimum) ++$count;
        }
        return $count;
    }
}
