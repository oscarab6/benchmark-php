<?php

declare(strict_types=1);

namespace App\Algorithm;

/**
 * Algoritmo que se puede medir con el benchmark.
 *
 * Para añadir un algoritmo nuevo:
 *  1. Crea una clase en src/Algorithm que implemente esta interfaz.
 *  2. Regístrala en AlgorithmRegistry::withDefaults().
 *  3. Añade sus tests unitarios en tests/Unit/Algorithm.
 */
interface Algorithm
{
    /**
     * Nombre del algoritmo en el contrato de la API, en minúsculas (p. ej. "mergesort").
     */
    public function name(): string;

    /**
     * Tamaño máximo de entrada admitido, para que una petición no bloquee el servicio.
     */
    public function maxSize(): int;

    /**
     * Genera una entrada aleatoria del tamaño indicado. No se incluye en el tiempo medido.
     */
    public function prepareInput(int $size): mixed;

    /**
     * Ejecuta el algoritmo sobre la entrada. Es lo único que se mide.
     */
    public function execute(mixed $input): mixed;
}
