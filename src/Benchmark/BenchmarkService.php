<?php

declare(strict_types=1);

namespace App\Benchmark;

use App\Algorithm\AlgorithmNotImplementedException;
use App\Algorithm\AlgorithmRegistry;
use App\Algorithm\UnknownAlgorithmException;

/**
 * Mide el tiempo de ejecución de un algoritmo.
 *
 * En cada ejecución se genera una entrada aleatoria nueva (fuera del tiempo
 * medido) y se mide solo execute(). Se devuelve la mediana de las ejecuciones
 * en milisegundos.
 */
final class BenchmarkService
{
    public const LANGUAGE = 'php';

    public const RUNS = 5;

    private const NANOSECONDS_PER_MILLISECOND = 1_000_000;

    public function __construct(
        private readonly AlgorithmRegistry $registry,
        private readonly Clock $clock = new HrtimeClock(),
    ) {
    }

    /**
     * @throws UnknownAlgorithmException        si el algoritmo no está en el contrato (400)
     * @throws AlgorithmNotImplementedException si está en el contrato pero no implementado (501)
     * @throws InvalidSizeException             si el tamaño no está entre 1 y maxSize() (400)
     */
    public function run(string $algorithmName, int $size): BenchmarkResult
    {
        $algorithm = $this->registry->get($algorithmName);

        if ($size < 1 || $size > $algorithm->maxSize()) {
            throw new InvalidSizeException($size, $algorithm->maxSize());
        }

        $durations = [];
        for ($i = 0; $i < self::RUNS; $i++) {
            $input = $algorithm->prepareInput($size);

            $start = $this->clock->now();
            $algorithm->execute($input);
            $end = $this->clock->now();

            $durations[] = $end - $start;
        }

        return new BenchmarkResult(
            language: self::LANGUAGE,
            algorithm: $algorithm->name(),
            size: $size,
            timeMs: Statistics::median($durations) / self::NANOSECONDS_PER_MILLISECOND,
            runs: self::RUNS,
        );
    }
}
