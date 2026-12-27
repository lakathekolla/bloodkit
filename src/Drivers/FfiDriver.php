<?php
declare(strict_types=1);

namespace LakruoneX\Blood\Drivers;

use FFI;
use LakruoneX\Blood\Driver;

final class FfiDriver implements Driver
{
    private FFI $ffi;

    public function __construct(string $path)
    {
        if (!extension_loaded('ffi') || !is_file($path)) {
            throw new NativeUnavailable('FFI or native library unavailable.');
        }
        try {
            $this->ffi = FFI::cdef(
                'uint32_t lx_blood_abi_version(void);
                 int64_t lx_blood_sum_at_least(const int32_t *values, size_t values_len, int32_t minimum);
                 int32_t blood_last_trap_code(void);',
                $path
            );
            $version = $this->ffi->lx_blood_abi_version();
            if ($this->ffi->blood_last_trap_code() !== 0 || $version !== 1) {
                throw new NativeUnavailable('Native ABI mismatch or initialization trap.');
            }
        } catch (\FFI\Exception $e) {
            throw new NativeUnavailable('Unable to load native Blood library.', 0, $e);
        }
    }

    public function name(): string { return 'ffi'; }

    public function sumAtLeast(array $values, int $minimum): int
    {
        if ($values === []) return 0;
        return $this->sumPackedInt32(pack('l*', ...$values), $minimum);
    }

    public function sumPackedInt32(string $packed, int $minimum): int
    {
        $len = intdiv(strlen($packed), 4);
        if ($len === 0) return 0;
        // Native signed 32-bit integers; the buffer is aligned and PHP-owned.
        $buffer = $this->ffi->new("int32_t[$len]");
        FFI::memcpy($buffer, $packed, $len * 4);
        $result = $this->ffi->lx_blood_sum_at_least($buffer, $len, $minimum);
        $trap = $this->ffi->blood_last_trap_code();
        if ($trap !== 0) {
            throw new \RuntimeException("Blood native trap: $trap");
        }
        return $result;
    }
}
