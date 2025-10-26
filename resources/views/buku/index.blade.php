@extends('layouts.admin')

@section('content')
<h3 class="mb-4">📖 Data Buku</h3>

{{-- Tombol tambah buku --}}
<a href="{{ route('admin.buku.create') }}" class="btn btn-primary mb-2">+ Tambah Buku</a>

{{-- Notifikasi sukses --}}
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
  <thead class="table-primary">
    <tr>
      <th>No</th>
      <th>Judul Buku</th>
      <th>Penerbit</th>
      <th>Dimensi</th>
      <th>Stock</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse($bukus as $index => $buku)
    <tr>
      <td>{{ $index + 1 }}</td>
      <td>{{ $buku->judul }}</td>
      <td>{{ $buku->penerbit }}</td>
      <td>{{ $buku->dimensi }}</td>
      <td>{{ $buku->stock }}</td>
      <td>
        {{-- Tombol Edit --}}
        <a href="{{ route('admin.buku.edit', $buku->id) }}" class="btn btn-sm btn-warning">Edit</a>

        {{-- Tombol Hapus (pakai form DELETE) --}}
        <form action="{{ route('admin.buku.destroy', $buku->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="btn btn-sm btn-danger"
                    onclick="return confirm('Yakin ingin menghapus buku ini?')">
                Hapus
            </button>
        </form>
      </td>
    </tr>
    @empty
    <tr>
      <td colspan="6" class="text-center">Belum ada data buku</td>
    </tr>
    @endforelse
  </tbody>
</table>
@endsection
