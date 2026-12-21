<?php

declare(strict_types=1);

namespace App\Tests\Unit\Algorithm;

use App\Algorithm\AlgorithmRegistry;
use App\Algorithm\Fibonacci;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class FibonacciTest extends TestCase
{
    private Fibonacci $fibonacci;

    protected function setUp(): void
    {
        $this->fibonacci = new Fibonacci();
    }

    public function testSuNombreEnElContratoEsFibonacci(): void
    {
        $this->assertSame('fibonacci', $this->fibonacci->name());
    }

    public function testElTamanoMaximoAdmiteAlMenosUnMillon(): void
    {
        $this->assertGreaterThanOrEqual(1_000_000, $this->fibonacci->maxSize());
    }

    /**
     * Valores de F(n) módulo 1 000 000 007.
     *
     * @return iterable<string, array{int, int}>
     */
    public static function valoresConocidos(): iterable
    {
        yield 'F(0)' => [0, 0];
        yield 'F(1)' => [1, 1];
        yield 'F(2)' => [2, 1];
        yield 'F(10)' => [10, 55];
        yield 'F(92), el último que cabe en 64 bits sin módulo' => [92, 965_550_172];
        yield 'F(93), el primero que no cabe en 64 bits sin módulo' => [93, 720_754_435];
        yield 'F(100)' => [100, 687_995_182];
        yield 'F(1000)' => [1000, 517_691_607];
    }

    #[DataProvider('valoresConocidos')]
    public function testCalculaLosValoresConocidos(int $n, int $esperado): void
    {
        $this->assertSame($esperado, $this->fibonacci->execute($n));
    }

    public function testCalculaFDeUnMillon(): void
    {
        $this->assertSame(918_091_266, $this->fibonacci->execute(1_000_000));
    }

    public function testElResultadoEsUnEnteroDentroDelRangoDelModulo(): void
    {
        foreach ([0, 1, 50, 93, 500, 12_345, 100_000] as $n) {
            $resultado = $this->fibonacci->execute($n);

            $this->assertIsInt($resultado);
            $this->assertGreaterThanOrEqual(0, $resultado);
            $this->assertLessThan(Fibonacci::MODULO, $resultado);
        }
    }

    public function testPrepareInputDevuelveElIndicePedido(): void
    {
        $this->assertSame(10, $this->fibonacci->prepareInput(10));
    }

    public function testDosEjecucionesConsecutivasDanElMismoValor(): void
    {
        $primera = $this->fibonacci->execute(10_000);
        $segunda = $this->fibonacci->execute(10_000);

        $this->assertSame($primera, $segunda);
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function entradasNoValidas(): iterable
    {
        yield 'texto' => ['10'];
        yield 'negativo' => [-1];
        yield 'decimal' => [1.5];
    }

    #[DataProvider('entradasNoValidas')]
    public function testExecuteRechazaLasEntradasNoValidas(mixed $entrada): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->fibonacci->execute($entrada);
    }

    public function testElRegistroPorDefectoDevuelveFibonacci(): void
    {
        $this->assertInstanceOf(Fibonacci::class, AlgorithmRegistry::withDefaults()->get('fibonacci'));
    }
}
