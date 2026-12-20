@extends('layouts.app')

@section('title', 'Riwayat · Student Group Calculator')

@section('content')
<div class="page-intro">
    <span class="eyebrow">RIWAYAT</span>
    <h1>Perhitungan sebelumnya</h1>
    <p>Semua simulasi yang berhasil dihitung tersimpan di database.</p>
</div>

@if ($histories->isEmpty())
    <div class="empty-state"><div class="empty-icon">⌁</div><h2>Belum ada riwayat</h2><p>Mulai hitung kemungkinan pembagian kelompok untuk melihat aktivitas di sini.</p><a class="button primary" href="{{ route('calculator') }}">Mulai menghitung</a></div>
@else
    <div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Peserta</th><th>Kelompok</th><th>Anggota/kelompok</th><th>Hasil</th><th>Aksi</th></tr></thead><tbody>
    @foreach ($histories as $item)
        <tr>
            <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $item->total_students }}</td><td>{{ $item->total_groups }}</td><td>{{ $item->members_per_group }}</td>
            <td class="result-cell">{{ $item->result }}</td>
            <td><form action="{{ route('history.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus riwayat ini?')">@csrf @method('DELETE')<button class="delete-button" type="submit">Hapus</button></form></td>
        </tr>
    @endforeach
    </tbody></table></div>
    <div class="pagination">{{ $histories->links() }}</div>
@endif
@endsection
