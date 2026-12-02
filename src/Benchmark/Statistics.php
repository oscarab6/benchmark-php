<?php

declare(strict_types=1);

namespace App\Benchmark;

final class Statistics
{
    /**
     * Mediana de una lista de números. Con un número par de valores, es la
     * media de los dos centrales.
     *
     * @param list<int|float> $values
     *
     * @throws \InvalidArgumentException si la lista está vacía
     */
    public static function median(array $values): float
    {
        $count = count($values);
        if ($count === 0) {
            throw new \InvalidArgumentException('No se puede calcular la mediana de una lista vacía');
        }

        sort($values);
        $middle = intdiv($count, 2);

        if ($count % 2 === 1) {
            return (float) $values[$middle];
        }

        return ($values[$middle - 1] + $values[$middle]) / 2;
    }
}
