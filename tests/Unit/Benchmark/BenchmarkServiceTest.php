<?php

declare(strict_types=1);

namespace App\Tests\Unit\Benchmark;

use App\Algorithm\Algorithm;
use App\Algorithm\AlgorithmNotImplementedException;
use App\Algorithm\AlgorithmRegistry;
use App\Algorithm\UnknownAlgorithmException;
use App\Benchmark\BenchmarkService;
use App\Benchmark\Clock;
use App\Benchmark\InvalidSizeException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * No usa el reloj real: el tiempo cambia en cada máquina y el test fallaría
 * por casualidad. Se usan dobles de prueba definidos al final del fichero:
 * un reloj falso, un algoritmo espía y un registro de eventos compartido.
 */
final class BenchmarkServiceTest extends TestCase
{
    private const MS = 1_000_000;

    private EventLog $log;
    private SpyAlgorithm $algorithm;

    protected function setUp(): void
    {
        $this->log = new EventLog();
        $this->algorithm = new SpyAlgorithm($this->log);
    }

    public function testDevuelveLaMedianaDeLasDuraciones(): void
    {
        $service = $this->service($this->clockWithDurations([5 * self::MS, 1 * self::MS, 3 * self::MS, 9 * self::MS, 2 * self::MS]));

        $result = $service->run('spy', 100);

        $this->assertSame(3.0, $result->timeMs);
    }

    public function testConvierteNanosegundosAMilisegundosConDecimales(): void
    {
        $service = $this->service($this->clockWithDurations(array_fill(0, 5, 1_500_000)));

        $result = $service->run('spy', 100);

        $this->assertSame(1.5, $result->timeMs);
    }

    public function testEjecutaExactamenteCincoVeces(): void
    {
        $result = $this->service()->run('spy', 100);

        $this->assertSame(5, $this->algorithm->prepareCalls);
        $this->assertSame(5, $this->algorithm->executeCalls);
        $this->assertSame(5, $result->runs);
    }

    public function testLaPreparacionDeLaEntradaNoSeMide(): void
    {
        $this->service()->run('spy', 100);

        $this->assertSame(
            array_merge(...array_fill(0, 5, ['prepare', 'clock', 'execute', 'clock'])),
            $this->log->events,
        );
    }

    public function testCadaEjecucionUsaUnaEntradaNueva(): void
    {
        $this->service()->run('spy', 100);

        $this->assertSame(['input-1', 'input-2', 'input-3', 'input-4', 'input-5'], $this->algorithm->receivedInputs);
        $this->assertSame([100, 100, 100, 100, 100], $this->algorithm->requestedSizes);
    }

    public function testDevuelveLosCamposDelResultado(): void
    {
        $result = $this->service()->run('SPY', 100);

        $this->assertSame([
            'language' => 'php',
            'algorithm' => 'spy',
            'size' => 100,
            'timeMs' => 1.0,
            'runs' => 5,
        ], $result->toArray());
        $this->assertSame(json_encode($result->toArray()), json_encode($result));
    }

    /**
     * @return iterable<string, array{int}>
     */
    public static function invalidSizes(): iterable
    {
        yield 'cero' => [0];
        yield 'negativo' => [-5];
        yield 'mayor que el máximo' => [SpyAlgorithm::MAX_SIZE + 1];
    }

    #[DataProvider('invalidSizes')]
    public function testUnTamanoInvalidoLanzaExcepcion(int $size): void
    {
        $this->expectException(InvalidSizeException::class);

        $this->service()->run('spy', $size);
    }

    #[DataProvider('invalidSizes')]
    public function testConUnTamanoInvalidoNoSeEjecutaElAlgoritmo(int $size): void
    {
        try {
            $this->service()->run('spy', $size);
            $this->fail('Se esperaba InvalidSizeException');
        } catch (InvalidSizeException) {
        }

        $this->assertSame(0, $this->algorithm->prepareCalls);
        $this->assertSame(0, $this->algorithm->executeCalls);
    }

    public function testElTamanoMaximoSiSeAdmite(): void
    {
        $result = $this->service()->run('spy', SpyAlgorithm::MAX_SIZE);

        $this->assertSame(SpyAlgorithm::MAX_SIZE, $result->size);
    }

    public function testPropagaLaExcepcionDeAlgoritmoDesconocido(): void
    {
        $this->expectException(UnknownAlgorithmException::class);

        $this->service()->run('burbuja', 100);
    }

    public function testPropagaLaExcepcionDeAlgoritmoNoImplementado(): void
    {
        $this->expectException(AlgorithmNotImplementedException::class);

        $this->service()->run('quicksort', 100);
    }

    private function service(?Clock $clock = null): BenchmarkService
    {
        return new BenchmarkService(
            new AlgorithmRegistry($this->algorithm),
            $clock ?? $this->clockWithDurations(array_fill(0, 5, 1 * self::MS)),
        );
    }

    /**
     * Reloj falso que devuelve dos instantes por ejecución (inicio y fin),
     * separados por la duración indicada.
     *
     * @param list<int> $durationsNs
     */
    private function clockWithDurations(array $durationsNs): FakeClock
    {
        $instants = [];
        $now = 1_000 * self::MS;
        foreach ($durationsNs as $duration) {
            $instants[] = $now;
            $instants[] = $now + $duration;
            $now += $duration + 50 * self::MS;
        }

        return new FakeClock($this->log, $instants);
    }
}

/**
 * Registro de eventos compartido por el reloj falso y el algoritmo espía,
 * para comprobar el orden de las llamadas.
 */
final class EventLog
{
    /** @var list<string> */
    public array $events = [];
}

final class FakeClock implements Clock
{
    /**
     * @param list<int> $instants instantes en ns que devolverá now(), en orden
     */
    public function __construct(private readonly EventLog $log, private array $instants)
    {
    }

    public function now(): int
    {
        $this->log->events[] = 'clock';

        $instant = array_shift($this->instants);
        if ($instant === null) {
            throw new \LogicException('El reloj falso se ha quedado sin instantes');
        }

        return $instant;
    }
}

/**
 * Algoritmo espía: no ordena nada, solo cuenta las llamadas y guarda las entradas.
 */
final class SpyAlgorithm implements Algorithm
{
    public const MAX_SIZE = 1_000;

    public int $prepareCalls = 0;
    public int $executeCalls = 0;

    /** @var list<int> */
    public array $requestedSizes = [];

    /** @var list<mixed> */
    public array $receivedInputs = [];

    public function __construct(private readonly EventLog $log)
    {
    }

    public function name(): string
    {
        return 'spy';
    }

    public function maxSize(): int
    {
        return self::MAX_SIZE;
    }

    public function prepareInput(int $size): mixed
    {
        $this->log->events[] = 'prepare';
        $this->prepareCalls++;
        $this->requestedSizes[] = $size;

        return 'input-' . $this->prepareCalls;
    }

    public function execute(mixed $input): mixed
    {
        $this->log->events[] = 'execute';
        $this->executeCalls++;
        $this->receivedInputs[] = $input;

        return $input;
    }
}
