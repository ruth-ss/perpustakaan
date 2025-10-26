@extends('layouts.anggota')


@section('content')
<div class="container mt-4">
    <h3 class="mb-3">📚 Dashboard Anggota</h3>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5>Selamat datang, <strong>{{ $anggota->nama ?? auth()->user()->name }}</strong>!</h5>
            <p class="text-muted">Berikut data peminjaman buku Anda:</p>

            <table class="table table-bordered">
    <thead>
        <tr>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($peminjamans as $peminjaman)
            <tr>
                <td>{{ $peminjaman->buku->judul ?? '-' }}</td>
                <td>{{ $peminjaman->tanggal_pinjam }}</td>
                <td>{{ $peminjaman->tanggal_kembali ?? '-' }}</td>
                <td>
                    @if ($peminjaman->status === 'Sudah Dikembalikan')
                        <span class="badge bg-success">{{ $peminjaman->status }}</span>
                    @else
                        <span class="badge bg-danger">{{ $peminjaman->status }}</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">Belum ada data peminjaman</td>
            </tr>
        @endforelse
    </tbody>
</table>

        </div>
    </div>
</div>
@endsection
