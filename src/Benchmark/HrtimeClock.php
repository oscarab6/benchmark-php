<?php

declare(strict_types=1);

namespace App\Benchmark;

/**
 * Reloj real basado en hrtime(): monótono y con resolución de nanosegundos.
 */
final class HrtimeClock implements Clock
{
    public function now(): int
    {
        return hrtime(true);
    }
}
