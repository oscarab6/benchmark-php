<?php

declare(strict_types=1);

namespace App\Algorithm;

/**
 * El algoritmo pedido no forma parte del contrato común (la API responderá 400).
 */
final class UnknownAlgorithmException extends \InvalidArgumentException
{
    public function __construct(string $name)
    {
        parent::__construct(sprintf(
            'Algoritmo desconocido: "%s". Valores admitidos: %s',
            $name,
            implode(', ', AlgorithmRegistry::KNOWN_ALGORITHMS),
        ));
    }
}
