<?php

declare(strict_types=1);

namespace App\Algorithm;

/**
 * Algoritmos disponibles en este microservicio.
 */
final class AlgorithmRegistry
{
    /**
     * Algoritmos del contrato común del proyecto global. Los que aún no estén
     * implementados aquí se responden con 501 Not Implemented.
     */
    public const KNOWN_ALGORITHMS = [
        'mergesort',
        'quicksort',
        'insertionsort',
        'selectionsort',
        'fibonacci',
        'matmul',
    ];

    /** @var array<string, Algorithm> */
    private array $algorithms = [];

    public function __construct(Algorithm ...$algorithms)
    {
        foreach ($algorithms as $algorithm) {
            $this->register($algorithm);
        }
    }

    /**
     * Registro con todos los algoritmos implementados en el microservicio.
     */
    public static function withDefaults(): self
    {
        return new self(
            new MergeSort(),
            new Fibonacci(),
            new QuickSort(),
            new MatrixMultiplication(),
            // Añade aquí los algoritmos nuevos, p. ej.: new QuickSort(),
        );
    }

    public function register(Algorithm $algorithm): void
    {
        $name = $algorithm->name();
        if (isset($this->algorithms[$name])) {
            throw new \LogicException(sprintf('El algoritmo "%s" ya está registrado', $name));
        }

        $this->algorithms[$name] = $algorithm;
    }

    /**
     * Busca un algoritmo por su nombre, sin distinguir mayúsculas ni espacios alrededor.
     *
     * @throws UnknownAlgorithmException        si el nombre no está en el contrato común
     * @throws AlgorithmNotImplementedException si está en el contrato pero aún no está implementado
     */
    public function get(string $name): Algorithm
    {
        $key = strtolower(trim($name));

        if (isset($this->algorithms[$key])) {
            return $this->algorithms[$key];
        }

        if (in_array($key, self::KNOWN_ALGORITHMS, true)) {
            throw new AlgorithmNotImplementedException($key);
        }

        throw new UnknownAlgorithmException($name);
    }

    /**
     * Nombres de los algoritmos implementados, ordenados alfabéticamente.
     *
     * @return list<string>
     */
    public function implemented(): array
    {
        $names = array_keys($this->algorithms);
        sort($names);

        return $names;
    }
}
