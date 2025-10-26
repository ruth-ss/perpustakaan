@extends('layouts.admin')

@section('content')
<h3>📚 Data Buku</h3>
<a href="{{ route('buku.create') }}" class="btn btn-primary mb-2">+ Tambah Buku</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Judul Buku</th>
            <th>Penerbit</th>
            <th>Dimensi</th>
            <th>Stock</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($bukus as $buku)
        <tr>
            <td>{{ $buku->judul }}</td>
            <td>{{ $buku->penerbit }}</td>
            <td>{{ $buku->dimensi }}</td>
            <td>{{ $buku->stock }}</td>
            <td>
                <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Belum ada data buku</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
