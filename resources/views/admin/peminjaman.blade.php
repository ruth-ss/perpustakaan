@extends('layouts.admin')

@section('content')
<h3>🔄 Transaksi Peminjaman</h3>
<a href="#" class="btn btn-primary mb-2">+ Tambah Peminjaman</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Tanggal Pinjam</th>
            <th>Nama Anggota</th>
            <th>Buku</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjamans as $peminjaman)
        <tr>
            <td>{{ $peminjaman->tanggal_pinjam }}</td>
            <td>{{ $peminjaman->anggota->nama }}</td>
            <td>{{ $peminjaman->buku->judul }}</td>
            <td><button class="btn btn-sm btn-danger">Hapus</button></td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">Belum ada data peminjaman</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
