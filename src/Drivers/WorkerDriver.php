<?php
declare(strict_types=1);

namespace LakruoneX\Blood\Drivers;

use LakruoneX\Blood\Driver;

/** Explicit process-isolated native backend. The executable must be trusted. */
final class WorkerDriver implements Driver
{
    private string $path;

    public function __construct(string $path, private int $timeoutMilliseconds = 10000)
    {
        if ($timeoutMilliseconds < 1 || $timeoutMilliseconds > 60000) {
            throw new \InvalidArgumentException('Worker timeout must be 1–60000 ms.');
        }
        $resolved = realpath($path);
        if (!function_exists('proc_open') || $resolved === false || !is_file($resolved) || !is_executable($resolved)) {
            throw new NativeUnavailable('Native worker or process execution unavailable.');
        }
        $this->path = $resolved;
    }

    public function name(): string { return 'worker'; }

    public function sumAtLeast(array $values, int $minimum): int
    {
        return $this->sumPackedInt32(pack('l*', ...$values), $minimum);
    }

    public function countAtLeast(array $values, int $minimum): int
    {
        return $this->countPackedInt32(pack('l*', ...$values), $minimum);
    }

    public function sumPackedInt32(string $packed, int $minimum): int
    {
        return $this->run('sum', $packed, $minimum);
    }

    public function countPackedInt32(string $packed, int $minimum): int
    {
        return $this->run('count', $packed, $minimum);
    }

    private function run(string $operation, string $packed, int $minimum): int
    {
        $bytes = strlen($packed);
        if ($bytes % 4 !== 0 || $bytes > 4_000_000 || $minimum < -2147483648 || $minimum > 2147483647) {
            throw new \InvalidArgumentException('Invalid worker buffer or minimum.');
        }
        // The wire protocol is little-endian; PHP buffers are host-endian.
        if (pack('l', 1) !== pack('V', 1) && $packed !== '') {
            $packed = pack('V*', ...array_values(unpack('l*', $packed)));
        }
        // File descriptors avoid pipe-buffer deadlocks if the child exits early
        // or fills its output pipe. The worker is trusted, not a sandbox.
        $input = tmpfile();
        $output = tmpfile();
        $errors = tmpfile();
        $process = null;
        try {
            if ($input === false || $output === false || $errors === false) {
                throw new \RuntimeException('Unable to create worker streams.');
            }
            if (fwrite($input, $packed) !== strlen($packed) || !rewind($input)) {
                throw new \RuntimeException('Unable to prepare worker input.');
            }
            $process = proc_open([$this->path, $operation, (string)$minimum],
                [0 => $input, 1 => $output, 2 => $errors], $pipes, dirname($this->path));
            if (!is_resource($process)) {
                throw new NativeUnavailable('Unable to start native worker.');
            }
            $deadline = hrtime(true) + $this->timeoutMilliseconds * 1_000_000;
            do {
                $status = proc_get_status($process);
                if (!$status['running']) break;
                if (hrtime(true) >= $deadline) {
                    proc_terminate($process, 9);
                    throw new \RuntimeException('Native worker timed out.');
                }
                usleep(1000);
            } while (true);
            $exit = $status['exitcode'];
            $closeCode = proc_close($process);
            $process = null;
            if ($exit === -1 && $closeCode >= 0) $exit = $closeCode;
            if ($exit !== 0 || $status['signaled']) {
                throw new \RuntimeException('Native worker failed.');
            }
            rewind($output);
            $result = stream_get_contents($output, 64);
            if (!is_string($result) || !preg_match('/\A-?(?:0|[1-9][0-9]*)\n\z/', $result)) {
                throw new \RuntimeException('Invalid native worker result.');
            }
            $integer = filter_var(trim($result), FILTER_VALIDATE_INT);
            if ($integer === false ||
                ($operation === 'count' && ($integer < 0 || $integer > intdiv($bytes, 4))) ||
                ($operation === 'sum' && ($integer < intdiv($bytes, 4) * -2147483648 ||
                    $integer > intdiv($bytes, 4) * 2147483647))) {
                throw new \RuntimeException('Out-of-range native worker result.');
            }
            return $integer;
        } finally {
            if (is_resource($process)) {
                proc_terminate($process, 9);
                proc_close($process);
            }
            foreach ([$input, $output, $errors] as $stream) {
                if (is_resource($stream)) fclose($stream);
            }
        }
    }
}
