<?php

declare(strict_types=1);

namespace App\Benchmark;

/**
 * El tamaño pedido está fuera del rango admitido por el algoritmo (la API responderá 400).
 */
final class InvalidSizeException extends \InvalidArgumentException
{
    public function __construct(int $size, int $maxSize)
    {
        parent::__construct(sprintf(
            'El tamaño debe estar entre 1 y %d (recibido: %d)',
            $maxSize,
            $size,
        ));
    }
}
