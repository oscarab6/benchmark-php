<?php

declare(strict_types=1);

namespace App\Algorithm;

use Random\Randomizer;

/**
 * Producto clásico de dos matrices cuadradas de enteros.
 *
 * Cada celda del resultado es el producto escalar de una fila de A con una
 * columna de B. Para matrices de n × n tarda O(n³) y el resultado ocupa O(n²).
 */
final class MatrixMultiplication implements Algorithm
{
    public const NAME = 'matmul';

    private const MAX_SIZE = 300;

    /** Rango de los enteros aleatorios: pequeño, para que ninguna suma desborde un int. */
    private const MIN_VALUE = -100;
    private const MAX_VALUE = 100;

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
     * Genera las matrices A y B, ambas de $size × $size.
     *
     * @return array{list<list<int>>, list<list<int>>}
     */
    public function prepareInput(int $size): array
    {
        return [$this->randomMatrix($size), $this->randomMatrix($size)];
    }

    /**
     * @return list<list<int>>
     */
    public function execute(mixed $input): array
    {
        if (!is_array($input) || !array_is_list($input) || count($input) !== 2) {
            throw new \InvalidArgumentException('MatrixMultiplication espera una lista con dos matrices');
        }

        [$a, $b] = $input;
        if (!is_array($a) || !$this->isSquare($a, count($a)) || !$this->isSquare($b, count($a))) {
            throw new \InvalidArgumentException(
                'MatrixMultiplication espera dos matrices cuadradas del mismo tamaño',
            );
        }

        return $this->multiply($a, $b);
    }

    /**
     * Devuelve A × B.
     *
     * @param list<list<int>> $a
     * @param list<list<int>> $b
     *
     * @return list<list<int>>
     */
    public function multiply(array $a, array $b): array
    {
        $size = count($a);
        $result = [];
        for ($i = 0; $i < $size; $i++) {
            $rowA = $a[$i];
            $row = [];
            for ($j = 0; $j < $size; $j++) {
                $sum = 0;
                for ($k = 0; $k < $size; $k++) {
                    $sum += $rowA[$k] * $b[$k][$j];
                }
                $row[] = $sum;
            }
            $result[] = $row;
        }

        return $result;
    }

    /**
     * @return list<list<int>>
     */
    private function randomMatrix(int $size): array
    {
        $matrix = [];
        for ($i = 0; $i < $size; $i++) {
            $row = [];
            for ($j = 0; $j < $size; $j++) {
                $row[] = $this->randomizer->getInt(self::MIN_VALUE, self::MAX_VALUE);
            }
            $matrix[] = $row;
        }

        return $matrix;
    }

    /**
     * Comprueba la forma de la matriz, no el tipo de cada celda: así la validación,
     * que entra en el tiempo medido, es O(n) y no altera la medición.
     */
    private function isSquare(mixed $matrix, int $size): bool
    {
        if (!is_array($matrix) || !array_is_list($matrix) || count($matrix) !== $size) {
            return false;
        }

        foreach ($matrix as $row) {
            if (!is_array($row) || !array_is_list($row) || count($row) !== $size) {
                return false;
            }
        }

        return true;
    }
}
