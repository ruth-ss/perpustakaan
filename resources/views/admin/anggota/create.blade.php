@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Tambah Anggota</h3>

    <form action="{{ route('admin.anggota.store') }}" method="POST">
        @csrf

        <!-- No Anggota otomatis -->
        <div class="mb-3">
            <label>No Anggota</label>
            <input type="text" name="no_anggota" class="form-control" 
                   value="{{ $nextNoAnggota ?? '' }}" readonly>
        </div>

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
