@extends('layouts.app')

@section('title', 'Dashboard · Student Group Calculator')

@section('content')
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">EDUCATION · ALGORITHM</span>
        <h1>Hitung kemungkinan,<br><span>pahami algoritmanya.</span></h1>
        <p>Simulasikan banyak cara membagi peserta ke kelompok berukuran sama dengan konsep faktorial dan algoritma iteratif O(n).</p>
        <div class="hero-actions">
            <a class="button primary" href="{{ route('calculator') }}">Mulai menghitung <span>→</span></a>
            <a class="button secondary" href="#tentang">Pelajari konsep</a>
        </div>
    </div>
    <div class="hero-art" aria-label="Ilustrasi kelompok siswa">
        <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
        <div class="group-card card-a"><span class="avatar">A</span><b>Kelompok 01</b><small>3 peserta</small></div>
        <div class="group-card card-b"><span class="avatar purple">B</span><b>Kelompok 02</b><small>3 peserta</small></div>
        <div class="math-chip">n! / (r!)<sup>k</sup> · k!</div>
        <div class="spark">✳</div>
    </div>
</section>

<section class="stats-grid">
    <article class="stat-card"><span class="stat-icon blue">▦</span><div><small>Referensi dataset</small><strong>1.000 siswa</strong><p>Students Performance in Exams</p></div></article>
    <article class="stat-card"><span class="stat-icon violet">ƒ</span><div><small>Algoritma utama</small><strong>Faktorial</strong><p>Perhitungan iteratif</p></div></article>
    <article class="stat-card"><span class="stat-icon green">↗</span><div><small>Kompleksitas waktu</small><strong>O(n)</strong><p>Linear terhadap jumlah peserta</p></div></article>
</section>

<section class="section" id="tentang">
    <div class="section-heading"><div><span class="eyebrow">CARA KERJA</span><h2>Dari jumlah peserta menjadi kemungkinan.</h2></div><p>Website menghitung pembagian kelompok sama besar. Kelompok tidak memiliki label, sehingga menukar anggota kelompok secara keseluruhan tidak dihitung sebagai kemungkinan baru.</p></div>
    <div class="steps-grid">
        <article class="step-card"><span>01</span><h3>Masukkan peserta</h3><p>Tentukan jumlah peserta simulasi, maksimal 1.000 sesuai skala dataset.</p></article>
        <article class="step-card"><span>02</span><h3>Tentukan kelompok</h3><p>Pilih jumlah kelompok. Setiap kelompok akan memiliki jumlah anggota yang sama.</p></article>
        <article class="step-card"><span>03</span><h3>Lihat hasilnya</h3><p>Pelajari hasil kombinatorik dan proses faktorial yang dihitung secara iteratif.</p></article>
    </div>
</section>

<section class="dataset-banner">
    <div><span class="eyebrow">SUMBER DATA</span><h2>Students Performance in Exams</h2><p>Dataset pendidikan dari Kaggle digunakan sebagai referensi skala simulasi. Dataset berisi 1.000 baris data siswa, bukan data mahasiswa perguruan tinggi.</p></div>
    <a class="button light" href="https://www.kaggle.com/datasets/spscientist/students-performance-in-exams" target="_blank" rel="noopener">Lihat dataset ↗</a>
</section>

@if ($recent->isNotEmpty())
<section class="section">
    <div class="section-heading"><div><span class="eyebrow">AKTIVITAS TERBARU</span><h2>Perhitungan terakhir</h2></div><a class="text-link" href="{{ route('history') }}">Lihat semua →</a></div>
    <div class="table-wrap"><table><thead><tr><th>Peserta</th><th>Kelompok</th><th>Anggota/kelompok</th><th>Hasil kemungkinan</th></tr></thead><tbody>
    @foreach ($recent as $item)
        <tr><td>{{ $item->total_students }}</td><td>{{ $item->total_groups }}</td><td>{{ $item->members_per_group }}</td><td class="result-cell">{{ $item->result }}</td></tr>
    @endforeach
    </tbody></table></div>
</section>
@endif
@endsection
