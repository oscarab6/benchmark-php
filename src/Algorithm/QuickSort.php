<?php

declare(strict_types=1);

namespace App\Algorithm;

use Random\Randomizer;

/**
 * QuickSort sobre enteros, en el sitio y no estable.
 *
 * - Pivote: mediana de tres (primero, central y último), para que las entradas
 *   ya ordenadas o al revés no degeneren a O(n²).
 * - Partición de Hoare: con valores repetidos los índices se detienen en ambos
 *   lados y el tramo se divide por la mitad, en lugar de reducirse en uno.
 * - Recursión solo sobre la partición más pequeña y bucle sobre la más grande:
 *   la profundidad de recursión queda acotada a O(log n).
 */
final class QuickSort implements Algorithm
{
    public const NAME = 'quicksort';

    private const MAX_SIZE = 1_000_000;

    /** Rango de los enteros aleatorios de la entrada (el mismo que MergeSort). */
    private const MIN_VALUE = -1_000_000;
    private const MAX_VALUE = 1_000_000;

    private readonly Randomizer $randomizer;

    /**
     * @param Randomizer|null $randomizer generador de números aleatorios; en los
     *                                    tests se le pasa uno con semilla fija
     */
    public function __construct(?Randomizer $randomizer = null)
    {
        $this->randomizer = $randomizer ?? new Randomizer();
    }

    public function name(): string
    {
        return self::NAME;
    }

    public function maxSize(): int
    {
        return self::MAX_SIZE;
    }

    /**
     * @return list<int>
     */
    public function prepareInput(int $size): array
    {
        $values = [];
        for ($i = 0; $i < $size; $i++) {
            $values[] = $this->randomizer->getInt(self::MIN_VALUE, self::MAX_VALUE);
        }

        return $values;
    }

    /**
     * @return list<int>
     */
    public function execute(mixed $input): array
    {
        if (!is_array($input)) {
            throw new \InvalidArgumentException('QuickSort espera un array de enteros');
        }

        return $this->sort($input);
    }

    /**
     * Devuelve una copia del array ordenada de menor a mayor.
     *
     * @param array<int> $values
     *
     * @return list<int>
     */
    public function sort(array $values): array
    {
        $values = array_values($values);
        $count = count($values);
        if ($count < 2) {
            return $values;
        }

        $this->sortRange($values, 0, $count - 1);

        return $values;
    }

    /**
     * Ordena el tramo $values[$low..$high], ambos extremos incluidos.
     *
     * @param list<int> $values
     */
    private function sortRange(array &$values, int $low, int $high): void
    {
        while ($low < $high) {
            $split = $this->partition($values, $low, $high);

            // Recursión sobre la parte más pequeña; la más grande se sigue
            // ordenando en este mismo bucle, sin abrir otro nivel de recursión.
            $leftSize = $split - $low + 1;
            $rightSize = $high - $split;
            if ($leftSize <= $rightSize) {
                $this->sortRange($values, $low, $split);
                $low = $split + 1;
            } else {
                $this->sortRange($values, $split + 1, $high);
                $high = $split;
            }
        }
    }

    /**
     * Partición de Hoare del tramo $values[$low..$high], con $low < $high.
     *
     * Devuelve $split tal que $values[$low..$split] <= pivote <= $values[$split+1..$high],
     * con $low <= $split < $high: las dos partes tienen al menos un elemento.
     * El pivote no queda necesariamente en su posición definitiva.
     *
     * @param list<int> $values
     */
    private function partition(array &$values, int $low, int $high): int
    {
        $pivot = $this->medianOfThree($values, $low, $high);

        $i = $low - 1;
        $j = $high + 1;
        while (true) {
            do {
                $i++;
            } while ($values[$i] < $pivot);

            do {
                $j--;
            } while ($values[$j] > $pivot);

            if ($i >= $j) {
                return $j;
            }

            // Intercambio en línea: es el bucle más caliente del algoritmo.
            $tmp = $values[$i];
            $values[$i] = $values[$j];
            $values[$j] = $tmp;
        }
    }

    /**
     * Ordena entre sí el primero, el central y el último del tramo y devuelve
     * el valor central como pivote.
     *
     * Así $values[$low] <= pivote <= $values[$high], que hacen de centinelas:
     * los índices de Hoare nunca se salen del tramo.
     *
     * @param list<int> $values
     */
    private function medianOfThree(array &$values, int $low, int $high): int
    {
        $middle = intdiv($low + $high, 2);

        if ($values[$middle] < $values[$low]) {
            $this->swap($values, $low, $middle);
        }
        if ($values[$high] < $values[$low]) {
            $this->swap($values, $low, $high);
        }
        if ($values[$high] < $values[$middle]) {
            $this->swap($values, $middle, $high);
        }

        return $values[$middle];
    }

    /**
     * @param list<int> $values
     */
    private function swap(array &$values, int $a, int $b): void
    {
        $tmp = $values[$a];
        $values[$a] = $values[$b];
        $values[$b] = $tmp;
    }
}
