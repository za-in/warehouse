@extends('layouts.app')

@section('content')
<div class="page-heading d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h3 class="font-bold mb-1">Dashboard Eksekutif PPC</h3>
        <p class="text-muted mb-0">Pantau pergerakan stok volume gudang secara menyeluruh.</p>
    </div>
    
    <div class="d-flex align-items-center">
        <form method="GET" class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm shadow-sm" style="width: 260px;">
                <span class="input-group-text bg-primary text-white border-primary"><i class="bi bi-calendar3"></i></span>
                <input type="text" name="date_range" id="filter_date" class="form-control" placeholder="Periode Laporan..." value="{{ $dateRange ?? '' }}">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
            @if(!empty($dateRange)) <a href="{{ route('manager.dashboard') }}" class="btn btn-sm btn-outline-danger shadow-sm"><i class="bi bi-x-lg"></i></a> @endif
        </form>
    </div>
</div>

<div class="page-content">
    <section class="row mb-4">
        <div class="col-6 col-lg-3 mb-3">
            <div class="card bg-primary text-white border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-body">
                    <h6 class="text-white opacity-75 mb-1"><i class="bi bi-box-arrow-in-right me-2"></i>Total Masuk</h6>
                    <h3 class="text-white mb-0 font-extrabold">{{ $totalMasuk ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="card bg-success text-white border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-body">
                    <h6 class="text-white opacity-75 mb-1"><i class="bi bi-box-arrow-right me-2"></i>Total Keluar</h6>
                    <h3 class="text-white mb-0 font-extrabold">{{ $totalKeluar ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="card bg-info text-white border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-body">
                    <h6 class="text-white opacity-75 mb-1"><i class="bi bi-stack me-2"></i>Stok Saat Ini</h6>
                    <h3 class="text-white mb-0 font-extrabold">{{ $totalStok ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="card bg-danger text-white border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-body">
                    <h6 class="text-white opacity-75 mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Stok Menipis</h6>
                    <h3 class="text-white mb-0 font-extrabold">{{ $stokMenipis ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Grafik -->
    <section class="row">
        <div class="col-12 col-xl-9 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">Komparasi Volume Gudang Global</h5></div>
                <div class="card-body"><canvas id="mainChart" style="max-height: 400px;"></canvas></div>
            </div>
        </div>
        <div class="col-12 col-xl-3 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">Status Tren</h5></div>
                <div class="card-body">
                    <p class="small text-muted mb-3">Grafik di samping menampilkan metrik pergerakan aset fisik secara garis besar.</p>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small font-bold text-primary">Inbound (Masuk)</span>
                        <i class="bi bi-circle-fill text-primary" style="font-size: 0.5rem;"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small font-bold text-success">Outbound (Keluar)</span>
                        <i class="bi bi-circle-fill text-success" style="font-size: 0.5rem;"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small font-bold text-info">Sisa Inventory</span>
                        <i class="bi bi-circle-fill text-info" style="font-size: 0.5rem;"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small font-bold text-danger">Kritis (< 10 Pcs)</span>
                        <i class="bi bi-circle-fill text-danger" style="font-size: 0.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    flatpickr("#filter_date", { mode: "range", dateFormat: "Y-m-d" });

    const ctx = document.getElementById('mainChart').getContext('2d');
    let chartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Masuk', 'Keluar', 'Stok Saat Ini', 'Stok Kritis'],
            datasets: [{
                data: [{{ $totalMasuk ?? 0 }}, {{ $totalKeluar ?? 0 }}, {{ $totalStok ?? 0 }}, {{ $stokMenipis ?? 0 }}],
                backgroundColor: ['#0d6efd', '#198754', '#0dcaf0', '#dc3545'], borderRadius: 5
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true }, x: { grid: { display: false } } } }
    });

    const updateChartTheme = () => {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const color = isDark ? '#e8eaf3' : '#6c757d';
        const gridColor = isDark ? '#323a58' : '#e9ecef';
        
        chartInstance.options.scales.x.ticks.color = color;
        chartInstance.options.scales.y.ticks.color = color;
        chartInstance.options.scales.y.grid.color = gridColor;
        chartInstance.update();
    };
    new MutationObserver(updateChartTheme).observe(document.documentElement, { attributes: true, attributeFilter: ['data-bs-theme'] });
    updateChartTheme();
});
</script>
@endpush