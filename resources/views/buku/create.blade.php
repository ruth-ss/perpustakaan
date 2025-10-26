@extends('layouts.admin')

@section('content')
<div class="container">
    <h3 class="mb-3">➕ Tambah Buku</h3>

    {{-- Notifikasi error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Tambah Buku --}}
    <form action="{{ route('admin.buku.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Judul Buku</label>
            <input type="text" name="judul" class="form-control" placeholder="Masukkan judul buku" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Penerbit</label>
            <input type="text" name="penerbit" class="form-control" placeholder="Masukkan nama penerbit" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Dimensi</label>
            <input type="text" name="dimensi" class="form-control" placeholder="Contoh: 14x21 cm" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" placeholder="Masukkan jumlah stock" required>
        </div>

        <button type="submit" class="btn btn-success">💾 Simpan</button>
        <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary">← Kembali</a>
    </form>
</div>
@endsection
