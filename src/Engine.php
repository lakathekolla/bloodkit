<?php
declare(strict_types=1);

namespace LakruoneX\Blood;

use LakruoneX\Blood\Drivers\FfiDriver;
use LakruoneX\Blood\Drivers\NativeUnavailable;
use LakruoneX\Blood\Drivers\PhpDriver;
use LakruoneX\Blood\Drivers\WorkerDriver;

final class Engine
{
    private FfiDriver|PhpDriver|WorkerDriver $driver;
    private ?string $fallbackReason = null;
    private bool $auto;

    public function __construct(string $driver = 'auto', ?string $library = null, ?string $worker = null)
    {
        $this->auto = $driver === 'auto';
        if (PHP_INT_SIZE !== 8) {
            throw new \RuntimeException('Blood Core requires 64-bit PHP.');
        }
        if (!in_array($driver, ['auto', 'ffi', 'php', 'worker'], true)) {
            throw new \InvalidArgumentException('Expected auto, ffi, php or worker driver.');
        }
        if ($driver === 'php') {
            $this->driver = new PhpDriver();
            return;
        }
        if ($driver === 'worker') {
            $this->driver = new WorkerDriver($worker ?? dirname(self::defaultLibrary()) . '/bloodkit-worker');
            return;
        }
        try {
            $this->driver = new FfiDriver($library ?? self::defaultLibrary());
        } catch (NativeUnavailable $e) {
            if ($driver === 'ffi') {
                throw $e;
            }
            $this->fallbackReason = $e->getMessage();
            $this->driver = new PhpDriver();
        }
    }

    public function driver(): string { return $this->driver->name(); }
    public function fallbackReason(): ?string { return $this->fallbackReason; }

    private static function defaultLibrary(): string
    {
        $arch = strtolower(php_uname('m'));
        $platform = match (PHP_OS_FAMILY) {
            'Linux' => in_array($arch, ['x86_64', 'amd64'], true) ? 'linux-x86_64' :
                (in_array($arch, ['arm64', 'aarch64'], true) ? 'linux-aarch64' : null),
            'Darwin' => $arch === 'arm64' ? 'darwin-arm64' : null,
            default => null,
        };
        if ($platform === null) {
            throw new NativeUnavailable('No native build for this platform.');
        }
        $ext = PHP_OS_FAMILY === 'Darwin' ? 'dylib' : 'so';
        return dirname(__DIR__) . "/dist/$platform/libblood_core.$ext";
    }

    /** Exact sum of signed int32 values >= minimum; accepts up to one million items. */
    public function sumAtLeast(array $values, int $minimum = -2147483648): int
    {
        self::validateArray($values, $minimum);
        // The initial array benchmark showed FFI conversion is slower. Auto
        // keeps ordinary PHP arrays in PHP and accelerates packed buffers.
        return ($this->auto ? new PhpDriver() : $this->driver)->sumAtLeast($values, $minimum);
    }
    /** Exact filtered sum of already-packed native-endian signed int32 values. */
    public function sumPackedInt32(string $packed, int $minimum = -2147483648): int
    {
        self::validatePacked($packed, $minimum);
        return $this->driver->sumPackedInt32($packed, $minimum);
    }

    /** Count signed int32 values >= minimum. */
    public function countAtLeast(array $values, int $minimum = -2147483648): int
    {
        self::validateArray($values, $minimum);
        return ($this->auto ? new PhpDriver() : $this->driver)->countAtLeast($values, $minimum);
    }

    /** Count values in a native-endian signed int32 buffer. */
    public function countPackedInt32(string $packed, int $minimum = -2147483648): int
    {
        self::validatePacked($packed, $minimum);
        if ($this->auto && $this->driver instanceof FfiDriver && !$this->driver->supportsCount()) {
            return (new PhpDriver())->countPackedInt32($packed, $minimum);
        }
        return $this->driver->countPackedInt32($packed, $minimum);
    }

    private static function validateArray(array $values, int $minimum): void
    {
        if (!array_is_list($values) || count($values) > 1_000_000 ||
            $minimum < -2147483648 || $minimum > 2147483647) {
            throw new \InvalidArgumentException('Expected a list of at most 1,000,000 int32s and an int32 minimum.');
        }
        foreach ($values as $value) {
            if (!is_int($value) || $value < -2147483648 || $value > 2147483647) {
                throw new \InvalidArgumentException('Every value must be a signed int32 integer.');
            }
        }
    }

    private static function validatePacked(string $packed, int $minimum): void
    {
        $bytes = strlen($packed);
        if ($bytes % 4 !== 0 || $bytes > 4_000_000 ||
            $minimum < -2147483648 || $minimum > 2147483647) {
            throw new \InvalidArgumentException('Expected at most 4,000,000 bytes of packed int32s and an int32 minimum.');
        }
    }
}
