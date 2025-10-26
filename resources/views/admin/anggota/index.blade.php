@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Daftar Anggota</h3>
    <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary mb-3">+ Tambah Anggota</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No Anggota</th>
                <th>Nama</th>
                <th>Tanggal Lahir</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($anggota as $a)
            <tr>
                <td>{{ $a->no_anggota }}</td>
                <td>{{ $a->nama }}</td>
                <td>{{ $a->tanggal_lahir }}</td>
                <td>{{ $a->email }}</td>
                <td>
                    <a href="{{ route('admin.anggota.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.anggota.destroy', $a->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
