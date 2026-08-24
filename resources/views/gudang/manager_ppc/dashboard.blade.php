@extends('layouts.app')

@section('title', 'Dashboard Manager PPC')

@section('content')

<style>
    html { scroll-behavior: smooth; }
    #laporan-masuk, #laporan-keluar, #laporan-stok { scroll-margin-top: 30px; }
</style>

<div class="page-heading mb-0">
    <div class="page-title">
        <div class="row align-items-center">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h4 class="text-dark font-bold mb-1">Dashboard Eksekutif Manager PPC</h4>
                <p class="text-subtitle text-muted small mb-0">Monitoring performa gudang, laporan real-time, dan cetak dokumen.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first d-flex justify-content-md-end align-items-center mb-3 mb-md-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 px-3 py-2 bg-light rounded border-0 shadow-sm" style="font-size: 0.75rem;">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none font-semibold text-primary">Eksekutif</a></li>
                        <li class="breadcrumb-item active text-secondary" aria-current="page">Manager Dashboard</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<hr class="my-4 text-muted opacity-25">

<div class="page-content">
    <!-- ===== SECTION STATISTIK ===== -->
    <section class="row">
        <div class="col-6 col-lg-3 mb-4">
            <div class="card bg-primary text-white border-0 shadow-sm" style="border-radius: 10px;">
                <div class="card-body">
                    <h6 class="text-white opacity-75 mb-1"><i class="bi bi-box-arrow-in-right me-2"></i>Total Masuk</h6>
                    <h3 class="text-white mb-0 font-extrabold">{{ $totalMasuk ?? 0 }} <span class="fs-6 font-normal opacity-75">Unit</span></h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-4">
            <div class="card bg-success text-white border-0 shadow-sm" style="border-radius: 10px;">
                <div class="card-body">
                    <h6 class="text-white opacity-75 mb-1"><i class="bi bi-box-arrow-right me-2"></i>Total Keluar</h6>
                    <h3 class="text-white mb-0 font-extrabold">{{ $totalKeluar ?? 0 }} <span class="fs-6 font-normal opacity-75">Unit</span></h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-4">
            <div class="card bg-info text-white border-0 shadow-sm" style="border-radius: 10px;">
                <div class="card-body">
                    <h6 class="text-white opacity-75 mb-1"><i class="bi bi-stack me-2"></i>Stok Saat Ini</h6>
                    <h3 class="text-white mb-0 font-extrabold">{{ $totalStok ?? 0 }} <span class="fs-6 font-normal opacity-75">Unit</span></h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-4">
            <div class="card bg-danger text-white border-0 shadow-sm" style="border-radius: 10px;">
                <div class="card-body">
                    <h6 class="text-white opacity-75 mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Stok Menipis</h6>
                    <h3 class="text-white mb-0 font-extrabold">{{ $stokMenipis ?? 0 }} <span class="fs-6 font-normal opacity-75">Item</span></h3>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== LAPORAN BARANG MASUK ===== -->
    <section class="row mt-2" id="laporan-masuk">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 10px;">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center pt-4 px-4">
                    <div>
                        <h5 class="card-title text-dark font-bold mb-0"><i class="bi bi-arrow-down-left-square text-primary me-2"></i>Laporan Barang Masuk</h5>
                        <p class="text-muted small mb-0">Riwayat material yang diterima di gudang.</p>
                    </div>
                    <a href="{{ route('manager.cetak_pdf', ['tipe' => 'masuk']) }}" class="btn btn-sm btn-outline-primary rounded-pill font-semibold px-3"><i class="bi bi-printer-fill me-1"></i> Cetak</a>
                </div>
                <div class="card-body px-4 pb-4 pt-2">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>TANGGAL & WAKTU</th>
                                    <th>MATERIAL</th>
                                    <th>PART NO</th>
                                    <th>QTY MASUK</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
@forelse($laporanMasuk as $item)
<tr>
    <td>
        {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') : '-' }}
    </td>

    <td>{{ $item->nama_barang }}</td>

    <td>{{ $item->nomor_part }}</td>

    <td>{{ $item->qty }}</td>

    <td>
        <span class="badge bg-success">
            {{ ucfirst($item->status) }}
        </span>
    </td>
</tr>
@empty
<tr>
    <td colspan="5" class="text-center">
        Belum ada data barang masuk
    </td>
</tr>
@endforelse
</tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== LAPORAN BARANG KELUAR ===== -->
    <section class="row mt-4" id="laporan-keluar">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 10px;">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center pt-4 px-4">
                    <div>
                        <h5 class="card-title text-dark font-bold mb-0">
                            <i class="bi bi-arrow-up-right-square text-success me-2"></i>Laporan Barang Keluar
                        </h5>
                        <p class="text-muted small mb-0">Riwayat material yang telah didistribusikan.</p>
                    </div>
                    <a href="{{ route('manager.cetak_pdf', ['tipe' => 'keluar']) }}" 
                       class="btn btn-sm btn-outline-success rounded-pill font-semibold px-3">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Laporan
                    </a>
                </div>
                
                <div class="card-body px-4 pb-4 pt-2">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>TANGGAL & WAKTU</th>
                                    <th>MATERIAL</th>
                                    <th>PART NO</th>
                                    <th>PEMOHON / TUJUAN</th>
                                    <th>QTY KELUAR</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
@forelse($laporanKeluar as $item)
<tr>

    <td>
        <div class="font-bold text-dark">
            {{ $item->waktu_pengajuan ? \Carbon\Carbon::parse($item->waktu_pengajuan)->format('d M Y') : '-' }}
        </div>

        <div class="small text-muted">
            {{ $item->waktu_pengajuan ? \Carbon\Carbon::parse($item->waktu_pengajuan)->format('H:i:s') : '' }}
        </div>
    </td>

    <td class="font-bold text-success">
        {{ $item->nama_barang }}
    </td>

    <td>
        <span class="badge bg-light-secondary text-dark">
            {{ $item->nomor_part }}
        </span>
    </td>

    <td>
        {{ $item->pemohon ?? $item->tujuan ?? '-' }}
    </td>

    <td>
        <span class="font-bold text-danger">
            {{ $item->jumlah_keluar }}
        </span>
        {{ $item->satuan }}
    </td>

    <td>

        @if($item->status_proses == 'selesai')
            <span class="badge bg-success">
                Selesai
            </span>
        @else
            <span class="badge bg-warning text-dark">
                {{ ucfirst($item->status_proses) }}
            </span>
        @endif

    </td>

</tr>
@empty
<tr>
    <td colspan="6" class="text-center">
        Belum ada data barang keluar
    </td>
</tr>
@endforelse
</tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== LAPORAN STOK & PETA LOKASI ===== -->
    <section class="row mt-4" id="laporan-stok">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 10px;">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center pt-4 px-4">
                    <div>
                        <h5 class="card-title text-dark font-bold mb-0"><i class="bi bi-layers-fill text-info me-2"></i>Laporan Stok & Peta Lokasi</h5>
                        <p class="text-muted small mb-0">Inventaris barang dan lokasi penyimpanan.</p>
                    </div>
                    <a href="{{ route('manager.cetak_pdf', ['tipe' => 'stok']) }}" class="btn btn-sm btn-outline-info rounded-pill font-semibold px-3"><i class="bi bi-printer-fill me-1"></i> Cetak</a>
                </div>
                <div class="card-body px-4 pb-4 pt-2">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>MATERIAL</th>
<th>PART NO</th>
<th>STOK</th>
<th>ZONA RAK</th>
<th>KATEGORI</th>
<th>STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
@forelse($laporanStok as $item)

<tr>

    <td class="font-bold text-dark">
        {{ $item->nama_barang }}
    </td>

    <td>
        <span class="badge bg-light-secondary text-dark">
            {{ $item->nomor_part }}
        </span>
    </td>

    <td>
        <span class="font-bold text-info">
            {{ $item->qty }}
        </span>
        {{ $item->satuan }}
    </td>

    <td>
        {{ $item->zonasi_rak ?? '-' }}
    </td>

    <td>
        {{ $item->kategori ?? '-' }}
    </td>

    <td>

        @if($item->qty <= 10)
            <span class="badge bg-danger">
                Stok Menipis
            </span>

        @elseif($item->status == 'pending')

            <span class="badge bg-warning text-dark">
                Pending
            </span>

        @else

            <span class="badge bg-success">
                Tersedia
            </span>

        @endif

    </td>

</tr>

@empty

<tr>
    <td colspan="6" class="text-center">
        Data stok kosong
    </td>
</tr>

@endforelse
</tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection