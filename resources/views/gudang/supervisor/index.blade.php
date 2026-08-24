@extends('layouts.app')

@section('content')
<div class="page-heading d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h3 class="font-bold mb-1">Dashboard Supervisor Gudang</h3>
        <p class="text-muted mb-0">Monitoring aktivitas gudang dan persetujuan barang.</p>
    </div>
    
    <!-- Filter Minimalis -->
    <div class="d-flex align-items-center">
        <form method="GET" class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm shadow-sm" style="width: 260px;">
                <span class="input-group-text bg-primary text-white border-primary"><i class="bi bi-calendar3"></i></span>
                <input type="text" name="date_range" id="filter_date" class="form-control" placeholder="Pilih Periode..." value="{{ $dateRange ?? '' }}">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
            @if(!empty($dateRange))
                <a href="{{ route('supervisor.index') }}" class="btn btn-sm btn-outline-danger shadow-sm" title="Reset Filter"><i class="bi bi-x-lg"></i></a>
            @endif
        </form>
    </div>
</div>

<div class="page-content spv-dashboard">
    <!-- Kotak Informasi Dikembalikan -->
    <section class="row">
        <div class="col-6 col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                            <div class="stats-icon bg-primary mb-2 d-flex align-items-center justify-content-center"><i class="bi bi-box-arrow-in-right text-white"></i></div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Pending Masuk</h6>
                            <h6 class="font-extrabold mb-0 fs-4">{{ $barangPending ?? 0 }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                            <div class="stats-icon bg-info mb-2 d-flex align-items-center justify-content-center"><i class="bi bi-truck text-white"></i></div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Proses Plotting</h6>
                            <h6 class="font-extrabold mb-0 fs-4">{{ $barangApproved ?? 0 }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                            <div class="stats-icon bg-success mb-2 d-flex align-items-center justify-content-center"><i class="bi bi-check-circle text-white"></i></div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Selesai di Rak</h6>
                            <h6 class="font-extrabold mb-0 fs-4">{{ $barangSelesai ?? 0 }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                            <div class="stats-icon bg-danger mb-2 d-flex align-items-center justify-content-center"><i class="bi bi-box-arrow-up text-white"></i></div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Pending Keluar</h6>
                            <h6 class="font-extrabold mb-0 fs-4">{{ $barangKeluarPending ?? 0 }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Grafik & Penjelasan Indikator -->
    <section class="row">
        <div class="col-12 col-xl-8 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">Distribusi Status Persetujuan</h5></div>
                <div class="card-body">
                    <div style="position: relative; height: 350px;">
                        <canvas id="mainChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-4 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">Indikator Grafik</h5></div>
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <span class="badge bg-primary p-2 me-3 rounded-circle"><i class="bi bi-circle-fill text-primary"></i></span>
                        <div><h6 class="mb-0 font-bold">Biru Tua (Pending Masuk)</h6><small class="text-muted">Butuh persetujuan masuk dari SPV.</small></div>
                    </div>
                    <div class="d-flex align-items-start mb-3">
                        <span class="badge bg-info p-2 me-3 rounded-circle"><i class="bi bi-circle-fill text-info"></i></span>
                        <div><h6 class="mb-0 font-bold">Biru Muda (Proses Plotting)</h6><small class="text-muted">Telah di-ACC, menunggu plotting lokasi Foreman.</small></div>
                    </div>
                    <div class="d-flex align-items-start mb-3">
                        <span class="badge bg-success p-2 me-3 rounded-circle"><i class="bi bi-circle-fill text-success"></i></span>
                        <div><h6 class="mb-0 font-bold">Hijau (Selesai di Rak)</h6><small class="text-muted">Barang telah masuk rak oleh Operator.</small></div>
                    </div>
                    <div class="d-flex align-items-start">
                        <span class="badge bg-danger p-2 me-3 rounded-circle"><i class="bi bi-circle-fill text-danger"></i></span>
                        <div><h6 class="mb-0 font-bold">Merah (Pending Keluar)</h6><small class="text-muted">Permintaan keluar barang butuh ACC SPV.</small></div>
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
        type: 'doughnut',
        data: {
            labels: ['Pending Masuk', 'Proses Plotting', 'Selesai di Rak', 'Pending Keluar'],
            datasets: [{
                data: [{{ $barangPending ?? 0 }}, {{ $barangApproved ?? 0 }}, {{ $barangSelesai ?? 0 }}, {{ $barangKeluarPending ?? 0 }}],
                backgroundColor: ['#0d6efd', '#0dcaf0', '#198754', '#dc3545'], borderWidth: 2
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    const updateChartTheme = () => {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        chartInstance.data.datasets[0].borderColor = isDark ? '#1e2338' : '#ffffff';
        chartInstance.update();
    };
    new MutationObserver(updateChartTheme).observe(document.documentElement, { attributes: true, attributeFilter: ['data-bs-theme'] });
    updateChartTheme();
});
</script>
@endpush