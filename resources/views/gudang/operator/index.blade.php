@extends('layouts.app')

@section('content')
@php
    $tugasMasuk = \App\Models\BarangMasuk::where('status', 'diproses_operator')->count();
    $tugasKeluar = \App\Models\BarangKeluar::where('status_proses', 'approved')->count();
@endphp

<div class="page-heading d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h3 class="font-bold mb-1">Dashboard Operator Gudang</h3>
        <p class="text-muted mb-0">Prioritaskan eksekusi penempatan dan pengeluaran fisik.</p>
    </div>
    
    <div class="d-flex align-items-center">
        <form method="GET" class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm shadow-sm" style="width: 260px;">
                <span class="input-group-text bg-primary text-white border-primary"><i class="bi bi-calendar3"></i></span>
                <input type="text" name="date_range" id="filter_date" class="form-control" placeholder="Pilih Periode..." value="{{ $dateRange ?? '' }}">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
            @if(!empty($dateRange)) <a href="{{ route('operator.dashboard') }}" class="btn btn-sm btn-outline-danger shadow-sm"><i class="bi bi-x-lg"></i></a> @endif
        </form>
    </div>
</div>

<div class="page-content">
    <!-- Kotak Info Beban Kerja -->
    <div class="row mb-4">
        <div class="col-12 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100 bg-info bg-opacity-10" style="border-radius: 10px;">
                <div class="card-body p-4 text-center">
                    <h6 class="text-info font-bold mb-2"><i class="bi bi-box-arrow-in-down fs-4 d-block mb-1"></i>Tugas Penempatan</h6>
                    <h2 class="font-extrabold text-info mb-0">{{ $tugasMasuk }}</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100 bg-danger bg-opacity-10" style="border-radius: 10px;">
                <div class="card-body p-4 text-center">
                    <h6 class="text-danger font-bold mb-2"><i class="bi bi-box-arrow-up fs-4 d-block mb-1"></i>Tugas Pengeluaran</h6>
                    <h2 class="font-extrabold text-danger mb-0">{{ $tugasKeluar }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik -->
    <div class="row">
        <div class="col-12 col-xl-8 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">Antrean Beban Tugas Lapangan</h5></div>
                <div class="card-body"><canvas id="mainChart" style="max-height: 350px;"></canvas></div>
            </div>
        </div>
        <div class="col-12 col-xl-4 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-header bg-transparent border-0"><h5 class="card-title mb-0">Panduan Tugas</h5></div>
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <span class="badge bg-info p-2 me-3 rounded-circle"><i class="bi bi-circle-fill text-info"></i></span>
                        <div><h6 class="mb-0 font-bold">Biru Muda (Penempatan)</h6><small class="text-muted">Ambil barang di staging area, pindahkan ke rak tujuan sesuai intruksi.</small></div>
                    </div>
                    <div class="d-flex align-items-start">
                        <span class="badge bg-danger p-2 me-3 rounded-circle"><i class="bi bi-circle-fill text-danger"></i></span>
                        <div><h6 class="mb-0 font-bold">Merah (Pengeluaran)</h6><small class="text-muted">Ambil barang dari rak, serahkan ke pemohon yang tercatat.</small></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
            labels: ['Tugas Penempatan', 'Tugas Pengeluaran'],
            datasets: [{ data: [{{ $tugasMasuk ?? 0 }}, {{ $tugasKeluar ?? 0 }}], backgroundColor: ['#0dcaf0', '#dc3545'], borderWidth: 2 }]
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