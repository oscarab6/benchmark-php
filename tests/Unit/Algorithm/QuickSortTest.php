<?php

declare(strict_types=1);

namespace App\Tests\Unit\Algorithm;

use App\Algorithm\AlgorithmRegistry;
use App\Algorithm\QuickSort;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Random\Engine\Mt19937;
use Random\Randomizer;

final class QuickSortTest extends TestCase
{
    /**
     * Tamaño de las entradas desfavorables. Con la implementación correcta se ordenan
     * en milisegundos; si QuickSort degenerase a O(n²), la suite se volvería mucho más
     * lenta, pero el test no fallaría por ello (ver entradasDesfavorables()).
     */
    private const TAMANO_DESFAVORABLE = 50_000;

    private QuickSort $quickSort;

    protected function setUp(): void
    {
        // Semilla fija: los tests con datos aleatorios dan siempre el mismo resultado.
        $this->quickSort = new QuickSort(new Randomizer(new Mt19937(42)));
    }

    public function testSuNombreEnElContratoEsQuicksort(): void
    {
        $this->assertSame('quicksort', $this->quickSort->name());
    }

    public function testTieneUnTamanoMaximoPositivo(): void
    {
        $this->assertGreaterThan(0, $this->quickSort->maxSize());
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
        yield 'ejemplo del issue' => [[4, -1, 4, 0], [-1, 0, 4, 4]];
    }

    /**
     * @param list<int> $entrada
     * @param list<int> $esperado
     */
    #[DataProvider('casosConocidos')]
    public function testOrdenaLosCasosConocidos(array $entrada, array $esperado): void
    {
        $this->assertSame($esperado, $this->quickSort->sort($entrada));
    }

    public function testOrdenaIgualQueSortDePhpConUnaEntradaAleatoriaGrande(): void
    {
        $entrada = $this->quickSort->prepareInput(10_000);
        $esperado = $entrada;
        sort($esperado);

        $this->assertSame($esperado, $this->quickSort->sort($entrada));
    }

    /**
     * Prueba de estrés y regresión con entradas que hacen degenerar a QuickSort si el
     * pivote o la partición están mal elegidos: ordenadas (pivote en un extremo) y con
     * muchos repetidos (partición que no se reduce a la mitad).
     *
     * Solo comprueba que el resultado es correcto. No mide el tiempo ni cuenta
     * comparaciones, así que por sí sola no garantiza detectar una implementación
     * O(n²): en ese caso seguiría pasando, aunque haría la suite mucho más lenta.
     *
     * @return iterable<string, array{list<int>}>
     */
    public static function entradasDesfavorables(): iterable
    {
        $n = self::TAMANO_DESFAVORABLE;

        yield 'ordenada' => [range(1, $n)];
        yield 'ordenada al revés' => [range($n, 1)];
        yield 'todos iguales' => [array_fill(0, $n, 7)];
        yield 'pocos valores distintos' => [array_map(fn (int $i): int => $i % 4, range(0, $n - 1))];
    }

    /**
     * @param list<int> $entrada
     */
    #[DataProvider('entradasDesfavorables')]
    public function testOrdenaEntradasGrandesDesfavorables(array $entrada): void
    {
        $esperado = $entrada;
        sort($esperado);

        $this->assertSame($esperado, $this->quickSort->sort($entrada));
    }

    public function testIgnoraLasClavesDelArrayDeEntrada(): void
    {
        $this->assertSame([1, 2, 3], $this->quickSort->sort(['c' => 3, 'a' => 1, 'b' => 2]));
    }

    public function testNoModificaElArrayRecibido(): void
    {
        $entrada = [3, 1, 2];

        $this->quickSort->sort($entrada);

        $this->assertSame([3, 1, 2], $entrada);
    }

    public function testPrepareInputGeneraTantosEnterosComoElTamanoPedido(): void
    {
        $entrada = $this->quickSort->prepareInput(1_000);

        $this->assertCount(1_000, $entrada);
        $this->assertContainsOnlyInt($entrada);
        $this->assertTrue(array_is_list($entrada));
    }

    public function testPrepareInputGeneraValoresEnElRangoDelContrato(): void
    {
        $entrada = $this->quickSort->prepareInput(10_000);

        $this->assertGreaterThanOrEqual(-1_000_000, min($entrada));
        $this->assertLessThanOrEqual(1_000_000, max($entrada));
    }

    public function testPrepareInputConLaMismaSemillaGeneraLaMismaEntrada(): void
    {
        $otro = new QuickSort(new Randomizer(new Mt19937(42)));

        $this->assertSame($otro->prepareInput(100), $this->quickSort->prepareInput(100));
    }

    public function testExecuteDevuelveLaEntradaOrdenada(): void
    {
        $entrada = $this->quickSort->prepareInput(500);
        $esperado = $entrada;
        sort($esperado);

        $this->assertSame($esperado, $this->quickSort->execute($entrada));
    }

    public function testExecuteOrdenaElEjemploDelCriterioDeAceptacion(): void
    {
        // Criterio de aceptación del issue #24, tal cual: a través de execute(),
        // que es el método del contrato Algorithm que usa el benchmark.
        $this->assertSame([-1, 0, 4, 4], $this->quickSort->execute([4, -1, 4, 0]));
    }

    public function testExecuteRechazaUnaEntradaQueNoEsUnArray(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->quickSort->execute('no es un array');
    }

    public function testElRegistroPorDefectoDevuelveQuickSort(): void
    {
        $this->assertInstanceOf(QuickSort::class, AlgorithmRegistry::withDefaults()->get('quicksort'));
    }
}
