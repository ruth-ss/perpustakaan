<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $anggota = Anggota::first();

        if (!$anggota) {
            return view('anggota.dashboard', [
                'anggota' => $user,
                'peminjamans' => collect(),
            ]);
        }

        $peminjamans = Peminjaman::with('buku')
            ->where('anggota_id', $anggota->id)
            ->orderBy('tanggal_pinjam', 'desc')
            ->get()
            ->map(function ($peminjaman) {
                if ($peminjaman->is_returned == 1) {
                    $peminjaman->status = 'Sudah Dikembalikan';
                } else {
                    $peminjaman->status = 'Belum Dikembalikan';
                }
                return $peminjaman;
            });

        return view('anggota.dashboard', compact('anggota', 'peminjamans'));
    }


    public function index()
    {
        $anggota = Anggota::all();
        return view('admin.anggota.index', compact('anggota'));
    }

    public function create()
    {
        $lastAnggota = Anggota::orderBy('id', 'desc')->first();
        $newNumber = $lastAnggota ? (int) substr($lastAnggota->no_anggota, 1) + 1 : 1;
        $nextNoAnggota = 'A' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        return view('admin.anggota.create', compact('nextNoAnggota'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'tanggal_lahir' => 'required|date',
            'email' => 'required|email',
        ]);

        // Ambil anggota terakhir
        $lastAnggota = Anggota::orderBy('id', 'desc')->first();

        if ($lastAnggota) {
            // Ambil angka terakhir dari no_anggota (misal A002 -> 2)
            $lastNumber = (int) substr($lastAnggota->no_anggota, 1);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $no_anggota = 'A' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        Anggota::create([
            'no_anggota' => $no_anggota,
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'email' => $request->email,
            'stock' => $request->stock ?? 0,
        ]);

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil ditambahkan!');
    }


    public function edit(Anggota $anggota)
    {
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $request->validate([
            'no_anggota' => 'required|unique:anggotas,no_anggota,' . $anggota->id,
            'nama' => 'required',
            'tanggal_lahir' => 'required|date',
            'email' => 'required',
        ]);

        $anggota->update($request->all());

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy(Anggota $anggota)
    {
        $anggota->delete();

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil dihapus!');
    }
}
