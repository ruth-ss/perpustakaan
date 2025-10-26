@extends('layouts.admin')

@section('content')
<div class="container py-4">
    @if(auth()->user()->role === 'admin')
        <h2 class="fw-bold mb-4 text-primary d-flex align-items-center">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard Admin
        </h2>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-gradient-primary text-white h-100">
                    <div class="card-body">
                        <h6>Total Peminjaman</h6>
                        <h3 class="fw-bold">{{ \App\Models\Peminjaman::count() }}</h3>
                        <small class="opacity-75">Semua waktu</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-gradient-success text-white h-100">
                    <div class="card-body">
                        <h6>Total Buku</h6>
                        <h3 class="fw-bold">{{ \App\Models\Buku::count() }}</h3>
                        <small class="opacity-75">Tersedia di perpustakaan</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-gradient-info text-white h-100">
                    <div class="card-body">
                        <h6>Total Anggota</h6>
                        <h3 class="fw-bold">{{ \App\Models\Anggota::count() }}</h3>
                        <small class="opacity-75">Terdaftar di sistem</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-bar-chart-line me-2"></i> Rekap Peminjaman per Minggu</h5>
            </div>
            <div class="card-body bg-light">
                <canvas id="chartPeminjaman" height="120"></canvas>
            </div>
        </div>

    @elseif(auth()->user()->role === 'anggota')
        <h2 class="fw-bold mb-4 text-primary">Selamat Datang, {{ auth()->user()->name }}</h2>
        <p>Ini adalah halaman dashboard anggota. Menu dan fitur lainnya tidak ditampilkan.</p>
    @endif
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

@if(auth()->user()->role === 'admin')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('chartPeminjaman').getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($weeks ?? []) !!},
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: {!! json_encode($data ?? []) !!},
                fill: true,
                tension: 0.3,
                backgroundColor: 'rgba(54, 162, 235, 0.15)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 3,
                pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    labels: { color: '#333', font: { size: 13 } }
                },
                tooltip: {
                    backgroundColor: '#fff',
                    titleColor: '#000',
                    bodyColor: '#000',
                    borderColor: 'rgba(0,0,0,0.1)',
                    borderWidth: 1
                }
            },
            scales: {
                x: {
                    ticks: { color: '#333' },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                y: {
                    beginAtZero: true,
                    ticks: { color: '#333', stepSize: 1 },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                }
            }
        }
    });
});
</script>
@endif

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #007bff, #00b4d8);
}
.bg-gradient-success {
    background: linear-gradient(135deg, #28a745, #00c853);
}
.bg-gradient-info {
    background: linear-gradient(135deg, #17a2b8, #00bcd4);
}
</style>
@endsection
