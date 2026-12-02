<?php

declare(strict_types=1);

namespace App\Benchmark;

/**
 * Resultado de un benchmark, con los campos del contrato de la API.
 */
final readonly class BenchmarkResult implements \JsonSerializable
{
    public function __construct(
        public string $language,
        public string $algorithm,
        public int $size,
        public float $timeMs,
        public int $runs,
    ) {
    }

    /**
     * @return array{language: string, algorithm: string, size: int, timeMs: float, runs: int}
     */
    public function toArray(): array
    {
        return [
            'language' => $this->language,
            'algorithm' => $this->algorithm,
            'size' => $this->size,
            'timeMs' => $this->timeMs,
            'runs' => $this->runs,
        ];
    }

    /**
     * @return array{language: string, algorithm: string, size: int, timeMs: float, runs: int}
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
