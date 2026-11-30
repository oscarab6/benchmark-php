<?php

declare(strict_types=1);

namespace App\Tests\Unit\Algorithm;

use App\Algorithm\MergeSort;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Random\Engine\Mt19937;
use Random\Randomizer;

final class MergeSortTest extends TestCase
{
    private MergeSort $mergeSort;

    protected function setUp(): void
    {
        // Semilla fija: los tests con datos aleatorios dan siempre el mismo resultado.
        $this->mergeSort = new MergeSort(new Randomizer(new Mt19937(42)));
    }

    public function testSuNombreEnElContratoEsMergesort(): void
    {
        $this->assertSame('mergesort', $this->mergeSort->name());
    }

    public function testTieneUnTamanoMaximoPositivo(): void
    {
        $this->assertGreaterThan(0, $this->mergeSort->maxSize());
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
        yield 'número impar de elementos' => [[9, 2, 7, 4, 5, 1, 8], [1, 2, 4, 5, 7, 8, 9]];
    }

    /**
     * @param list<int> $entrada
     * @param list<int> $esperado
     */
    #[DataProvider('casosConocidos')]
    public function testOrdenaLosCasosConocidos(array $entrada, array $esperado): void
    {
        $this->assertSame($esperado, $this->mergeSort->sort($entrada));
    }

    public function testOrdenaIgualQueSortDePhpConUnaEntradaAleatoriaGrande(): void
    {
        $entrada = $this->mergeSort->prepareInput(10_000);
        $esperado = $entrada;
        sort($esperado);

        $this->assertSame($esperado, $this->mergeSort->sort($entrada));
    }

    public function testIgnoraLasClavesDelArrayDeEntrada(): void
    {
        $this->assertSame([1, 2, 3], $this->mergeSort->sort(['c' => 3, 'a' => 1, 'b' => 2]));
    }

    public function testPrepareInputGeneraTantosEnterosComoElTamanoPedido(): void
    {
        $entrada = $this->mergeSort->prepareInput(1_000);

        $this->assertCount(1_000, $entrada);
        $this->assertContainsOnlyInt($entrada);
        $this->assertTrue(array_is_list($entrada));
    }

    public function testPrepareInputConLaMismaSemillaGeneraLaMismaEntrada(): void
    {
        $otro = new MergeSort(new Randomizer(new Mt19937(42)));

        $this->assertSame($otro->prepareInput(100), $this->mergeSort->prepareInput(100));
    }

    public function testExecuteDevuelveLaEntradaOrdenada(): void
    {
        $entrada = $this->mergeSort->prepareInput(500);
        $esperado = $entrada;
        sort($esperado);

        $this->assertSame($esperado, $this->mergeSort->execute($entrada));
    }

    public function testExecuteRechazaUnaEntradaQueNoEsUnArray(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->mergeSort->execute('no es un array');
    }
}
