@extends('layouts.app')

@section('content')
<div class="page-heading d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="font-bold text-dark mb-1">Dashboard Supervisor Gudang</h3>
        <p class="text-subtitle text-muted mb-0">
            Monitoring aktivitas gudang, tata letak lokasi penyimpanan, dan persetujuan barang.
        </p>
    </div>
</div>

<div class="page-content spv-dashboard">

    @if(session('success'))
    <div class="alert alert-light-success border-0 shadow-sm d-flex align-items-center p-3 mb-4" style="border-radius: 8px;">
        <i class="bi bi-check-circle-fill me-3 fs-5 text-success"></i>
        <div class="small text-dark font-semibold">{{ session('success') }}</div>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-light-danger border-0 shadow-sm d-flex align-items-center p-3 mb-4" style="border-radius: 8px;">
        <i class="bi bi-x-circle-fill me-3 fs-5 text-danger"></i>
        <div class="small text-dark font-semibold">{{ session('error') }}</div>
    </div>
    @endif

    <section class="row">
        <div class="col-12">

            <!-- Statistik Card -->
            <div class="row">
                <div class="col-6 col-lg-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon bg-primary mb-2 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-box-arrow-in-right text-white"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Pending Masuk</h6>
                                    <h6 class="font-extrabold mb-0">{{ $barangPending ?? 0 }}</h6>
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
                                    <div class="stats-icon bg-info mb-2 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-truck text-white"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Proses Plotting</h6>
                                    <h6 class="font-extrabold mb-0">{{ $barangApproved ?? 0 }}</h6>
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
                                    <div class="stats-icon bg-success mb-2 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-check-circle text-white"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Selesai di Rak</h6>
                                    <h6 class="font-extrabold mb-0">{{ $barangSelesai ?? 0 }}</h6>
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
                                    <div class="stats-icon bg-danger mb-2 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-box-arrow-up text-white"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Pending Keluar</h6>
                                    <h6 class="font-extrabold mb-0">{{ $barangKeluarPending ?? 0 }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ANTREAN MASUK -->
            <div id="barang-masuk" class="card border-0 shadow-sm mb-4" style="border-radius: 10px; border-left: 4px solid #435ebe !important;">
                <div class="card-header bg-transparent pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="font-bold text-primary mb-0"><i class="bi bi-box-arrow-in-down me-2"></i>Antrean Persetujuan Barang Masuk</h5>
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalRiwayatAccMasuk">
                        <i class="bi bi-check-circle-fill me-1"></i> Riwayat ACC Anda (Masuk)
                    </button>
                </div>
                <div class="card-body px-4 pb-4 mt-3">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <colgroup>
                                <col style="width:5%">
                                <col style="width:25%">
                                <col style="width:15%">
                                <col style="width:15%">
                                <col style="width:15%">
                                <col style="width:25%">
                            </colgroup>
                            <thead class="table-light">
                                <tr>
                                    <th>NO</th>
                                    <th>NAMA BARANG</th>
                                    <th class="col-hide-sm">PART NO</th>
                                    <th class="col-hide-sm">KATEGORI</th>
                                    <th>QTY</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dataPending as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="font-bold text-dark">
                                        {{ $item->nama_barang }}
                                        @if(!empty($item->batch_no) && $item->batch_no != '-')
                                            <br><span class="badge bg-light-secondary text-secondary border mt-1 fw-normal" style="font-size: 11px;"><i class="bi bi-upc-scan"></i> Batch: {{ $item->batch_no }}</span>
                                        @endif
                                    </td>
                                    <td class="col-hide-sm"><span class="badge bg-light-secondary text-dark">{{ $item->nomor_part }}</span></td>
                                    <td class="col-hide-sm"><span class="badge bg-light-info text-info">{{ strtoupper($item->kategori) }}</span></td>
                                    <td><h6 class="mb-0 text-primary">{{ $item->qty }} <span class="small font-normal text-muted">{{ strtoupper($item->satuan) }}</span></h6></td>
                                    <td class="text-center">
                                        <form action="{{ route('supervisor.approve_masuk', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success px-2 me-1"><i class="bi bi-check-lg"></i></button>
                                        </form>
                                        <form action="{{ route('supervisor.reject_masuk', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger px-2"><i class="bi bi-x-lg"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-3 text-muted">Tidak ada permohonan barang masuk saat ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ANTREAN KELUAR -->
            <div id="barang-keluar" class="card border-0 shadow-sm mb-4" style="border-radius: 10px; border-left: 4px solid #dc3545 !important;">
                <div class="card-header bg-transparent pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="font-bold text-danger mb-0"><i class="bi bi-box-arrow-up me-2"></i>Antrean Persetujuan Barang Keluar</h5>
                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalRiwayatAccKeluar">
                        <i class="bi bi-check-circle-fill me-1"></i> Riwayat ACC Anda (Keluar)
                    </button>
                </div>
                <div class="card-body px-4 pb-4 mt-3">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <colgroup>
                                <col style="width:5%">
                                <col style="width:22%">
                                <col style="width:18%">
                                <col style="width:15%">
                                <col style="width:15%">
                                <col style="width:25%">
                            </colgroup>
                            <thead class="table-light">
                                <tr>
                                    <th>NO</th>
                                    <th>NAMA BARANG</th>
                                    <th class="col-hide-sm">DIVISI PEMOHON</th>
                                    <th>JUMLAH</th>
                                    <th class="col-hide-sm">TANGGAL</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dataKeluarPending as $index => $keluar)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="font-bold text-dark">{{ $keluar->nama_barang }}</td>
                                    <td class="col-hide-sm">{{ $keluar->pemohon }}</td>
                                    <td><h6 class="mb-0 text-danger">{{ $keluar->jumlah_keluar }}</h6></td>
                                    <td class="col-hide-sm">{{ $keluar->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('supervisor.approve_keluar', $keluar->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success px-2 me-1"><i class="bi bi-check-lg"></i></button>
                                        </form>
                                        <form action="{{ route('supervisor.reject_keluar', $keluar->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger px-2"><i class="bi bi-x-lg"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-3 text-muted">Tidak ada permohonan barang keluar saat ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- MASTER DATA RAK & LOKASI -->
            <div id="master-rak" class="card border-0 shadow-sm mb-4" style="border-radius: 10px; border-left: 4px solid #198754 !important;">
                <div class="card-header bg-transparent pt-4 px-4 pb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="font-bold text-success mb-0"><i class="bi bi-grid-1x2-fill me-2"></i>Manajemen Kapasitas & Lokasi Rak</h5>
                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahRak">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Lokasi
                    </button>
                </div>
                <div class="card-body px-4 pb-4 mt-3">
                    <div class="table-responsive mb-2">
                        <table class="table table-hover align-middle mb-0" id="tabelRak">
                            <colgroup>
                                <col style="width:5%">
                                <col style="width:18%">
                                <col style="width:15%">
                                <col style="width:10%">
                                <col style="width:37%">
                                <col style="width:15%">
                            </colgroup>
                            <thead class="table-light">
                                <tr>
                                    <th>NO</th>
                                    <th>KODE/ZONA</th>
                                    <th class="col-hide-sm">KATEGORI</th>
                                    <th class="col-hide-sm">LEVEL</th>
                                    <th>KAPASITAS TERPAKAI</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($masterRak as $index => $rak)
                                <tr class="paginated-row-rak">
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="font-bold text-dark">{{ $rak->kode_lokasi }}</span><br>
                                        <span class="badge {{ $rak->tipe_lokasi == 'Indoor' ? 'bg-light-primary text-primary' : 'bg-light-warning text-warning' }} mt-1">
                                            {{ $rak->tipe_lokasi }}
                                        </span>
                                    </td>
                                    <td class="col-hide-sm"><span class="badge bg-light-secondary text-dark">{{ str_replace('_', ' ', $rak->kategori_peruntukan) }}</span></td>
                                    <td class="col-hide-sm">
                                        @if($rak->level_rak == '0' || strtolower($rak->level_rak) == 'ground') Ground
                                        @else Lvl {{ $rak->level_rak }}
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-between mb-1 small font-semibold">
                                            <span><i class="bi bi-weight"></i> {{ $rak->berat_terpakai ?? 0 }} / {{ $rak->maks_berat ?? 0 }} Kg</span>
                                            <span>{{ $rak->persentase ?? 0 }}%</span>
                                        </div>
                                        <div class="progress progress-sm mb-2" style="height: 6px;">
                                            @php $barColor = 'bg-success'; if(($rak->persentase ?? 0) >= 50 && ($rak->persentase ?? 0) < 80) $barColor = 'bg-warning'; if(($rak->persentase ?? 0) >= 80) $barColor = 'bg-danger'; @endphp
                                            <div class="progress-bar {{ $barColor }}" role="progressbar" style="width: {{ $rak->persentase ?? 0 }}%"></div>
                                        </div>

                                        <div class="d-flex justify-content-between mb-1 small font-semibold mt-2">
                                            <span><i class="bi bi-box"></i> {{ rtrim(rtrim(number_format($rak->volume_terpakai ?? 0, 2), '0'), '.') }} / {{ rtrim(rtrim(number_format($rak->volume_maksimal ?? 0, 2), '0'), '.') }} cm³</span>
                                            <span>{{ $rak->persentase_volume ?? 0 }}%</span>
                                        </div>
                                        <div class="progress progress-sm" style="height: 6px;">
                                            @php $volColor = 'bg-info'; if(($rak->persentase_volume ?? 0) >= 50 && ($rak->persentase_volume ?? 0) < 80) $volColor = 'bg-warning'; if(($rak->persentase_volume ?? 0) >= 80) $volColor = 'bg-danger'; @endphp
                                            <div class="progress-bar {{ $volColor }}" role="progressbar" style="width: {{ $rak->persentase_volume ?? 0 }}%"></div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#modalEditRak_{{ $rak->id }}"><i class="bi bi-pencil-square"></i></button>
                                        <form action="{{ route('supervisor.rak.delete', $rak->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus lokasi rak ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="text-center py-4 text-muted">Data lokasi rak belum ditambahkan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginasi -->
                    <div id="pg-tabelRak" class="d-flex justify-content-end mt-2"></div>
                </div>
            </div>

            <!-- MONITORING STOK -->
            <div id="stok-lokasi" class="card border-0 shadow-sm mb-4" style="border-radius: 10px; border-left: 4px solid #435ebe !important;">
                <div class="card-header bg-transparent pt-4 px-4 pb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="font-bold text-dark mb-0"><i class="bi bi-box-seam-fill me-2"></i>Monitoring Stok Aktual</h5>
                    <a href="{{ route('supervisor.cetak_pdf') }}" target="_blank" class="btn btn-sm btn-secondary"><i class="bi bi-printer-fill me-1"></i> Cetak PDF</a>
                </div>
                <div class="card-body px-4 pb-4 mt-3">

                    <!-- Search + Tombol Filter -->
                    <div class="row g-2 align-items-center mb-2 toolbar-search">
                        <div class="col-9 col-md-10">
                            <div class="position-relative">
                                <input type="text" id="searchStok" class="form-control form-control-sm ps-4" placeholder="Cari Nama Barang, No Part, atau Rak..." onkeyup="filterStok()">
                                <i class="bi bi-search position-absolute" style="left:10px; top:50%; transform:translateY(-50%); opacity:0.6; font-size:0.8rem;"></i>
                            </div>
                        </div>
                        <div class="col-3 col-md-2">
                            <button type="button" class="btn btn-outline-primary btn-sm btn-filter w-100 d-flex align-items-center justify-content-center gap-1" data-bs-toggle="collapse" data-bs-target="#filterPanelStok">
                                <i class="bi bi-funnel-fill"></i> <span class="d-none d-sm-inline">Filter</span>
                                <span id="filterActiveBadge" class="badge bg-primary rounded-pill" style="display:none; font-size:0.55rem; padding:3px 5px;">●</span>
                            </button>
                        </div>
                    </div>

                    <!-- Panel Filter -->
                    <div class="collapse mb-3" id="filterPanelStok">
                        <div class="filter-box shadow-sm">
                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-4">
                                    <label class="form-label font-semibold text-muted">Kategori Material</label>
                                    <select id="filterKategoriStok" class="form-select form-select-sm" onchange="filterStok()">
                                        <option value="">Semua Kategori</option>
                                        <option value="bahan_baku">Bahan Baku</option>
                                        <option value="barang_jadi">Barang Jadi</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label font-semibold text-muted">Status Lokasi</label>
                                    <select id="filterStatusStok" class="form-select form-select-sm" onchange="filterStok()">
                                        <option value="">Semua Status</option>
                                        <option value="proses">Proses Pemindahan</option>
                                        <option value="siap">Stok Siap</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label font-semibold text-muted">Lokasi Rak</label>
                                    <select id="filterRakStok" class="form-select form-select-sm" onchange="filterStok()">
                                        <option value="">Semua Rak</option>
                                        @foreach($masterRak as $rak)
                                        <option value="{{ $rak->kode_lokasi }}">{{ $rak->kode_lokasi }}</option>
                                        @endforeach
                                        <option value="diluar_gudang">Di Luar Gudang</option>
                                    </select>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="resetFilterStok()">Reset</button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive mb-2">
                        <table class="table table-striped align-middle mb-0" id="tabelMonitoringStok">
                            <colgroup>
                                <col style="width:5%">
                                <col style="width:22%">
                                <col style="width:15%">
                                <col style="width:18%">
                                <col style="width:15%">
                                <col style="width:25%">
                            </colgroup>
                            <thead class="table-dark">
                                <tr>
                                    <th>NO</th>
                                    <th>NAMA BARANG</th>
                                    <th class="col-hide-sm">PART NO</th>
                                    <th>LOKASI RAK</th>
                                    <th>STOK</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($masterStok as $index => $stok)
                                @php
                                    $statusKey = in_array($stok->status, ['terkonfirmasi', 'selesai']) ? 'siap' : 'proses';
                                    $rakKey = $stok->zonasi_rak == 'diluar_gudang' ? 'diluar_gudang' : strtolower($stok->zonasi_rak);
                                @endphp
                                <tr class="paginated-row-stok" data-status="{{ $statusKey }}" data-rak="{{ $rakKey }}" data-kategori="{{ $stok->kategori }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td class="font-bold text-dark filter-name">{{ $stok->nama_barang }}</td>
                                    <td class="col-hide-sm filter-part"><span class="badge bg-light-secondary text-dark">{{ $stok->nomor_part }}</span></td>
                                    <td>
                                        @if($stok->zonasi_rak == 'diluar_gudang') Di Luar Gudang
                                        @else Rak {{ $stok->zonasi_rak }} - Lvl {{ $stok->level_rak }}
                                        @endif
                                    </td>
                                    <td><span class="text-primary font-bold">{{ $stok->qty }}</span> {{ strtoupper($stok->satuan) }}</td>
                                    <td>
                                        @if($stok->status == 'diproses_operator') <span class="badge bg-info text-dark">Proses Pemindahan</span>
                                        @elseif($stok->status == 'terkonfirmasi' || $stok->status == 'selesai') <span class="badge bg-success">Stok Siap</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="text-center py-3 text-muted empty-row">Belum ada stok barang.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                        <p id="noResultStok" class="text-center text-muted py-3 mb-0" style="display:none;">Data tidak ditemukan.</p>
                    </div>
                    <!-- Paginasi -->
                    <div id="pg-tabelMonitoringStok" class="d-flex justify-content-end mt-2"></div>
                </div>
            </div>

            <!-- LOG AKTIVITAS (MULTI-ROW REAL TIME TRACKING) -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;" id="log-aktivitas">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h5 class="card-title text-dark font-bold mb-0"><i class="bi bi-activity text-secondary me-2"></i>Log Aktivitas & Real-Time Tracking</h5>
                    <p class="text-muted small mb-0 mt-1">Pantau seluruh detail aktivitas yang berjalan. Sistem kini mencatat setiap aksi pada baris yang berbeda.</p>
                </div>
                <div class="card-body px-4 pb-4 pt-3">

                    <!-- Filter Log Aktivitas -->
                    <div class="row mb-3 g-2 align-items-center">
                        <div class="col-md-4">
                            <input type="text" id="searchRiwayat" class="form-control bg-light" placeholder="🔍 Cari Nama/Part..." onkeyup="filterTabelTracking()">
                        </div>
                        <div class="col-md-3">
                            <select id="filterJenisRiwayat" class="form-select bg-light" onchange="filterTabelTracking()">
                                <option value="">Semua Transaksi</option>
                                <option value="masuk">Masuk</option>
                                <option value="keluar">Keluar</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select id="filterAktorRiwayat" class="form-select bg-light" onchange="filterTabelTracking()">
                                <option value="">Semua Aktor (SPV, Foreman, Operator)</option>
                                <option value="supervisor">Supervisor</option>
                                <option value="foreman">Foreman</option>
                                <option value="operator">Operator</option>
                            </select>
                        </div>
                        <div class="col-md-1 text-end">
                            <button class="btn btn-primary w-100" onclick="resetFilterTracking()"><i class="bi bi-arrow-clockwise"></i></button>
                        </div>
                    </div>

                    <div class="table-responsive mb-2">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;" id="tabelRiwayat">
                            <colgroup>
                                <col style="width:18%">
                                <col style="width:15%">
                                <col style="width:27%">
                                <col style="width:15%">
                                <col style="width:25%">
                            </colgroup>
                            <thead class="table-light">
                                <tr>
                                    <th>WAKTU AKTIVITAS</th>
                                    <th class="col-hide-sm">TRANSAKSI</th>
                                    <th>MATERIAL & PART</th>
                                    <th>VOLUME</th>
                                    <th>STATUS (AKTOR)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayatGabungan as $log)
                                <tr class="paginated-row-log tracking-row" data-jenis="{{ strtolower($log->jenis) }}" data-aktor="{{ strtolower($log->aktor) }}">
                                    <td><span class="text-dark font-semibold">{{ $log->waktu->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}</span> WIB</td>
                                    
                                    <td class="col-hide-sm">
                                        @if($log->jenis == 'MASUK') <span class="badge bg-light-success text-success"><i class="bi bi-box-arrow-in-down"></i> MASUK</span>
                                        @else <span class="badge bg-light-danger text-danger"><i class="bi bi-box-arrow-up"></i> KELUAR</span>
                                        @endif
                                    </td>

                                    <td class="font-bold text-dark tracking-name">
                                        {{ $log->item->nama_barang }} <br>
                                        <span class="text-muted small fw-normal">Part: {{ $log->item->nomor_part ?? '-' }}</span>
                                    </td>

                                    <td>
                                        @if($log->jenis == 'MASUK')
                                            <span class="font-bold text-primary">{{ $log->item->qty }}</span> {{ strtoupper($log->item->satuan) }}
                                        @else
                                            <span class="font-bold text-danger">{{ $log->item->jumlah_keluar }}</span> {{ strtoupper($log->item->satuan ?? 'PCS') }}
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge {{ $log->badge }}">{{ $log->status }}</span>
                                        <br><span class="text-muted small">Oleh: <b>{{ $log->aktor }}</b></span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <p id="noResultLog" class="text-center text-muted py-3 mb-0" style="display:none;">Data tidak ditemukan.</p>
                    </div>
                    <!-- Paginasi -->
                    <div id="pg-tabelRiwayat" class="d-flex justify-content-end mt-2"></div>
                </div>
            </div>

        </div>
    </section>

    <footer class="text-center mt-5 pb-4 text-muted small">
        <p class="mb-1 font-semibold">Sistem Penataan Lokasi Penyimpanan Gudang (PPC)</p>
        <p class="mb-0">&copy; {{ date('Y') }} - Zainal Arivin (NIM: 2023240012)</p>
    </footer>

</div>

<!-- ==============================================
     MODAL EDIT & TAMBAH RAK (Disembunyikan kodenya agar ringkas, aslinya Anda pakai yg sudah ada sebelumnya)
     ============================================== -->
<div class="modal fade text-left" id="modalTambahRak" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header bg-light">
                <h5 class="modal-title font-bold text-success">Tambah Master Lokasi Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('supervisor.rak.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-3"><label class="font-semibold text-muted mb-1">Kode Zona/Lokasi</label><input type="text" name="kode_lokasi" class="form-control" required></div>
                    <div class="form-group mb-3"><label class="font-semibold text-muted mb-1">Tipe Lokasi</label><select name="tipe_lokasi" class="form-select" required><option value="Indoor">Indoor</option><option value="Outdoor">Outdoor</option></select></div>
                    <div class="form-group mb-3"><label class="font-semibold text-muted mb-1">Kategori Peruntukan</label><select name="kategori_peruntukan" class="form-select" required><option value="BAHAN_BAKU">Bahan Baku</option><option value="BARANG_JADI">Barang Jadi</option></select></div>
                    <div class="form-group mb-3"><label class="font-semibold text-muted mb-1">Level Rak</label><input type="text" name="level_rak" class="form-control" required></div>
                    <div class="form-group mb-3"><label class="font-semibold text-muted mb-1">Kapasitas Maksimal</label><input type="number" name="kapasitas_maksimal" class="form-control" required></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-success">Simpan Data</button></div>
            </form>
        </div>
    </div>
</div>

@foreach($masterRak as $rak)
<div class="modal fade text-left" id="modalEditRak_{{ $rak->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header bg-light"><h5 class="modal-title font-bold">Edit Master Lokasi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form action="{{ route('supervisor.rak.update', $rak->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="form-group mb-3"><label class="font-semibold text-muted mb-1">Kode Zona/Lokasi</label><input type="text" name="kode_lokasi" class="form-control" value="{{ $rak->kode_lokasi }}" required></div>
                    <div class="form-group mb-3"><label class="font-semibold text-muted mb-1">Tipe Lokasi</label><select name="tipe_lokasi" class="form-select" required><option value="Indoor" {{ $rak->tipe_lokasi == 'Indoor' ? 'selected' : '' }}>Indoor</option><option value="Outdoor" {{ $rak->tipe_lokasi == 'Outdoor' ? 'selected' : '' }}>Outdoor</option></select></div>
                    <div class="form-group mb-3"><label class="font-semibold text-muted mb-1">Kategori Peruntukan</label><select name="kategori_peruntukan" class="form-select" required><option value="BAHAN_BAKU" {{ $rak->kategori_peruntukan == 'BAHAN_BAKU' ? 'selected' : '' }}>Bahan Baku</option><option value="BARANG_JADI" {{ $rak->kategori_peruntukan == 'BARANG_JADI' ? 'selected' : '' }}>Barang Jadi</option></select></div>
                    <div class="form-group mb-3"><label class="font-semibold text-muted mb-1">Level Rak</label><input type="text" name="level_rak" class="form-control" value="{{ $rak->level_rak }}" required></div>
                    <div class="form-group mb-3"><label class="font-semibold text-muted mb-1">Kapasitas Maksimal</label><input type="number" name="kapasitas_maksimal" class="form-control" value="{{ $rak->kapasitas_maksimal }}" required></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- ==============================================
     MODAL RIWAYAT ACC SPV (HANYA AKTIVITAS ANDA)
     ============================================== -->
<div class="modal fade" id="modalRiwayatAccMasuk" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h6 class="modal-title font-bold text-dark"><i class="bi bi-box-arrow-in-down text-primary me-2"></i>Histori Persetujuan (Barang Masuk) Anda</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0" style="font-size: 0.85rem;">
                        <thead class="table-dark">
                            <tr><th>WAKTU ACC ANDA</th><th>MATERIAL (PART)</th><th>QTY</th><th>KEPUTUSAN</th></tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatAccMasuk as $riw)
                            <tr>
                                <td class="font-bold text-dark">{{ $riw->waktu->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
                                <td>{{ $riw->item->nama_barang }} <span class="text-muted small">({{ $riw->item->nomor_part }})</span></td>
                                <td class="text-primary font-bold">{{ $riw->item->qty }} {{ strtoupper($riw->item->satuan) }}</td>
                                <td><span class="badge {{ $riw->badge }}"><i class="bi bi-check-circle"></i> {{ $riw->status }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada data barang masuk yang Anda ACC.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalRiwayatAccKeluar" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h6 class="modal-title font-bold text-dark"><i class="bi bi-box-arrow-up text-danger me-2"></i>Histori Persetujuan (Barang Keluar) Anda</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0" style="font-size: 0.85rem;">
                        <thead class="table-dark">
                            <tr><th>WAKTU ACC ANDA</th><th>DIVISI PEMOHON</th><th>MATERIAL DIAMBIL</th><th>KEPUTUSAN</th></tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatAccKeluar as $riw)
                            <tr>
                                <td class="font-bold text-dark">{{ $riw->waktu->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
                                <td>{{ $riw->item->pemohon }}</td>
                                <td>{{ $riw->item->nama_barang }} <span class="text-danger font-bold">(Qty: {{ $riw->item->jumlah_keluar }})</span></td>
                                <td><span class="badge {{ $riw->badge }}"><i class="bi bi-check-circle"></i> {{ $riw->status }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada data barang keluar yang Anda ACC.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==============================================
     CSS GLOBAL & JAVASCRIPT
     ============================================== -->
<style>
    .spv-dashboard .table-responsive { overflow-x: auto !important; width: 100%; }
    .spv-dashboard table th, .spv-dashboard table td { vertical-align: middle; word-break: break-word; white-space: normal; }
    
    :root {
        --wms-dark-surface: #1e2338; --wms-dark-surface-2: #262c46;
        --wms-dark-border: #323a58; --wms-dark-text: #e8eaf3;
        --wms-dark-text-muted: #a3a9c2; --wms-dark-input-bg: #1b2035;
    }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .page-content { color: var(--wms-dark-text); }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .text-dark,
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) h3.font-extrabold,
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) h4.font-bold,
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) h5,
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) h6 { color: var(--wms-dark-text) !important; }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .text-muted,
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .text-subtitle { color: var(--wms-dark-text-muted) !important; }
    
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .card,
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .modal-content { background-color: var(--wms-dark-surface); border-color: var(--wms-dark-border); color: var(--wms-dark-text); }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .bg-light,
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .modal-header { background-color: var(--wms-dark-surface-2) !important; color: var(--wms-dark-text) !important; border-color: var(--wms-dark-border) !important; }
    
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .form-control,
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .form-select { background-color: var(--wms-dark-input-bg); border-color: var(--wms-dark-border); color: var(--wms-dark-text); }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .form-control::placeholder { color: var(--wms-dark-text-muted); }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .form-control:focus,
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .form-select:focus { background-color: var(--wms-dark-input-bg); color: var(--wms-dark-text); border-color: #6c8cff; box-shadow: 0 0 0 0.2rem rgba(108, 140, 255, 0.25); }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) select.form-select option { background-color: var(--wms-dark-input-bg); color: var(--wms-dark-text); }

    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .table { color: var(--wms-dark-text); --bs-table-bg: transparent; }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .table-striped > tbody > tr:nth-of-type(odd) > * { background-color: rgba(255, 255, 255, 0.03); color: var(--wms-dark-text); }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .table-hover > tbody > tr:hover > * { background-color: rgba(255, 255, 255, 0.06); color: var(--wms-dark-text); }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .table-light,
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .table-light th { background-color: var(--wms-dark-surface-2) !important; color: var(--wms-dark-text) !important; border-color: var(--wms-dark-border) !important; }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .table-dark { background-color: #10131f; color: #f0f1f7; }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .table > :not(caption) > * > * { border-color: var(--wms-dark-border); }
    
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .alert-light-success, :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .bg-light-success { background-color: rgba(25, 135, 84, 0.18) !important; color: #6ee7b7 !important; }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .alert-light-danger, :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .bg-light-danger { background-color: rgba(220, 53, 69, 0.18) !important; color: #ff9eb0 !important; }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .alert-light-warning, :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .bg-light-warning { background-color: rgba(255, 193, 7, 0.18) !important; color: #ffd873 !important; }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .bg-light-info { background-color: rgba(13, 202, 240, 0.18) !important; color: #7fe3f7 !important; }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .bg-light-primary { background-color: rgba(13, 110, 253, 0.20) !important; color: #8fb4ff !important; }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .bg-light-secondary { background-color: rgba(173, 181, 189, 0.18) !important; color: #cdd3dd !important; }

    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .badge.text-dark, :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .badge.text-secondary { color: var(--wms-dark-text) !important; }
    .badge-progress { background-color: #7c3aed; color: #ffffff !important; }
    .filter-box { border-radius: 8px; padding: 1rem; }
    .filtered-out { display: none !important; }
    @media (max-width: 767.98px) { .col-hide-sm { display: none !important; } }
</style>

<script>
    // ==========================================
    // SISTEM PAGINASI UNIVERSAL (VANILLA JS)
    // ==========================================
    function initPagination(tableId, rowClass, paginationId, rowsPerPage = 10) {
        let currentPage = 1;

        window['renderPage_' + tableId] = function(page) {
            currentPage = page;
            // Ambil semua baris yang TIDAK disembunyikan oleh filter
            let rows = Array.from(document.querySelectorAll(`#${tableId} tbody tr.${rowClass}`)).filter(r => !r.classList.contains('filtered-out'));
            
            let totalPages = Math.ceil(rows.length / rowsPerPage) || 1;
            if(currentPage > totalPages) currentPage = totalPages;
            
            let start = (currentPage - 1) * rowsPerPage;
            let end = start + rowsPerPage;
            
            // Tampilkan/sembunyikan berdasarkan halaman
            Array.from(document.querySelectorAll(`#${tableId} tbody tr.${rowClass}`)).forEach(r => r.style.display = 'none');
            rows.forEach((r, idx) => {
                if(idx >= start && idx < end) r.style.display = '';
            });
            
            // Render Tombol Pagination
            let html = '';
            if (totalPages > 1) {
                html += `<button class="btn btn-sm btn-outline-primary me-1" onclick="renderPage_${tableId}(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}>&laquo; Prev</button>`;
                for(let i = 1; i <= totalPages; i++) {
                    html += `<button class="btn btn-sm ${i === currentPage ? 'btn-primary' : 'btn-outline-primary'} me-1" onclick="renderPage_${tableId}(${i})">${i}</button>`;
                }
                html += `<button class="btn btn-sm btn-outline-primary" onclick="renderPage_${tableId}(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}>Next &raquo;</button>`;
            }
            document.getElementById(paginationId).innerHTML = html;
        }
        window['renderPage_' + tableId](1); // Initial load
    }

    // Initialize all tables on load
    document.addEventListener("DOMContentLoaded", function() {
        initPagination('tabelRak', 'paginated-row-rak', 'pg-tabelRak');
        initPagination('tabelMonitoringStok', 'paginated-row-stok', 'pg-tabelMonitoringStok');
        initPagination('tabelRiwayat', 'paginated-row-log', 'pg-tabelRiwayat');
    });

    // ==========================================
    // SCRIPT FILTER STOK (TERINTEGRASI PAGINATION)
    // ==========================================
    function filterStok() {
        const search = document.getElementById("searchStok").value.toLowerCase();
        const kFilter = document.getElementById("filterKategoriStok").value;
        const sFilter = document.getElementById("filterStatusStok").value;
        const rFilter = document.getElementById("filterRakStok").value.toLowerCase();
        
        let rows = document.querySelectorAll("#tabelMonitoringStok tbody tr.paginated-row-stok");
        let visibleCount = 0;

        rows.forEach(row => {
            let rowS = row.getAttribute("data-status");
            let rowR = row.getAttribute("data-rak");
            let rowK = row.getAttribute("data-kategori");
            
            let matchText = (row.querySelector('.filter-name').innerText.toLowerCase().includes(search) || row.querySelector('.filter-part').innerText.toLowerCase().includes(search));
            let match = matchText && (kFilter==="" || rowK===kFilter) && (sFilter==="" || rowS===sFilter) && (rFilter==="" || rowR===rFilter);
            
            if (match) { row.classList.remove('filtered-out'); visibleCount++; } 
            else { row.classList.add('filtered-out'); row.style.display = 'none'; }
        });

        document.getElementById("noResultStok").style.display = visibleCount === 0 ? "" : "none";
        document.getElementById("filterActiveBadge").style.display = (sFilter !== "" || rFilter !== "" || kFilter !== "") ? "inline-block" : "none";
        
        // Panggil ulang pagination setelah data terfilter
        window['renderPage_tabelMonitoringStok'](1);
    }

    function resetFilterStok() {
        document.getElementById("searchStok").value = "";
        document.getElementById("filterKategoriStok").value = "";
        document.getElementById("filterStatusStok").value = "";
        document.getElementById("filterRakStok").value = "";
        filterStok();
    }

    // ==========================================
    // SCRIPT FILTER TRACKING (TERINTEGRASI PAGINATION)
    // ==========================================
    function filterTabelTracking() {
        let search = document.getElementById("searchRiwayat").value.toLowerCase();
        let fJenis = document.getElementById("filterJenisRiwayat").value.toLowerCase();
        let fAktor = document.getElementById("filterAktorRiwayat").value.toLowerCase();
        
        let rows = document.querySelectorAll("#tabelRiwayat tbody tr.paginated-row-log");
        let visibleCount = 0;

        rows.forEach(row => {
            let name = row.querySelector('.tracking-name').innerText.toLowerCase();
            let rowJenis = row.getAttribute("data-jenis");
            let rowAktor = row.getAttribute("data-aktor");

            let match = (search === "" || name.includes(search)) && (fJenis === "" || rowJenis === fJenis) && (fAktor === "" || rowAktor === fAktor);

            if (match) { row.classList.remove('filtered-out'); visibleCount++; } 
            else { row.classList.add('filtered-out'); row.style.display = 'none'; }
        });

        document.getElementById("noResultLog").style.display = visibleCount === 0 ? "" : "none";
        
        // Panggil ulang pagination setelah data terfilter
        window['renderPage_tabelRiwayat'](1);
    }

    function resetFilterTracking() {
        document.getElementById("searchRiwayat").value = "";
        document.getElementById("filterJenisRiwayat").value = "";
        document.getElementById("filterAktorRiwayat").value = "";
        filterTabelTracking();
    }
</script>
@endsection