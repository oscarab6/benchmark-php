<?php

declare(strict_types=1);

namespace App\Algorithm;

use Random\Randomizer;

/**
 * MergeSort descendente (top-down) y estable, sobre enteros.
 *
 * Usa un único array auxiliar que se reutiliza en todas las mezclas,
 * en lugar de crear subarrays nuevos en cada llamada recursiva.
 */
final class MergeSort implements Algorithm
{
    public const NAME = 'mergesort';

    private const MAX_SIZE = 1_000_000;

    /** Rango de los enteros aleatorios de la entrada. */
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
            throw new \InvalidArgumentException('MergeSort espera un array de enteros');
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

        $buffer = $values;
        $this->sortRange($values, $buffer, 0, $count);

        return $values;
    }

    /**
     * Ordena el tramo $values[$low, $high).
     *
     * @param list<int> $values
     * @param list<int> $buffer
     */
    private function sortRange(array &$values, array &$buffer, int $low, int $high): void
    {
        if ($high - $low < 2) {
            return;
        }

        $middle = intdiv($low + $high, 2);
        $this->sortRange($values, $buffer, $low, $middle);
        $this->sortRange($values, $buffer, $middle, $high);
        $this->merge($values, $buffer, $low, $middle, $high);
    }

    /**
     * Mezcla los tramos ya ordenados $values[$low, $middle) y $values[$middle, $high).
     *
     * @param list<int> $values
     * @param list<int> $buffer
     */
    private function merge(array &$values, array &$buffer, int $low, int $middle, int $high): void
    {
        for ($k = $low; $k < $high; $k++) {
            $buffer[$k] = $values[$k];
        }

        $left = $low;
        $right = $middle;
        for ($k = $low; $k < $high; $k++) {
            if ($left >= $middle) {
                $values[$k] = $buffer[$right++];
            } elseif ($right >= $high) {
                $values[$k] = $buffer[$left++];
            } elseif ($buffer[$right] < $buffer[$left]) {
                $values[$k] = $buffer[$right++];
            } else {
                // Si son iguales se toma primero el de la izquierda: así es estable.
                $values[$k] = $buffer[$left++];
            }
        }
    }
}
