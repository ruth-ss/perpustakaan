<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['buku', 'anggota'])
            ->where('is_returned', true)
            ->orderBy('tanggal_kembali', 'desc')
            ->get();

        return view('admin.pengembalian.index', compact('peminjamans'));
    }
}
