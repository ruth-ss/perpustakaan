<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $weeks = [];
        $data = [];

        for ($i = 7; $i >= 0; $i--) {
            $startOfWeek = Carbon::now()->subWeeks($i)->startOfWeek();
            $endOfWeek = Carbon::now()->subWeeks($i)->endOfWeek();

            $weeks[] = $startOfWeek->format('d M') . ' - ' . $endOfWeek->format('d M');

            $count = Peminjaman::whereBetween('tanggal_pinjam', [$startOfWeek, $endOfWeek])->count();
            $data[] = $count;
        }

        return view('admin.dashboard', compact('weeks', 'data'));
    }
}
