<?php

declare(strict_types=1);

namespace App\Tests\Unit\Benchmark;

use App\Benchmark\Statistics;
use PHPUnit\Framework\TestCase;

final class StatisticsTest extends TestCase
{
    public function testMedianaConNumeroImparDeValores(): void
    {
        $this->assertSame(3.0, Statistics::median([1, 3, 5]));
    }

    public function testMedianaConNumeroParEsLaMediaDeLosDosCentrales(): void
    {
        $this->assertSame(2.5, Statistics::median([1, 2, 3, 4]));
    }

    public function testMedianaConValoresDesordenados(): void
    {
        $this->assertSame(3.0, Statistics::median([5, 1, 3, 9, 2]));
    }

    public function testMedianaDeUnSoloValor(): void
    {
        $this->assertSame(7.0, Statistics::median([7]));
    }

    public function testMedianaConDecimales(): void
    {
        $this->assertSame(1.75, Statistics::median([2.0, 1.5]));
    }

    public function testMedianaDeUnaListaVaciaLanzaExcepcion(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Statistics::median([]);
    }
}
