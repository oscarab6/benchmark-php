<?php

declare(strict_types=1);

namespace App\Tests\Unit\Algorithm;

use App\Algorithm\Algorithm;
use App\Algorithm\AlgorithmNotImplementedException;
use App\Algorithm\AlgorithmRegistry;
use App\Algorithm\MergeSort;
use App\Algorithm\UnknownAlgorithmException;
use PHPUnit\Framework\TestCase;

final class AlgorithmRegistryTest extends TestCase
{
    public function testPorDefectoTieneMergeSort(): void
    {
        $registry = AlgorithmRegistry::withDefaults();

        // assertContains y no assertSame: el test sigue pasando cuando se registren
        // más algoritmos. Cada algoritmo nuevo comprueba su registro en su propio test.
        $this->assertInstanceOf(MergeSort::class, $registry->get('mergesort'));
        $this->assertContains('mergesort', $registry->implemented());

    }

    public function testNoDistingueMayusculasNiEspaciosAlrededor(): void
    {
        $registry = AlgorithmRegistry::withDefaults();

        $this->assertInstanceOf(MergeSort::class, $registry->get('  MergeSort '));
    }

    public function testUnAlgoritmoDelContratoSinImplementarLanzaNoImplementado(): void
    {
        // Registro vacío y no withDefaults(): así quicksort sigue sin implementar
        // aunque algún grupo lo registre en withDefaults().
        $registry = new AlgorithmRegistry();


        $this->expectException(AlgorithmNotImplementedException::class);
        $this->expectExceptionMessage('quicksort');

        $registry->get('quicksort');
    }

    public function testUnAlgoritmoFueraDelContratoLanzaDesconocido(): void
    {
        $registry = AlgorithmRegistry::withDefaults();

        $this->expectException(UnknownAlgorithmException::class);
        $this->expectExceptionMessage('Algoritmo desconocido: "burbuja"');

        $registry->get('burbuja');
    }

    public function testElMensajeDeDesconocidoIndicaLosValoresAdmitidos(): void
    {
        $exception = new UnknownAlgorithmException('burbuja');

        foreach (AlgorithmRegistry::KNOWN_ALGORITHMS as $name) {
            $this->assertStringContainsString($name, $exception->getMessage());
        }
    }

    public function testAlRegistrarUnAlgoritmoDelContratoDejaDeEstarSinImplementar(): void
    {
        // Es lo que hará un grupo que implemente QuickSort: registrarlo en el registro.
        $quickSort = $this->algoritmoFalso('quicksort');
        $registry = new AlgorithmRegistry(new MergeSort(), $quickSort);

        $this->assertSame($quickSort, $registry->get('quicksort'));
        $this->assertSame(['mergesort', 'quicksort'], $registry->implemented());
    }

    public function testNoPermiteRegistrarDosVecesElMismoNombre(): void
    {
        $this->expectException(\LogicException::class);

        new AlgorithmRegistry(new MergeSort(), new MergeSort());
    }

    private function algoritmoFalso(string $name): Algorithm
    {
        return new class ($name) implements Algorithm {
            public function __construct(private readonly string $name)
            {
            }

            public function name(): string
            {
                return $this->name;
            }

            public function maxSize(): int
            {
                return 10;
            }

            public function prepareInput(int $size): mixed
            {
                return [];
            }

            public function execute(mixed $input): mixed
            {
                return $input;
            }
        };
    }
}
