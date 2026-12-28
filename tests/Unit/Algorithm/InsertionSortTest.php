<?php

declare(strict_types=1);

namespace App\Tests\Unit\Algorithm;

use App\Algorithm\AlgorithmRegistry;
use App\Algorithm\InsertionSort;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Random\Engine\Mt19937;
use Random\Randomizer;

final class InsertionSortTest extends TestCase
{
    private InsertionSort $insertionSort;

    protected function setUp(): void
    {
        // Semilla fija: los tests con datos aleatorios dan siempre el mismo resultado.
        $this->insertionSort = new InsertionSort(new Randomizer(new Mt19937(42)));
    }

    public function testSuNombreEnElContratoEsInsertionsort(): void
    {
        $this->assertSame('insertionsort', $this->insertionSort->name());
    }

    public function testTieneUnTamanoMaximoPositivo(): void
    {
        $this->assertGreaterThan(0, $this->insertionSort->maxSize());
    }

    /**
     * @return iterable<string, array{list<int>, list<int>}>
     */
    public static function casosConocidos(): iterable
    {
        yield 'vacío' => [[], []];
        yield 'un elemento' => [[7], [7]];
        yield 'dos elementos desordenados' => [[2, 1], [1, 2]];
        yield 'ya ordenado' => [[1, 2, 3, 4, 5], [1, 2, 3, 4, 5]];
        yield 'ordenado al revés' => [[5, 4, 3, 2, 1], [1, 2, 3, 4, 5]];
        yield 'con repetidos' => [[3, 1, 3, 2, 1, 3], [1, 1, 2, 3, 3, 3]];
        yield 'todos iguales' => [[4, 4, 4, 4], [4, 4, 4, 4]];
        yield 'con negativos y cero' => [[0, -5, 3, -1, 2], [-5, -1, 0, 2, 3]];
        yield 'menor elemento al final' => [[5, 4, 3, 2, -10], [-10, 2, 3, 4, 5]];
        yield 'número impar de elementos' => [[9, 2, 7, 4, 5, 1, 8], [1, 2, 4, 5, 7, 8, 9]];
        yield 'ejemplo del issue' => [[3, 5, -1, 3], [-1, 3, 3, 5]];
    }

    /**
     * @param list<int> $entrada
     * @param list<int> $esperado
     */
    #[DataProvider('casosConocidos')]
    public function testOrdenaLosCasosConocidos(array $entrada, array $esperado): void
    {
        $this->assertSame($esperado, $this->insertionSort->sort($entrada));
    }

    public function testOrdenaIgualQueSortDePhpConUnaEntradaAleatoria(): void
    {
        $entrada = $this->insertionSort->prepareInput(2_000);
        $esperado = $entrada;
        sort($esperado);

        $this->assertSame($esperado, $this->insertionSort->sort($entrada));
    }

    public function testIgnoraLasClavesDelArrayDeEntrada(): void
    {
        $this->assertSame([1, 2, 3], $this->insertionSort->sort(['c' => 3, 'a' => 1, 'b' => 2]));
    }

    public function testNoModificaElArrayRecibido(): void
    {
        $entrada = [3, 5, -1, 3];

        $this->insertionSort->sort($entrada);

        $this->assertSame([3, 5, -1, 3], $entrada);
    }

    public function testPrepareInputGeneraTantosEnterosComoElTamanoPedido(): void
    {
        $entrada = $this->insertionSort->prepareInput(1_000);

        $this->assertCount(1_000, $entrada);
        $this->assertContainsOnlyInt($entrada);
        $this->assertTrue(array_is_list($entrada));
    }

    public function testPrepareInputGeneraValoresEnElRangoDelContrato(): void
    {
        $entrada = $this->insertionSort->prepareInput(10_000);

        $this->assertGreaterThanOrEqual(-1_000_000, min($entrada));
        $this->assertLessThanOrEqual(1_000_000, max($entrada));
    }

    public function testPrepareInputConLaMismaSemillaGeneraLaMismaEntrada(): void
    {
        $otro = new InsertionSort(new Randomizer(new Mt19937(42)));

        $this->assertSame($otro->prepareInput(100), $this->insertionSort->prepareInput(100));
    }

    public function testExecuteDevuelveLaEntradaOrdenada(): void
    {
        $entrada = $this->insertionSort->prepareInput(500);
        $esperado = $entrada;
        sort($esperado);

        $this->assertSame($esperado, $this->insertionSort->execute($entrada));
    }

    public function testExecuteOrdenaElEjemploDelCriterioDeAceptacion(): void
    {
        // Criterio de aceptación del issue #25: incluye desplazar el menor elemento hasta el principio.
        $this->assertSame([-1, 3, 3, 5], $this->insertionSort->execute([3, 5, -1, 3]));
    }

    public function testExecuteRechazaUnaEntradaQueNoEsUnArray(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->insertionSort->execute('no es un array');
    }

    public function testElRegistroPorDefectoDevuelveInsertionSort(): void
    {
        $this->assertInstanceOf(InsertionSort::class, AlgorithmRegistry::withDefaults()->get('insertionsort'));
    }
}
