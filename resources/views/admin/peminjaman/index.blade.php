@extends('layouts.admin')

@section('content')
<h3 class="mb-4">🔄 Transaksi Peminjaman</h3>

<a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary mb-3">+ Tambah Peminjaman</a>

<table class="table table-bordered table-striped">
  <thead class="table-primary">
    <tr>
      <th>No</th>
      <th>Tanggal Pinjam</th>
      <th>Anggota</th>
      <th>Buku</th>
      <th>Jumlah</th>
      <th>Tanggal Kembali</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse($peminjamans as $index => $peminjaman)
    <tr>
      <td>{{ $index + 1 }}</td>
      <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y') }}</td>
      <td>{{ $peminjaman->anggota->nama }}</td>
      <td>{{ $peminjaman->buku->judul }}</td>
      <td>{{ $peminjaman->jumlah_pinjam }}</td>
      <td>{{ $peminjaman->tanggal_kembali ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d-m-Y') : '-' }}</td>
      <td>
        @if($peminjaman->is_returned)
          <span class="badge bg-success">Sudah Kembali</span>
        @else
          <span class="badge bg-danger">Belum Kembali</span>
        @endif
      </td>
      <td>
        <!-- Tombol Kembalikan -->
        @if(!$peminjaman->is_returned)
        <form action="{{ route('admin.peminjaman.kembalikan', $peminjaman->id) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Tandai buku ini sudah dikembalikan?')">
            @csrf
            @method('PUT')
            <button type="submit" class="btn btn-sm btn-success">Kembalikan</button>
        </form>
        @endif

        <!-- Tombol Hapus -->
        <form action="{{ route('admin.peminjaman.destroy', $peminjaman->id) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Hapus data ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
        </form>
      </td>
    </tr>
    @empty
    <tr>
      <td colspan="8" class="text-center">Belum ada data peminjaman</td>
    </tr>
    @endforelse
  </tbody>
</table>
@endsection
