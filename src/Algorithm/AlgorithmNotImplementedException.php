<?php

declare(strict_types=1);

namespace App\Algorithm;

/**
 * El algoritmo está en el contrato común, pero aún no está implementado
 * en este microservicio (la API responderá 501).
 */
final class AlgorithmNotImplementedException extends \RuntimeException
{
    public function __construct(string $name)
    {
        parent::__construct(sprintf(
            'El algoritmo "%s" todavía no está implementado en el microservicio PHP',
            $name,
        ));
    }
}
