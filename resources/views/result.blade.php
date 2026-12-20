
@extends('layouts.app')

@section('title', 'Hasil Perhitungan · Student Group Calculator')

@section('content')

@php
    $isIterative = isset($result['iterative']);
    $isRecursive = isset($result['recursive']);
    $isBoth = $isIterative && $isRecursive;

    if ($isBoth) {
        $methodName = 'Iteratif & Rekursif';
    } elseif ($isIterative) {
        $methodName = 'Iteratif';
    } else {
        $methodName = 'Rekursif';
    }

    $iterativeTime = $result['iterative']['running_time'] ?? 0;
    $recursiveTime = $result['recursive']['running_time'] ?? 0;

    $fasterMethod = '-';

    if ($isBoth) {
        $fasterMethod = $iterativeTime <= $recursiveTime
            ? 'Iteratif'
            : 'Rekursif';
    }

    $benchmarkSteps = [
        'factorial_n' => 'Faktorial n!',
        'factorial_r' => 'Faktorial r!',
        'factorial_k' => 'Faktorial k!',
        'denominator' => 'Perhitungan penyebut',
        'result' => 'Perhitungan hasil akhir',
    ];
@endphp

<style>

    .result-intro {
        margin-bottom: 30px;
    }

    .method-badge {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        background: #eee9ff;
        color: #7045c5;
    }

    .iterative-badge {
        background: #e5f0ff;
        color: #3478d4;
    }

    .recursive-badge {
        background: #f3e8ff;
        color: #9333c8;
    }

    .comparison-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .method-card {
        padding: 24px;
    }

    .method-card h3 {
        margin: 18px 0 10px;
    }

    .method-card p {
        line-height: 1.7;
    }

    .method-time {
        font-size: 25px;
        font-weight: 700;
        margin-top: 20px;
        overflow-wrap: anywhere;
    }

    .method-time small {
        font-size: 13px;
    }

    .chart-panel {
        padding: 28px;
    }

    .chart-description {
        color: #888;
        line-height: 1.7;
        margin-bottom: 25px;
    }

    .chart-container {
        width: 100%;
        height: 380px;
        position: relative;
    }

    .complexity-note {
        margin-top: 24px;
        padding: 18px;
        background: #f5f3ff;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .complexity-note b {
        color: #7045c5;
    }

    .complexity-note span {
        line-height: 1.7;
        font-size: 13px;
        color: #666;
    }

    .winner-note {
        margin-top: 20px;
        padding: 18px;
        border-radius: 12px;
        background: #f5f3ff;
        line-height: 1.7;
    }

    .equation-detail p {
        display: flex;
        justify-content: space-between;
        gap: 15px;
    }

    .equation-detail strong {
        overflow-wrap: anywhere;
        text-align: right;
    }

    .result-cell {
        font-weight: 600;
    }

    .benchmark-table {
        min-width: 650px;
    }

    .phase-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
    }

    .phase-call {
        background: #e5f0ff;
        color: #3478d4;
    }

    .phase-base {
        background: #dcfce7;
        color: #16803c;
    }

    .phase-unwinding {
        background: #f3e8ff;
        color: #9333c8;
    }

    .phase-iteration {
        background: #eee9ff;
        color: #7045c5;
    }

    .table-wrap {
        overflow-x: auto;
    }

    @media (max-width: 650px) {

        .comparison-grid {
            grid-template-columns: 1fr;
        }

        .chart-panel {
            padding: 16px;
        }

        .chart-container {
            height: 320px;
        }

        .method-time {
            font-size: 21px;
        }

    }

</style>

{{-- INTRODUCTION --}}

<div class="page-intro result-intro">

    <span class="eyebrow">HASIL PERHITUNGAN</span>

    <h1>Ada banyak cara untuk berkelompok.</h1>

    <p>
        Berikut hasil simulasi pembagian peserta
        menggunakan algoritma faktorial.
    </p>

    <div style="margin-top: 15px;">

        <span class="method-badge">
            Metode: {{ $methodName }}
        </span>

    </div>

</div>

{{-- HASIL UTAMA --}}

<section class="result-hero">

    <div>

        <span class="eyebrow">
            TOTAL KEMUNGKINAN PEMBAGIAN
        </span>

        <div class="big-result">
            {{ $result['result'] }}
        </div>

        <p>kemungkinan berbeda</p>

    </div>

    <div class="result-summary">

        <div>
            <small>Jumlah peserta</small>
            <strong>
                {{ number_format($result['total_students']) }}
            </strong>
        </div>

        <div>
            <small>Jumlah kelompok</small>
            <strong>
                {{ number_format($result['total_groups']) }}
            </strong>
        </div>

        <div>
            <small>Anggota per kelompok</small>
            <strong>
                {{ number_format($result['members_per_group']) }}
            </strong>
        </div>

    </div>

</section>

{{-- METODE ALGORITMA --}}

<section class="section">

    <div class="section-heading">

        <div>
            <span class="eyebrow">METODE ALGORITMA</span>
            <h2>Algoritma yang digunakan</h2>
        </div>

    </div>

    <div class="comparison-grid">

        @if($isIterative)

            <div class="panel method-card">

                <span class="method-badge iterative-badge">
                    ITERATIF
                </span>

                <h3>Perulangan (Looping)</h3>

                <p>
                    Menghitung faktorial dengan perulangan
                    dari angka 1 sampai n. Setiap iterasi
                    mengalikan hasil sebelumnya dengan
                    angka berikutnya.
                </p>

                <div class="method-time">
                    {{ number_format($iterativeTime, 8) }}
                    <small>ms</small>
                </div>

                <small>Rata-rata running time</small>

            </div>

        @endif

        @if($isRecursive)

            <div class="panel method-card">

                <span class="method-badge recursive-badge">
                    REKURSIF
                </span>

                <h3>Pemanggilan Fungsi</h3>

                <p>
                    Menghitung faktorial dengan memanggil
                    fungsi yang sama secara berulang
                    sampai mencapai kondisi dasar.
                </p>

                <div class="method-time">
                    {{ number_format($recursiveTime, 8) }}
                    <small>ms</small>
                </div>

                <small>Rata-rata running time</small>

            </div>

        @endif

    </div>

</section>

{{-- GRAFIK --}}

<section class="section">

    <div class="section-heading">

        <div>
            <span class="eyebrow">ANALISIS KOMPLEKSITAS O(n)</span>
            <h2>Pertumbuhan Running Time Faktorial</h2>
        </div>

    </div>

    <div class="panel chart-panel">

        <p class="chart-description">

            Grafik membandingkan waktu eksekusi algoritma
            faktorial iteratif dan rekursif berdasarkan
            peningkatan jumlah input (n).

            Setiap titik merupakan rata-rata pengukuran
            sebanyak 500 pengulangan setelah warmup.

        </p>

        <div class="chart-container">
            <canvas id="factorialGrowthChart"></canvas>
        </div>

        <div class="complexity-note">

            <b>Kompleksitas waktu: O(n)</b>

            <span>
                Algoritma faktorial iteratif melakukan
                perulangan sebanyak n kali. Algoritma
                faktorial rekursif melakukan pemanggilan
                fungsi sebanyak n kali. Keduanya memiliki
                kompleksitas waktu linear.
            </span>

        </div>

        @if($isBoth)

            <div class="winner-note">

                <b>Hasil benchmark: {{ $fasterMethod }}</b>

                <p>

                    @if($iterativeTime < $recursiveTime)

                        Pada pengujian input saat ini,
                        iteratif memiliki running time
                        lebih rendah dibandingkan rekursif.

                    @elseif($recursiveTime < $iterativeTime)

                        Pada pengujian input saat ini,
                        rekursif memiliki running time
                        lebih rendah dibandingkan iteratif.

                    @else

                        Kedua metode memiliki running time
                        yang sama pada pengujian ini.

                    @endif

                </p>

                <p>
                    Perbedaan hasil benchmark dapat dipengaruhi
                    oleh kondisi perangkat dan lingkungan PHP.
                </p>

            </div>

        @endif

    </div>

</section>

{{-- DETAIL BENCHMARK --}}

<section class="section">

    <div class="section-heading">

        <div>
            <span class="eyebrow">DETAIL BENCHMARK</span>
            <h2>Waktu Setiap Proses</h2>
        </div>

    </div>

    <div class="complexity-note">

        <b>Informasi Benchmark</b>

        <span>
            Jumlah pengulangan:
            {{ number_format($result['benchmark_info']['repeat']) }}
            kali.
        </span>

        <span>
            Warmup:
            {{ number_format($result['benchmark_info']['warmup']) }}
            kali.
        </span>

        <span>
            Satuan pengukuran: Milidetik (ms).
        </span>

    </div>

    <div class="table-wrap">

        <table class="benchmark-table">

            <thead>

                <tr>

                    <th>Proses</th>

                    @if($isIterative)
                        <th>Iteratif (ms)</th>
                    @endif

                    @if($isRecursive)
                        <th>Rekursif (ms)</th>
                    @endif

                    @if($isBoth)
                        <th>Selisih (ms)</th>
                        <th>Rasio</th>
                    @endif

                </tr>

            </thead>

            <tbody>

                @foreach($benchmarkSteps as $key => $label)

                    @php

                        $it = $result['iterative']['step_times'][$key] ?? null;

                        $re = $result['recursive']['step_times'][$key] ?? null;

                        $difference = null;
                        $ratio = null;

                        if ($isBoth) {

                            $difference = abs($it - $re);

                            if (min($it, $re) > 0) {

                                $ratio = max($it, $re)
                                    / min($it, $re);

                            }

                        }

                    @endphp

                    <tr>

                        <td>{{ $label }}</td>

                        @if($isIterative)

                            <td>
                                {{ number_format($it, 8) }}
                            </td>

                        @endif

                        @if($isRecursive)

                            <td>
                                {{ number_format($re, 8) }}
                            </td>

                        @endif

                        @if($isBoth)

                            <td>
                                {{ number_format($difference, 8) }}
                            </td>

                            <td>
                                {{ $ratio !== null
                                    ? number_format($ratio, 2) . 'x'
                                    : '-' }}
                            </td>

                        @endif

                    </tr>

                @endforeach

                <tr>

                    <th>Total Running Time</th>

                    @if($isIterative)

                        <th>
                            {{ number_format($iterativeTime, 8) }}
                        </th>

                    @endif

                    @if($isRecursive)

                        <th>
                            {{ number_format($recursiveTime, 8) }}
                        </th>

                    @endif

                    @if($isBoth)

                        <th>
                            {{ number_format(
                                abs($iterativeTime - $recursiveTime),
                                8
                            ) }}
                        </th>

                        <th>
                            {{ min($iterativeTime, $recursiveTime) > 0
                                ? number_format(
                                    max($iterativeTime, $recursiveTime)
                                    / min($iterativeTime, $recursiveTime),
                                    2
                                ) . 'x'
                                : '-' }}
                        </th>

                    @endif

                </tr>

            </tbody>

        </table>

    </div>

    <div class="complexity-note">

        <b>Keterangan benchmark</b>

        <span>
            Selisih merupakan perbedaan waktu kedua metode.
            Rasio merupakan perbandingan waktu metode yang
            lebih lambat terhadap metode yang lebih cepat.
        </span>

        <span>
            Pengukuran dilakukan berulang untuk mengurangi
            pengaruh variasi waktu eksekusi.
        </span>

    </div>

</section>

{{-- LANGKAH MATEMATIS --}}

<section class="section">

    <div class="section-heading">

        <div>
            <span class="eyebrow">LANGKAH MATEMATIS</span>
            <h2>Proses Perhitungan</h2>
        </div>

        <a class="text-link" href="{{ route('calculator') }}">
            Hitung lagi →
        </a>

    </div>

    <div class="panel calculation-panel">

        <h3>Rumus pembagian kelompok</h3>

        <div class="equation">

            P = {{ $result['total_students'] }}!
            ÷
            (({{ $result['members_per_group'] }}!)<sup>{{ $result['total_groups'] }}</sup>
            × {{ $result['total_groups'] }}!)

        </div>

        <div class="equation-detail">

            <p>
                <span>Faktorial n (n!)</span>
                <strong>{{ $result['factorial_n'] }}</strong>
            </p>

            <p>
                <span>Faktorial r (r!)</span>
                <strong>{{ $result['factorial_r'] }}</strong>
            </p>

            <p>
                <span>Faktorial k (k!)</span>
                <strong>{{ $result['factorial_k'] }}</strong>
            </p>

            <p>
                <span>
                    Penyebut (r!)<sup>k</sup> × k!
                </span>

                <strong>{{ $result['denominator'] }}</strong>
            </p>

        </div>

        <div class="final-equation">

            P = {{ $result['factorial_n'] }}
            ÷ {{ $result['denominator'] }}
            = <b>{{ $result['result'] }}</b>

        </div>

    </div>

</section>

{{-- TRACE ALGORITMA --}}

<section class="section">

    <div class="section-heading">

        <div>

            <span class="eyebrow">LANGKAH ALGORITMA</span>

            <h2>
                {{ $isRecursive && !$isIterative
                    ? 'Proses Faktorial Rekursif'
                    : 'Proses Faktorial Iteratif' }}
            </h2>

        </div>

        <p>
            @if($isRecursive && !$isIterative)

                Tabel memperlihatkan pemanggilan fungsi,
                base case, dan proses unwinding.

            @else

                Tabel memperlihatkan proses perkalian
                pada setiap iterasi faktorial.

            @endif
        </p>

    </div>

    <div class="table-wrap">

        <table>

            <thead>

                <tr>

                    <th>Iterasi</th>

                    @if($isRecursive && !$isIterative)
                        <th>Fase</th>
                    @endif

                    <th>Operasi</th>
                    <th>Hasil</th>

                </tr>

            </thead>

            <tbody>

                @foreach($result['steps'] as $step)

                    <tr>

                        <td>{{ $step['iteration'] }}</td>

                        @if($isRecursive && !$isIterative)

                            <td>

                                @if($step['phase'] === 'call')

                                    <span class="phase-badge phase-call">
                                        Pemanggilan
                                    </span>

                                @elseif($step['phase'] === 'base')

                                    <span class="phase-badge phase-base">
                                        Base Case
                                    </span>

                                @else

                                    <span class="phase-badge phase-unwinding">
                                        Unwinding
                                    </span>

                                @endif

                            </td>

                        @endif

                        <td>{{ $step['operation'] }}</td>

                        <td class="result-cell">
                            {{ $step['result'] }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="complexity-note">

        @if($isRecursive && !$isIterative)

            <b>Tiga fase rekursi</b>

            <span>
                Pemanggilan: fungsi memanggil dirinya sendiri
                hingga mencapai kondisi dasar.
            </span>

            <span>
                Base case: kondisi penghentian rekursi,
                yaitu factorial(1) = 1.
            </span>

            <span>
                Unwinding: hasil dikembalikan secara bertahap
                dari pemanggilan terdalam hingga pemanggilan awal.
            </span>

        @else

            <b>Kompleksitas waktu: O(n)</b>

            <span>
                Algoritma iteratif melakukan n operasi
                perkalian menggunakan perulangan.
            </span>

        @endif

    </div>

</section>

{{-- BOTTOM ACTIONS --}}

<div class="bottom-actions">

    <a class="button primary" href="{{ route('calculator') }}">
        Perhitungan baru →
    </a>

    <a class="button secondary" href="{{ route('history') }}">
        Lihat riwayat
    </a>

</div>

{{-- CHART.JS --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    const growthData = @json($result['complexity_chart']);

    const datasets = [];

    if (growthData.iterative.length > 0) {

        datasets.push({

            label: 'Iteratif O(n)',

            data: growthData.iterative,

            borderColor: '#4385e5',
            backgroundColor: '#4385e5',

            borderWidth: 3,
            pointRadius: 4,
            pointHoverRadius: 7,
            tension: 0.25

        });

    }

    if (growthData.recursive.length > 0) {

        datasets.push({

            label: 'Rekursif O(n)',

            data: growthData.recursive,

            borderColor: '#a855f7',
            backgroundColor: '#a855f7',

            borderWidth: 3,
            pointRadius: 4,
            pointHoverRadius: 7,
            tension: 0.25

        });

    }

    const chartElement = document.getElementById(
        'factorialGrowthChart'
    );

    new Chart(chartElement, {

        type: 'line',

        data: {

            labels: growthData.labels,

            datasets: datasets

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            interaction: {

                intersect: false,
                mode: 'index'

            },

            plugins: {

                legend: {

                    position: 'top',

                    labels: {

                        usePointStyle: true,
                        padding: 20

                    }

                },

                tooltip: {

                    callbacks: {

                        title: function(items) {

                            return 'Jumlah input n = ' +
                                items[0].label;

                        },

                        label: function(context) {

                            return context.dataset.label +
                                ': ' +
                                context.parsed.y.toFixed(8) +
                                ' ms';

                        }

                    }

                }

            },

            scales: {

                x: {

                    title: {

                        display: true,
                        text: 'Jumlah Input (n)'

                    }

                },

                y: {

                    beginAtZero: true,

                    title: {

                        display: true,
                        text: 'Running Time (ms)'

                    }

                }

            }

        }

    });

</script>

@endsection
