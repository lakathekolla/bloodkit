<?php
declare(strict_types=1);

namespace LakruoneX\Blood;

interface Driver
{
    public function name(): string;
    /** @param list<int> $values Validated signed int32 values. */
    public function sumAtLeast(array $values, int $minimum): int;
    public function sumPackedInt32(string $packed, int $minimum): int;
}
