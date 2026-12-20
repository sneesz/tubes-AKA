
@extends('layouts.app')

@section('title', 'Kalkulator · Student Group Calculator')

@section('content')

<div class="page-intro">
    <span class="eyebrow">KALKULATOR KOMBINATORIK</span>
    <h1>Simulasi pembagian kelompok</h1>
    <p>Masukkan jumlah peserta dan kelompok untuk mengetahui banyak kemungkinan pembagian yang berbeda.</p>
</div>

<div class="calculator-layout">

    <section class="panel calculator-panel">

        <div class="panel-title">
            <span class="panel-icon">ƒ</span>

            <div>
                <h2>Parameter perhitungan</h2>
                <p>Kelompok harus memiliki jumlah anggota yang sama.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('calculator.calculate') }}"
              method="POST"
              id="calculator-form">

            @csrf

            <label for="total_students">
                Jumlah peserta
            </label>

            <div class="input-wrap">
                <input
                    id="total_students"
                    name="total_students"
                    type="number"
                    min="1"
                    max="1000"
                    value="{{ old('total_students', 6) }}"
                    required
                >

                <span>orang</span>
            </div>

            <small class="helper" id="student-helper">
                Rentang iteratif: 1–1.000 peserta.
                Rekursif: 1–200 peserta.
            </small>

            <label for="total_groups" class="label-spaced">
                Jumlah kelompok
            </label>

            <div class="input-wrap">
                <input
                    id="total_groups"
                    name="total_groups"
                    type="number"
                    min="1"
                    value="{{ old('total_groups', 2) }}"
                    required
                >

                <span>kelompok</span>
            </div>

            <small class="helper">
                Jumlah peserta harus habis dibagi jumlah kelompok.
            </small>

            <div class="example-box">

                <b>Contoh cepat</b>

                <div class="example-buttons">

                    <button type="button" data-n="6" data-k="2">
                        6 peserta · 2 kelompok
                    </button>

                    <button type="button" data-n="8" data-k="2">
                        8 peserta · 2 kelompok
                    </button>

                    <button type="button" data-n="9" data-k="3">
                        9 peserta · 3 kelompok
                    </button>

                </div>

            </div>

            <label class="label-spaced">
                Pilih algoritma
            </label>

            <div class="algorithm-options">

                <label class="algorithm-option">

                    <input
                        type="radio"
                        name="method"
                        value="iterative"
                        {{ old('method', 'both') == 'iterative' ? 'checked' : '' }}
                    >

                    <span>
                        <b>Iteratif</b>
                        <small>Menggunakan perulangan (for).</small>
                    </span>

                </label>

                <label class="algorithm-option">

                    <input
                        type="radio"
                        name="method"
                        value="recursive"
                        {{ old('method') == 'recursive' ? 'checked' : '' }}
                    >

                    <span>
                        <b>Rekursif</b>
                        <small>Fungsi memanggil dirinya sendiri.</small>
                    </span>

                </label>

                <label class="algorithm-option">

                    <input
                        type="radio"
                        name="method"
                        value="both"
                        {{ old('method', 'both') == 'both' ? 'checked' : '' }}
                    >

                    <span>
                        <b>Bandingkan Keduanya</b>
                        <small>Menjalankan iteratif dan rekursif.</small>
                    </span>

                </label>

            </div>

            <div id="method-warning"
                 style="display:none; margin-top:12px; padding:12px; background:#fff4e5; color:#925500; border-radius:10px; font-size:13px;">

                Metode rekursif dan perbandingan dibatasi maksimal 200 peserta.

            </div>

            <button class="button primary submit-button"
                    type="submit">

                Hitung kemungkinan <span>→</span>

            </button>

        </form>

    </section>

    <aside class="panel formula-panel">

        <span class="eyebrow">RUMUS YANG DIGUNAKAN</span>

        <div class="formula">

            P =
            <span class="fraction">
                <span>n!</span>
                <span>(r!)<sup>k</sup> × k!</span>
            </span>

        </div>

        <div class="formula-notes">

            <p>
                <b>n</b>
                <span>Jumlah seluruh peserta</span>
            </p>

            <p>
                <b>k</b>
                <span>Jumlah kelompok</span>
            </p>

            <p>
                <b>r</b>
                <span>Anggota setiap kelompok (n ÷ k)</span>
            </p>

        </div>

        <div class="notice">
            <span>ⓘ</span>

            <p>
                Rumus ini berlaku untuk kelompok berukuran sama dan
                tidak berlabel. Menukar Kelompok A dengan B tidak
                menghasilkan susunan baru.
            </p>
        </div>

        <div class="notice">
            <span>ⓘ</span>

            <p>
                Algoritma iteratif menggunakan perulangan, sedangkan
                algoritma rekursif menggunakan pemanggilan fungsi
                secara berulang.
            </p>
        </div>

    </aside>

</div>

<script>

    const studentInput = document.getElementById('total_students');
    const groupInput = document.getElementById('total_groups');

    const warning = document.getElementById('method-warning');
    const helper = document.getElementById('student-helper');

    const form = document.getElementById('calculator-form');

    function selectedMethod() {
        const selected = document.querySelector(
            'input[name="method"]:checked'
        );

        return selected ? selected.value : 'both';
    }

    function validateMethod() {

        const method = selectedMethod();
        const n = Number(studentInput.value);

        if (method === 'iterative') {

            studentInput.max = 1000;
            helper.textContent = 'Rentang input: 1–1.000 peserta.';
            warning.style.display = 'none';

        } else {

            studentInput.max = 200;
            helper.textContent = 'Rentang input: 1–200 peserta.';
            warning.style.display = n > 200 ? 'block' : 'none';

        }
    }

    document.querySelectorAll(
        '.algorithm-option input'
    ).forEach(input => {

        input.addEventListener('change', validateMethod);

    });

    studentInput.addEventListener('input', validateMethod);

    document.querySelectorAll(
        '.example-buttons button'
    ).forEach(button => {

        button.addEventListener('click', function () {

            studentInput.value = this.dataset.n;
            groupInput.value = this.dataset.k;

            validateMethod();

        });

    });

    form.addEventListener('submit', function(event) {

        const method = selectedMethod();
        const n = Number(studentInput.value);
        const k = Number(groupInput.value);

        if (
            (method === 'recursive' || method === 'both')
            && n > 200
        ) {

            event.preventDefault();

            warning.style.display = 'block';

            studentInput.focus();

            return;
        }

        if (n % k !== 0) {

            event.preventDefault();

            alert(
                'Jumlah peserta harus habis dibagi jumlah kelompok.'
            );

            groupInput.focus();

        }

    });

    validateMethod();

</script>

@endsection
