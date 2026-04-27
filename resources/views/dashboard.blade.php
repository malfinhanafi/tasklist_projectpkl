@extends('layouts.app')

@section('content')

<h4 class="mb-3">
    Halo, {{ session('nama') }}
</h4>

@if($terlambat > 0)
<div class="alert alert-danger">
    Ada {{ $terlambat }} tugas terlambat!
</div>
@endif

<h3 class="mb-4">Dashboard</h3>

<div class="row g-4">

    <div class="col-md-3">
        <div class="card dashboard-card bg-primary text-white">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <h6>Total</h6>
                    <h2>{{ $total }}</h2>
                </div>
                <i class="bi bi-list-task fs-1"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dashboard-card bg-success text-white">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <h6>Selesai</h6>
                    <h2>{{ $selesai }}</h2>
                </div>
                <i class="bi bi-check-circle fs-1"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dashboard-card bg-warning text-dark">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <h6>Proses</h6>
                    <h2>{{ $proses }}</h2>
                </div>
                <i class="bi bi-hourglass-split fs-1"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dashboard-card bg-danger text-white">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <h6>Terlambat</h6>
                    <h2>{{ $terlambat }}</h2>
                </div>
                <i class="bi bi-exclamation-circle fs-1"></i>
            </div>
        </div>
    </div>

</div>

<div class="card mt-5 p-4 shadow-sm">
    <h5>Statistik Tugas</h5>
    <canvas id="myChart"></canvas>
</div>

<script>
const ctx = document.getElementById('myChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Proses', 'Selesai', 'Terlambat'],
        datasets: [{
            label: 'Jumlah Tugas',
            data: [
                {{ $proses }},
                {{ $selesai }},
                {{ $terlambat }}
            ]
        }]
    }
});
</script>

@endsection