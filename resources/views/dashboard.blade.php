@extends('layout.admin')

@section('content')
<h3 class="mb-4">📊 Dashboard</h3>

<div class="card shadow p-3 mb-4">
  <div class="card-body">
    <h5>Rekap Peminjaman per Minggu</h5>
    <canvas id="chart"></canvas>
  </div>
</div>

<script>
  const ctx = document.getElementById('chart');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
      datasets: [{
        label: 'Jumlah Peminjaman',
        data: [5, 8, 3, 9], // contoh data
        borderWidth: 1
      }]
    },
    options: {
      scales: { y: { beginAtZero: true } }
    }
  });
</script>
@endsection
