@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Edit Data Anggota</h3>

    <form action="{{ route('admin.anggota.update', $anggota->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>No Anggota</label>
            <input type="text" name="no_anggota" class="form-control" value="{{ $anggota->no_anggota }}" required readonly>
        </div>

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $anggota->nama }}" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" value="{{ $anggota->tanggal_lahir }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="text" name="email" class="form-control" value="{{ $anggota->email }}" required >
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
