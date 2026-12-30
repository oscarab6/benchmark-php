<?php

declare(strict_types=1);

namespace App\Tests\Unit\Algorithm;

use App\Algorithm\AlgorithmRegistry;
use App\Algorithm\MatrixMultiplication;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Random\Engine\Mt19937;
use Random\Randomizer;

final class MatrixMultiplicationTest extends TestCase
{
    private MatrixMultiplication $matmul;

    protected function setUp(): void
    {
        // Semilla fija: los tests con datos aleatorios dan siempre el mismo resultado.
        $this->matmul = new MatrixMultiplication(new Randomizer(new Mt19937(42)));
    }

    public function testSuNombreEnElContratoEsMatmul(): void
    {
        $this->assertSame('matmul', $this->matmul->name());
    }

    public function testTieneUnTamanoMaximoPositivo(): void
    {
        $this->assertGreaterThan(0, $this->matmul->maxSize());
    }

    /**
     * @return iterable<string, array{list<list<int>>, list<list<int>>, list<list<int>>}>
     */
    public static function productosConocidos(): iterable
    {
        // B no es simétrica: detecta que se inviertan los factores o que se
        // recorra B por filas en lugar de por columnas.
        yield 'ejemplo del issue' => [[[1, 2], [3, 4]], [[0, 1], [2, 3]], [[4, 7], [8, 15]]];
        yield '1 × 1' => [[[6]], [[7]], [[42]]];
        yield 'con negativos y ceros' => [[[-1, 0], [2, -3]], [[4, -5], [0, 6]], [[-4, 5], [8, -28]]];
        yield '3 × 3' => [
            [[1, 2, 3], [4, 5, 6], [7, 8, 9]],
            [[9, 8, 7], [6, 5, 4], [3, 2, 1]],
            [[30, 24, 18], [84, 69, 54], [138, 114, 90]],
        ];
    }

    /**
     * @param list<list<int>> $a
     * @param list<list<int>> $b
     * @param list<list<int>> $esperado
     */
    #[DataProvider('productosConocidos')]
    public function testCalculaLosProductosConocidos(array $a, array $b, array $esperado): void
    {
        $this->assertSame($esperado, $this->matmul->execute([$a, $b]));
    }

    public function testMultiplicarPorLaIdentidadNoCambiaLaMatriz(): void
    {
        $size = 20;
        [$a] = $this->matmul->prepareInput($size);
        $identidad = [];
        for ($i = 0; $i < $size; $i++) {
            $identidad[$i] = array_fill(0, $size, 0);
            $identidad[$i][$i] = 1;
        }

        $this->assertSame($a, $this->matmul->execute([$a, $identidad]));
        $this->assertSame($a, $this->matmul->execute([$identidad, $a]));
    }

    public function testPrepareInputGeneraDosMatricesDeEnterosDelTamanoPedido(): void
    {
        $entrada = $this->matmul->prepareInput(15);

        $this->assertCount(2, $entrada);
        foreach ($entrada as $matriz) {
            $this->assertCount(15, $matriz);
            foreach ($matriz as $fila) {
                $this->assertCount(15, $fila);
                $this->assertContainsOnlyInt($fila);
            }
        }
        $this->assertNotSame($entrada[0], $entrada[1]);
    }

    public function testPrepareInputConLaMismaSemillaGeneraLasMismasMatrices(): void
    {
        $otro = new MatrixMultiplication(new Randomizer(new Mt19937(42)));

        $this->assertSame($otro->prepareInput(10), $this->matmul->prepareInput(10));
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function entradasNoValidas(): iterable
    {
        yield 'no es un array' => ['no es un array'];
        yield 'una sola matriz' => [[[[1]]]];
        yield 'un factor que no es una matriz' => [[[[1]], 5]];
        yield 'matrices de distinto tamaño' => [[[[1]], [[1, 2], [3, 4]]]];
        yield 'fila incompleta' => [[[[1, 2], [3]], [[1, 2], [3, 4]]]];
    }

    #[DataProvider('entradasNoValidas')]
    public function testExecuteRechazaLasEntradasNoValidas(mixed $entrada): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->matmul->execute($entrada);
    }

    public function testElRegistroPorDefectoDevuelveMatrixMultiplication(): void
    {
        $this->assertInstanceOf(
            MatrixMultiplication::class,
            AlgorithmRegistry::withDefaults()->get('matmul'),
        );
    }
}
