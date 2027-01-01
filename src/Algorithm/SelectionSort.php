<?php

declare(strict_types=1);

namespace App\Algorithm;

use Random\Randomizer;

/**
 * Algoritmo de ordenación por selección sobre enteros.
 */
final class SelectionSort implements Algorithm
{
    public const NAME = 'selectionsort';

    private const MAX_SIZE = 10_000;

    private const MIN_VALUE = -1_000_000;
    private const MAX_VALUE = 1_000_000;

    private readonly Randomizer $randomizer;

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
            throw new \InvalidArgumentException('SelectionSort espera un array de enteros');
        }

        $values = array_values($input);
        $count = count($values);

        for ($i = 0; $i < $count - 1; $i++) {
            $minIndex = $i;

            for ($j = $i + 1; $j < $count; $j++) {
                if ($values[$j] < $values[$minIndex]) {
                    $minIndex = $j;
                }
            }

            if ($minIndex !== $i) {
                $temp = $values[$i];
                $values[$i] = $values[$minIndex];
                $values[$minIndex] = $temp;
            }
        }

        return $values;
    }
}
