@extends('layouts.admin')

@section('content')
<h3>📦 Transaksi Pengembalian</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Buku</th>
            <th>Nama Anggota</th>
            <th>Tanggal Pinjam</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjamans as $peminjaman)
        <tr>
            <td>{{ $peminjaman->buku->judul }}</td>
            <td>{{ $peminjaman->anggota->nama }}</td>
            <td>{{ $peminjaman->tanggal_pinjam }}</td>
            <td><button class="btn btn-sm btn-success">Kembalikan</button></td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">Belum ada data pengembalian</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
