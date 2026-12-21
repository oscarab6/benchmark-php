<?php

declare(strict_types=1);

namespace App\Algorithm;

/**
 * Término n-ésimo de Fibonacci con programación dinámica, módulo 1 000 000 007.
 *
 * Calcula F(n) de abajo arriba con dos acumuladores, en tiempo O(n) y memoria O(1).
 * Aplicar el módulo en cada suma mantiene los valores dentro de un int: sin él,
 * F(93) ya no cabe en 64 bits y PHP lo convertiría en un float inexacto.
 */
final class Fibonacci implements Algorithm
{
    public const NAME = 'fibonacci';

    public const MODULO = 1_000_000_007;

    private const MAX_SIZE = 10_000_000;

    public function name(): string
    {
        return self::NAME;
    }

    public function maxSize(): int
    {
        return self::MAX_SIZE;
    }

    /**
     * La entrada es el propio índice n: no hay nada aleatorio que generar.
     */
    public function prepareInput(int $size): int
    {
        return $size;
    }

    public function execute(mixed $input): int
    {
        if (!is_int($input) || $input < 0) {
            throw new \InvalidArgumentException('Fibonacci espera un entero no negativo');
        }

        return $this->compute($input);
    }

    /**
     * Devuelve F(n) módulo MODULO, con F(0) = 0 y F(1) = 1.
     */
    public function compute(int $n): int
    {
        $previous = 0; // F(i)
        $current = 1;  // F(i + 1)
        for ($i = 0; $i < $n; $i++) {
            $next = ($previous + $current) % self::MODULO;
            $previous = $current;
            $current = $next;
        }

        return $previous;
    }
}
