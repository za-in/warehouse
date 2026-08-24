@extends('layouts.app')

@section('content')
@php
    // 1. Data Utama (Stat Cards)
    $totalItem = \App\Models\BarangMasuk::count();
    $antreanPlotting = \App\Models\BarangMasuk::where('status', 'approved')
        ->where(function($q) { $q->whereNull('zonasi_rak')->orWhere('zonasi_rak', ''); })->count();
    
    // Hitung rak yang kapasitas terpakainya (berat) masih di bawah batas maksimal
    $rakTersedia = \App\Models\MasterRak::whereColumn('berat_terpakai', '<', 'maks_berat')->count();
    $totalRak = \App\Models\MasterRak::count();

    // 2. Data Panel Ringkasan Status
    $statDiajukan = \App\Models\BarangMasuk::where('status', 'pending')->count();
    $statDiPlotting = \App\Models\BarangMasuk::where('status', 'diproses_operator')->count();
    $statSelesai = \App\Models\BarangMasuk::whereIn('status', ['terkonfirmasi', 'selesai'])->count();
    $statReqKeluar = \App\Models\BarangKeluar::where('status_proses', 'pending')->count();
    $statKeluarSelesai = \App\Models\BarangKeluar::where('status_proses', 'selesai')->count();
@endphp

<div class="page-heading d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h3 class="font-bold mb-1">Dashboard Foreman</h3>
        <p class="text-muted mb-0">Kendali alur plotting dokumen aktual real-time.</p>
    </div>
    
    <div class="d-flex align-items-center">
        <form method="GET" class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm shadow-sm" style="width: 260px;">
                <span class="input-group-text bg-primary text-white border-primary"><i class="bi bi-calendar3"></i></span>
                <input type="text" name="date_range" id="filter_date" class="form-control" placeholder="Pilih Periode..." value="{{ $dateRange ?? '' }}">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
            @if(!empty($dateRange)) 
                <a href="{{ route('foreman.dashboard') }}" class="btn btn-sm btn-outline-danger shadow-sm"><i class="bi bi-x-lg"></i></a> 
            @endif
        </form>
    </div>
</div>

<div class="page-content">
    <!-- Kotak Informasi (3 Kolom) -->
    <div class="row mb-4">
        <!-- Card 1: Total Terdaftar -->
        <div class="col-12 col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 3.5rem; height: 3.5rem;">
                        <i class="bi bi-boxes fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted font-semibold small mb-1">Total Terdaftar</h6>
                        <h3 class="font-extrabold mb-0 fs-3">{{ $totalItem }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card 2: Menunggu Plotting -->
        <div class="col-12 col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 3.5rem; height: 3.5rem;">
                        <i class="bi bi-geo-alt-fill fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted font-semibold small mb-1">Menunggu Plotting</h6>
                        <h3 class="font-extrabold mb-0 fs-3">{{ $antreanPlotting }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card 3: Rak Tersedia -->
        <div class="col-12 col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 3.5rem; height: 3.5rem;">
                        <i class="bi bi-grid-1x2-fill fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted font-semibold small mb-1">Kapasitas Rak Tersedia</h6>
                        <h3 class="font-extrabold mb-0 fs-3">{{ $rakTersedia }} <span class="fs-6 font-normal text-muted">/ {{ $totalRak }}</span></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik & Daftar Status -->
    <div class="row">
        <!-- Sisi Kiri: Grafik -->
        <div class="col-12 col-xl-7 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-header bg-transparent border-0 border-bottom pb-3">
                    <h5 class="card-title mb-0">Rasio Ploting Lokasi</h5>
                </div>
                <div class="card-body pt-4">
                    <canvas id="mainChart" style="max-height: 320px;"></canvas>
                    <div class="d-flex justify-content-center mt-4 gap-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-circle-fill text-success me-2" style="font-size: 0.6rem;"></i>
                            <span class="small font-semibold">Sudah Diplot</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-circle-fill text-warning me-2" style="font-size: 0.6rem;"></i>
                            <span class="small font-semibold">Belum Diplot</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sisi Kanan: Panel Ringkasan Status -->
        <div class="col-12 col-xl-5 mb-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                <div class="card-header bg-transparent border-0 border-bottom pb-3">
                    <h5 class="card-title mb-0">Ringkasan Status Aktual</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-4 py-3 border-bottom-0">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-file-earmark-plus text-primary me-3 fs-5"></i>
                                <div>
                                    <h6 class="mb-0 font-semibold">Diajukan</h6>
                                    <small class="text-muted">Menunggu ACC SPV</small>
                                </div>
                            </div>
                            <span class="badge bg-primary rounded-pill px-3 py-2">{{ $statDiajukan }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-4 py-3 border-bottom-0">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check2-square text-info me-3 fs-5"></i>
                                <div>
                                    <h6 class="mb-0 font-semibold">Di-ACC</h6>
                                    <small class="text-muted">Tugas Plotting Foreman</small>
                                </div>
                            </div>
                            <span class="badge bg-info rounded-pill px-3 py-2">{{ $antreanPlotting }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-4 py-3 border-bottom-0">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-truck text-warning me-3 fs-5"></i>
                                <div>
                                    <h6 class="mb-0 font-semibold">Di-Plotting</h6>
                                    <small class="text-muted">Proses Operator</small>
                                </div>
                            </div>
                            <span class="badge bg-warning rounded-pill px-3 py-2">{{ $statDiPlotting }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-4 py-3 border-bottom-0">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-box-seam text-success me-3 fs-5"></i>
                                <div>
                                    <h6 class="mb-0 font-semibold">Selesai di Rak</h6>
                                    <small class="text-muted">Stok Terkonfirmasi</small>
                                </div>
                            </div>
                            <span class="badge bg-success rounded-pill px-3 py-2">{{ $statSelesai }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-4 py-3 border-bottom-0">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-box-arrow-up text-danger me-3 fs-5"></i>
                                <div>
                                    <h6 class="mb-0 font-semibold">Request Keluar</h6>
                                    <small class="text-muted">Menunggu Proses Keluar</small>
                                </div>
                            </div>
                            <span class="badge bg-danger rounded-pill px-3 py-2">{{ $statReqKeluar }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-4 py-3 border-bottom-0">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-door-open text-secondary me-3 fs-5"></i>
                                <div>
                                    <h6 class="mb-0 font-semibold">Telah Keluar</h6>
                                    <small class="text-muted">Barang Selesai Dikeluarkan</small>
                                </div>
                            </div>
                            <span class="badge bg-secondary rounded-pill px-3 py-2">{{ $statKeluarSelesai }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-4 mb-3 small text-muted">
        Dikembangkan oleh Zainal Arivin (NIM: 2023240012)
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    flatpickr("#filter_date", { mode: "range", dateFormat: "Y-m-d" });
    
    // Logika perhitungan grafik
    const terplot = {{ ($totalItem ?? 0) - ($antreanPlotting ?? 0) }};
    const belumTerplot = {{ $antreanPlotting ?? 0 }};
    
    const ctx = document.getElementById('mainChart').getContext('2d');
    let chartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Sudah Diplot', 'Belum Diplot'],
            datasets: [{ 
                data: [terplot, belumTerplot], 
                backgroundColor: ['#198754', '#ffc107'], 
                borderWidth: 2,
                hoverOffset: 4
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false, 
            cutout: '70%',
            plugins: { 
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed !== null) {
                                label += context.parsed + ' Item';
                            }
                            return label;
                        }
                    }
                }
            } 
        }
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