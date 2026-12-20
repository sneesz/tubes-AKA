<?php

namespace App\Services;

use InvalidArgumentException;

class GroupCalculator
{
    private int $repeat = 10000;
    private int $warmup = 100;

    public function calculate(
        int $n,
        int $k,
        string $method = 'both'
    ): array {

        if ($n < 1 || $n > 1000) {
            throw new InvalidArgumentException(
                'Jumlah peserta harus 1 sampai 1000.'
            );
        }

        if ($method === 'recursive' || $method === 'both') {
            if ($n > 200) {
                throw new InvalidArgumentException(
                    'Metode rekursif dan perbandingan dibatasi maksimal 200 peserta.'
                );
            }
        }

        if ($k < 1 || $k > $n) {
            throw new InvalidArgumentException(
                'Jumlah kelompok tidak valid.'
            );
        }

        if ($n % $k !== 0) {
            throw new InvalidArgumentException(
                'Jumlah peserta harus habis dibagi kelompok.'
            );
        }

        if (!in_array($method, ['iterative', 'recursive', 'both'], true)) {
            throw new InvalidArgumentException(
                'Metode perhitungan tidak valid.'
            );
        }

        $r = intdiv($n, $k);

        $data = [
            'total_students' => $n,
            'total_groups' => $k,
            'members_per_group' => $r,
            'method' => $method,
            'benchmark_info' => [
                'repeat' => $this->repeat,
                'warmup' => $this->warmup,
                'unit' => 'ms',
            ],
        ];

        if ($method === 'iterative' || $method === 'both') {
            $data['iterative'] = $this->calculateIterative($n, $k, $r);
        }

        if ($method === 'recursive' || $method === 'both') {
            $data['recursive'] = $this->calculateRecursive($n, $k, $r);
        }

        $main = $data['iterative'] ?? $data['recursive'];

        $data['factorial_n'] = $main['factorial_n'];
        $data['factorial_r'] = $main['factorial_r'];
        $data['factorial_k'] = $main['factorial_k'];
        $data['denominator'] = $main['denominator'];
        $data['result'] = $main['result'];
        $data['steps'] = $main['steps'];

        $data['complexity_chart'] = $this->benchmarkGrowth($method);

        return $data;
    }

    // ==========================================
    // PERHITUNGAN ITERATIF
    // ==========================================

    private function calculateIterative(
        int $n,
        int $k,
        int $r
    ): array {

        $fn = $this->factorialIterative($n);
        $fr = $this->factorialIterative($r);
        $fk = $this->factorialIterative($k);

        $denominator = pow($fr, $k) * $fk;
        $hasil = $fn / $denominator;

        $stepTimes = [
            'factorial_n' => $this->benchmark(
                fn() => $this->factorialIterative($n)
            ),

            'factorial_r' => $this->benchmark(
                fn() => $this->factorialIterative($r)
            ),

            'factorial_k' => $this->benchmark(
                fn() => $this->factorialIterative($k)
            ),

            'denominator' => $this->benchmark(
                fn() => pow($fr, $k) * $fk
            ),

            'result' => $this->benchmark(
                fn() => $fn / $denominator
            ),
        ];

        $totalTime = $this->benchmark(function () use ($n, $k, $r) {
            $a = $this->factorialIterative($n);
            $b = $this->factorialIterative($r);
            $c = $this->factorialIterative($k);

            return $a / (pow($b, $k) * $c);
        });

        return [
            'factorial_n' => $fn,
            'factorial_r' => $fr,
            'factorial_k' => $fk,
            'denominator' => $denominator,
            'result' => $hasil,
            'step_times' => $stepTimes,
            'running_time' => $totalTime,
            'steps' => $this->factorialIterativeSteps($n),
        ];
    }

    // ==========================================
    // PERHITUNGAN REKURSIF
    // ==========================================

    private function calculateRecursive(
        int $n,
        int $k,
        int $r
    ): array {

        $fn = $this->factorialRecursive($n);
        $fr = $this->factorialRecursive($r);
        $fk = $this->factorialRecursive($k);

        $denominator = pow($fr, $k) * $fk;
        $hasil = $fn / $denominator;

        $stepTimes = [
            'factorial_n' => $this->benchmark(
                fn() => $this->factorialRecursive($n)
            ),

            'factorial_r' => $this->benchmark(
                fn() => $this->factorialRecursive($r)
            ),

            'factorial_k' => $this->benchmark(
                fn() => $this->factorialRecursive($k)
            ),

            'denominator' => $this->benchmark(
                fn() => pow($fr, $k) * $fk
            ),

            'result' => $this->benchmark(
                fn() => $fn / $denominator
            ),
        ];

        $totalTime = $this->benchmark(function () use ($n, $k, $r) {
            $a = $this->factorialRecursive($n);
            $b = $this->factorialRecursive($r);
            $c = $this->factorialRecursive($k);

            return $a / (pow($b, $k) * $c);
        });

        return [
            'factorial_n' => $fn,
            'factorial_r' => $fr,
            'factorial_k' => $fk,
            'denominator' => $denominator,
            'result' => $hasil,
            'step_times' => $stepTimes,
            'running_time' => $totalTime,
            'steps' => $this->factorialRecursiveTrace($n),
        ];
    }

    // ==========================================
    // BENCHMARK
    // ==========================================

    private function benchmark(callable $callback): float
    {
        for ($i = 0; $i < $this->warmup; $i++) {
            $callback();
        }

        $start = hrtime(true);

        for ($i = 0; $i < $this->repeat; $i++) {
            $callback();
        }

        $end = hrtime(true);

        return (($end - $start) / 1000000) / $this->repeat;
    }

    // ==========================================
    // GRAFIK PERTUMBUHAN
    // ==========================================

    private function benchmarkGrowth(string $method): array
    {
        $sizes = [
            10, 20, 30, 40, 50,
            75, 100, 125, 150, 175, 200
        ];

        if ($method === 'iterative') {
            $sizes[] = 300;
            $sizes[] = 500;
            $sizes[] = 750;
            $sizes[] = 1000;
        }

        $chart = [
            'labels' => $sizes,
            'iterative' => [],
            'recursive' => [],
        ];

        foreach ($sizes as $size) {

            if ($method === 'iterative' || $method === 'both') {
                $chart['iterative'][] =
                    $this->benchmarkGrowthMethod(
                        fn() => $this->factorialIterative($size)
                    );
            }

            if ($method === 'recursive' || $method === 'both') {
                $chart['recursive'][] =
                    $this->benchmarkGrowthMethod(
                        fn() => $this->factorialRecursive($size)
                    );
            }
        }

        return $chart;
    }

    private function benchmarkGrowthMethod(
        callable $callback
    ): float {

        $repeat = 500;

        for ($i = 0; $i < 20; $i++) {
            $callback();
        }

        $start = hrtime(true);

        for ($i = 0; $i < $repeat; $i++) {
            $callback();
        }

        $end = hrtime(true);

        return (($end - $start) / 1000000) / $repeat;
    }

    // ==========================================
    // FAKTORIAL ITERATIF
    // ==========================================

    private function factorialIterative(int $n): float|int
    {
        $hasil = 1;

        for ($i = 1; $i <= $n; $i++) {
            $hasil *= $i;
        }

        return $hasil;
    }

    // ==========================================
    // FAKTORIAL REKURSIF
    // ==========================================

    private function factorialRecursive(int $n): float|int
    {
        if ($n <= 1) {
            return 1;
        }

        return $n * $this->factorialRecursive($n - 1);
    }

    // ==========================================
    // TRACE ITERATIF
    // ==========================================

    private function factorialIterativeSteps(int $n): array
    {
        $hasil = 1;
        $steps = [];

        for ($i = 1; $i <= $n; $i++) {
            $sebelumnya = $hasil;
            $hasil *= $i;

            if ($n <= 50 || $i <= 5 || $i === $n) {
                $steps[] = [
                    'iteration' => $i,
                    'phase' => 'iteration',
                    'operation' => $sebelumnya . ' × ' . $i,
                    'result' => $hasil,
                ];
            }
        }

        return $steps;
    }

    // ==========================================
    // TRACE REKURSIF
    // ==========================================

    private function factorialRecursiveTrace(int $n): array
    {
        $steps = [];

        $this->recursiveTraceProcess($n, $steps);

        return $steps;
    }

    private function recursiveTraceProcess(
        int $n,
        array &$steps
    ): float|int {

        $steps[] = [
            'iteration' => $n,
            'phase' => 'call',
            'operation' => 'factorial(' . $n . ') dipanggil',
            'result' => 'Menunggu',
        ];

        if ($n <= 1) {
            $steps[] = [
                'iteration' => $n,
                'phase' => 'base',
                'operation' => 'factorial(1) = 1',
                'result' => 1,
            ];

            return 1;
        }

        $sebelumnya = $this->recursiveTraceProcess(
            $n - 1,
            $steps
        );

        $hasil = $n * $sebelumnya;

        $steps[] = [
            'iteration' => $n,
            'phase' => 'unwinding',
            'operation' => $n . ' × ' . $sebelumnya,
            'result' => $hasil,
        ];

        return $hasil;
    }
}