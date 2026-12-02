<?php

declare(strict_types=1);

namespace App\Benchmark;

/**
 * Reloj para medir duraciones. Se inyecta para que los tests puedan usar
 * uno falso y no depender de la velocidad de la máquina.
 */
interface Clock
{
    /**
     * Instante actual en nanosegundos, de un reloj monótono (solo sirve para
     * restar dos instantes, no es una fecha).
     */
    public function now(): int;
}
