@extends('layouts.admin')

@section('content')
<h3 class="mb-4">➕ Tambah Peminjaman</h3>

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="{{ route('admin.peminjaman.store') }}" method="POST" class="card p-4">
  @csrf

  <div class="mb-3">
    <label class="form-label">Anggota</label>
    <select name="anggota_id" class="form-select" required>
      <option value="">-- Pilih Anggota --</option>
      @foreach($anggotas as $anggota)
        <option value="{{ $anggota->id }}">{{ $anggota->no_anggota }} - {{ $anggota->nama }}</option>
      @endforeach
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Buku</label>
    <select name="buku_id" class="form-select" required>
      <option value="">-- Pilih Buku --</option>
      @foreach($bukus as $buku)
        <option value="{{ $buku->id }}">{{ $buku->judul }} (Stok: {{ $buku->stock }})</option>
      @endforeach
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Tanggal Pinjam</label>
    <input type="date" name="tanggal_pinjam" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Tanggal Kembali (opsional)</label>
    <input type="date" name="tanggal_kembali" class="form-control">
    <small class="text-muted">Jika diisi, peminjaman akan langsung dianggap sudah dikembalikan.</small>
  </div>

  <div class="mb-3">
    <label for="jumlah_pinjam" class="form-label">Jumlah Pinjam</label>
    <input type="number" name="jumlah_pinjam" class="form-control" min="1" value="1" required>
</div>


  <div class="d-flex justify-content-between">
    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
  </div>
</form>
@endsection
