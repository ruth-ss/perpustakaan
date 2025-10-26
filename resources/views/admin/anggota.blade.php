@extends('layouts.admin')

@section('content')
<h3>👥 Data Anggota</h3>
<a href="{{ route('admin.anggota.create') }}" class="btn btn-primary mb-2">+ Tambah Anggota</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No Anggota</th>
            <th>Nama</th>
            <th>Tanggal Lahir</th>
            <th>Stock</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($anggotas as $anggota)
        <tr>
            <td>{{ $anggota->no_anggota }}</td>
            <td>{{ $anggota->nama }}</td>
            <td>{{ $anggota->tanggal_lahir }}</td>
            <td>{{ $anggota->stock }}</td>
            <td>
                <a href="{{ route('admin.anggota.edit', $anggota->id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('admin.anggota.destroy', $anggota->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus anggota ini?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Belum ada data anggota</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
