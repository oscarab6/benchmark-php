<?php

declare(strict_types=1);

namespace App\Tests\Unit\Algorithm;

use App\Algorithm\AlgorithmRegistry;
use App\Algorithm\SelectionSort;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Random\Engine\Mt19937;
use Random\Randomizer;

final class SelectionSortTest extends TestCase
{
    private SelectionSort $selectionSort;

    protected function setUp(): void
    {
        $this->selectionSort = new SelectionSort(new Randomizer(new Mt19937(42)));
    }

    public function testSuNombreEnElContratoEsSelectionsort(): void
    {
        $this->assertSame('selectionsort', $this->selectionSort->name());
    }

    public function testTieneUnTamanoMaximoPositivo(): void
    {
        $this->assertGreaterThan(0, $this->selectionSort->maxSize());
    }

    /**
     * @return iterable<string, array{list<int>, list<int>}>
     */
    public static function casosConocidos(): iterable
    {
        yield 'vacío' => [[], []];
        yield 'un elemento' => [[7], [7]];
        yield 'dos elementos desordenados' => [[2, 1], [1, 2]];
        yield 'ya ordenado' => [[1, 2, 3, 4], [1, 2, 3, 4]];
        yield 'ordenado al revés' => [[4, 3, 2, 1], [1, 2, 3, 4]];
        yield 'con repetidos y negativos' => [[4, 2, 2, -3], [-3, 2, 2, 4]];
        yield 'todos iguales' => [[4, 4, 4], [4, 4, 4]];
        yield 'con negativos y cero' => [[0, -5, 3, -1], [-5, -1, 0, 3]];
    }

    /**
     * @param list<int> $entrada
     * @param list<int> $esperado
     */
    #[DataProvider('casosConocidos')]
    public function testOrdenaLosCasosConocidos(array $entrada, array $esperado): void
    {
        $this->assertSame($esperado, $this->selectionSort->execute($entrada));
    }

    public function testPrepareInputGeneraTantosEnterosComoElTamanoPedido(): void
    {
        $entrada = $this->selectionSort->prepareInput(1_000);

        $this->assertCount(1_000, $entrada);
        $this->assertContainsOnlyInt($entrada);
        $this->assertTrue(array_is_list($entrada));
    }

    public function testPrepareInputConLaMismaSemillaGeneraLaMismaEntrada(): void
    {
        $otro = new SelectionSort(new Randomizer(new Mt19937(42)));

        $this->assertSame($otro->prepareInput(100), $this->selectionSort->prepareInput(100));
    }

    public function testOrdenaIgualQueSortDePhpConUnaEntradaAleatoria(): void
    {
        $entrada = $this->selectionSort->prepareInput(1_000);
        $esperado = $entrada;

        sort($esperado);

        $this->assertSame($esperado, $this->selectionSort->execute($entrada));
    }

    public function testExecuteRechazaUnaEntradaQueNoEsUnArray(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->selectionSort->execute('no es un array');
    }

    public function testSelectionSortEstaRegistradoPorDefecto(): void
    {
        $this->assertInstanceOf(
            SelectionSort::class,
            AlgorithmRegistry::withDefaults()->get('selectionsort')
        );
    }
}
