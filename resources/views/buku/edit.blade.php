@extends('layouts.admin')

@section('content')
<div class="container">
    <h3 class="mb-3">✏️ Edit Buku</h3>

    {{-- Tampilkan error validasi --}}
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

    {{-- Form Edit Buku --}}
    <form action="{{ route('admin.buku.update', $buku->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Judul Buku</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $buku->judul) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Penerbit</label>
            <input type="text" name="penerbit" class="form-control" value="{{ old('penerbit', $buku->penerbit) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Dimensi</label>
            <input type="text" name="dimensi" class="form-control" value="{{ old('dimensi', $buku->dimensi) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="{{ old('stock', $buku->stock) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">💾 Update</button>
        <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary">← Kembali</a>
    </form>
</div>
@endsection
