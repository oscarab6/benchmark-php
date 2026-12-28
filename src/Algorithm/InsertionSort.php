<?php

declare(strict_types=1);

namespace App\Algorithm;

use Random\Randomizer;

/**
 * InsertionSort clásico y estable sobre enteros.
 *
 * Mantiene un prefijo ordenado al inicio del array e inserta cada nuevo elemento
 * desplazando a la derecha los valores mayores hasta encontrar su posición.
 * Complejidad temporal O(n²) en el caso medio/peor y O(n) si ya está ordenado;
 * espacio auxiliar O(1) sobre la copia devuelta.
 */
final class InsertionSort implements Algorithm
{
    public const NAME = 'insertionsort';

    /**
     * Límite para coste cuadrático O(n²): con 20.000 elementos, las 5 ejecuciones
     * (incluyendo prepareInput) terminan en ~4 s dentro del contenedor Docker,
     * con amplio margen frente al límite de 30 s y 128 MB.
     */
    private const MAX_SIZE = 20_000;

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
            throw new \InvalidArgumentException('InsertionSort espera un array de enteros');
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

        for ($i = 1; $i < $count; $i++) {
            $key = $values[$i];
            $j = $i - 1;

            while ($j >= 0 && $values[$j] > $key) {
                $values[$j + 1] = $values[$j];
                $j--;
            }

            $values[$j + 1] = $key;
        }

        return $values;
    }
}
