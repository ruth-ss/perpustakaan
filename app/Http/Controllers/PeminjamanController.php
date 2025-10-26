<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['anggota', 'buku'])->get();
        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $anggotas = Anggota::all();
        $bukus = Buku::where('stock', '>', 0)->get();
        return view('admin.peminjaman.create', compact('anggotas', 'bukus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam' => 'required|integer|min:1'
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stock < $request->jumlah_pinjam) {
            return back()->with('error', 'Stok buku tidak mencukupi!');
        }
        $buku->decrement('stock', $request->jumlah_pinjam);

        Peminjaman::create([
            'anggota_id' => $request->anggota_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'is_returned' => false,
        ]);

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil disimpan!');
    }
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->buku->increment('stock', $peminjaman->jumlah_pinjam);

        $peminjaman->update([
            'is_returned' => true,
            'tanggal_kembali' => now(),
        ]);

        return redirect()->route('admin.peminjaman.index')
                        ->with('success', 'Buku berhasil dikembalikan!');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if (!$peminjaman->is_returned) {
            $peminjaman->buku->increment('stock', $peminjaman->jumlah_pinjam);
        }

        $peminjaman->delete();

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus dan stok dikembalikan!');
    }
}
