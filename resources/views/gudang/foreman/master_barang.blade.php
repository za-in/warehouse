@extends('layouts.app')

@section('content')
<style>
    .custom-pagination { display: flex; justify-content: center; align-items: center; gap: 6px; flex-wrap: wrap; }
    .custom-pagination button { background: #fff; border: 1px solid #dee2e6; color: #435ebe; padding: 6px 14px; border-radius: 5px; font-weight: 600; transition: 0.2s all; font-size: 0.85rem; }
    .custom-pagination button:hover:not(:disabled) { background: #e9ecef; }
    .custom-pagination button.active { background: #435ebe; color: #fff; border-color: #435ebe; }
    .custom-pagination button:disabled { background: #f8f9fa; color: #adb5bd; border-color: #dee2e6; cursor: not-allowed; opacity: 0.7; }
    tr[data-filtered-out="true"], tr.d-none-paginate { display: none !important; }
    
    :root { --wms-dark-surface: #1e2338; --wms-dark-border: #323a58; --wms-dark-text: #e8eaf3; --wms-dark-input-bg: #1b2035; --wms-dark-surface-2: #262c46;}
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .card, :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .bg-light { background-color: var(--wms-dark-surface) !important; border-color: var(--wms-dark-border) !important; }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .table { color: var(--wms-dark-text); --bs-table-bg: transparent; }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .custom-pagination button { background: var(--wms-dark-input-bg); border-color: var(--wms-dark-border); color: var(--wms-dark-text); }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .custom-pagination button:hover:not(:disabled) { background: var(--wms-dark-surface-2); }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .custom-pagination button.active { background: #435ebe; color: #fff; border-color: #435ebe; }
    :is([data-bs-theme="dark"], .dark-theme, .dark-mode, html.dark) .custom-pagination button:disabled { background: var(--wms-dark-surface); color: var(--wms-dark-text-muted); opacity: 0.5; border-color: var(--wms-dark-border); }

    /* Kustomisasi Tampilan Tab */
    .nav-tabs .nav-link { font-weight: 600; color: #6c757d; border: none; border-bottom: 3px solid transparent; margin-bottom: -1px; padding: 10px 20px; transition: 0.3s; }
    .nav-tabs .nav-link:hover { color: #435ebe; border-color: transparent; }
    .nav-tabs .nav-link.active { color: #435ebe; background: transparent; border-color: transparent; border-bottom: 3px solid #435ebe; }
</style>

<div class="page-heading mb-4">
    <h3 class="font-bold text-body mb-1">Data Master Barang</h3>
</div>

<div class="page-content">
    @if(session('success'))
    <div class="alert alert-light-success border-0 shadow-sm p-3 mb-4"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;" id="master_barang">
        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
            <h5 class="card-title text-body font-bold mb-1"><i class="bi bi-box-seam-fill text-secondary me-2"></i>Data Spesifikasi Material Aktual</h5>
            <p class="text-muted small mb-0">Total inventaris komponen fisik aktif di dalam wilayah gudang.</p>
        </div>

        <div class="card-body px-4 pb-4 pt-2">
            <!-- AREA PENCARIAN & TOMBOL FILTER -->
            <div class="row align-items-center mb-3">
                <div class="col-12 col-md-6 mb-2 mb-md-0">
                    <div class="input-group shadow-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="filterSearch" class="form-control border-start-0 ps-0" placeholder="Cari Nama Material / Part No..." onkeyup="applyFilters()">
                    </div>
                </div>
                <div class="col-12 col-md-6 text-md-end">
                    <button class="btn btn-outline-secondary font-semibold shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFilter">
                        <i class="bi bi-funnel-fill me-1"></i> Tampilkan Filter Data
                    </button>
                </div>
            </div>

            <!-- AREA KUALIFIKASI FILTER -->
            <div class="collapse mb-4" id="collapseFilter">
                <div class="bg-light p-3 rounded shadow-sm border">
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-md-6">
                            <label class="small font-bold text-muted mb-1"><i class="bi bi-hourglass-split me-1"></i> Status</label>
                            <select id="filterStatus" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="pending">Pending SPV</option>
                                <option value="approved">Butuh Plotting</option>
                                <option value="diproses_operator">Proses Operator</option>
                                <option value="terkonfirmasi">Sudah di Rak</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="small font-bold text-muted mb-1"><i class="bi bi-geo-alt-fill me-1"></i> Lokasi</label>
                            <select id="filterRak" class="form-select">
                                <option value="">Semua Lokasi</option>
                                @foreach($masterRak as $rak)
                                    <option value="{{ $rak->kode_rak }}">{{ $rak->kode_rak }}</option>
                                @endforeach
                                <option value="Belum Diatur">Belum Diatur</option>
                            </select>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-primary btn-sm px-4 font-semibold shadow-sm" onclick="applyFilters()">Terapkan Filter</button>
                        <button type="button" class="btn btn-light btn-sm px-3 ms-2 border" onclick="resetFilters()">Reset</button>
                    </div>
                </div>
            </div>

            <!-- MENU NAVIGASI TAB (BARANG CASTING & RAW MATERIAL) -->
            <ul class="nav nav-tabs mb-3 border-bottom" id="kategoriTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="casting-tab" data-bs-toggle="tab" data-bs-target="#casting-pane" type="button" role="tab" aria-controls="casting-pane" aria-selected="true">
                        <i class="bi bi-box-fill me-1"></i> Barang Casting
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="raw-tab" data-bs-toggle="tab" data-bs-target="#raw-pane" type="button" role="tab" aria-controls="raw-pane" aria-selected="false">
                        <i class="bi bi-boxes me-1"></i> Raw Material
                    </button>
                </li>
            </ul>

            <!-- KONTEN TAB -->
            <div class="tab-content" id="kategoriTabContent">
                
                <!-- 1. TAB BARANG CASTING (ADA PART NO) -->
                <div class="tab-pane fade show active" id="casting-pane" role="tabpanel" aria-labelledby="casting-tab" tabindex="0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-dark">
                                <tr class="font-bold">
                                    <th>NO</th>
                                    <th>BATCH NO</th>
                                    <th>MATERIAL</th>
                                    <th>PART NO</th>
                                    <th>DIMENSI / VOL</th>
                                    <th>STOK</th>
                                    <th>STATUS</th>
                                    <th>LOKASI (RAK-LVL)</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody id="bodyCasting">
                                @php $noCasting = 1; @endphp
                                @forelse($masterBarang->where('kategori', 'barang_jadi') as $barang)
                                <tr class="item-row paginate-row" data-status="{{ in_array($barang->status, ['terkonfirmasi', 'selesai']) ? 'terkonfirmasi' : $barang->status }}" data-rak="{{ $barang->zonasi_rak ?? '' }}">
                                    <td>{{ $noCasting++ }}</td>
                                    <td>
                                        @if(!empty($barang->batch_no) && $barang->batch_no != '-') 
                                            <span class="badge bg-body-tertiary text-body border"><i class="bi bi-upc-scan me-1"></i>{{ $barang->batch_no }}</span>
                                        @else 
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td><div class="font-bold text-body material-name">{{ $barang->nama_barang }}</div></td>
                                    <td>
                                        <span class="badge bg-body-tertiary text-body border part-no">{{ $barang->nomor_part }}</span>
                                    </td>
                                    <td>
                                        @if($barang->volume > 0)
                                            <span class="small text-muted">{{ rtrim(rtrim(number_format($barang->panjang, 2), '0'), '.') }}x{{ rtrim(rtrim(number_format($barang->lebar, 2), '0'), '.') }}x{{ rtrim(rtrim(number_format($barang->tinggi, 2), '0'), '.') }} cm</span><br>
                                            <span class="badge bg-info text-dark">{{ rtrim(rtrim(number_format($barang->volume, 2), '0'), '.') }} cm³</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td><h6 class="mb-0 font-bold text-primary">{{ $barang->qty }} <span class="small font-normal text-muted">{{ strtoupper($barang->satuan) }}</span></h6></td>
                                    <td>
                                        @if($barang->status == 'pending') <span class="badge bg-light-warning text-warning">Pending SPV</span>
                                        @elseif($barang->status == 'approved') <span class="badge bg-light-danger text-danger">Butuh Plotting</span>
                                        @elseif($barang->status == 'diproses_operator') <span class="badge badge-progress-soft bg-info text-dark">Proses Operator</span>
                                        @elseif($barang->status == 'terkonfirmasi' || $barang->status == 'selesai') <span class="badge bg-light-success text-success">Sudah di Rak</span>
                                        @else <span class="badge bg-light-secondary">Draft</span> @endif
                                    </td>
                                    <td>
                                        @if($barang->zonasi_rak && $barang->level_rak) <span class="font-bold text-body">{{ $barang->zonasi_rak }}</span> - Lvl {{ $barang->level_rak }}
                                        @else <i class="text-muted small">Belum Diatur</i> @endif
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-link text-info p-0 me-2" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $barang->id }}"><i class="bi bi-pencil-square fs-5"></i></button>
                                        <form action="{{ route('foreman.master_barang.delete', $barang->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data material secara permanen? Data di rak otomatis akan menyesuaikan.');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger p-0"><i class="bi bi-trash3-fill fs-5"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr class="no-data"><td colspan="8" class="text-center py-4 text-muted">Belum ada data material terdaftar.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginasi Tabel Casting -->
                    <div id="pagination-Casting" class="custom-pagination mt-3"></div>
                </div>

                <!-- 2. TAB RAW MATERIAL (TANPA PART NO) -->
                <div class="tab-pane fade" id="raw-pane" role="tabpanel" aria-labelledby="raw-tab" tabindex="0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-dark">
                                <tr class="font-bold">
                                    <th>NO</th>
                                    <th>MATERIAL</th>
                                    <th>STOK</th>
                                    <th>STATUS</th>
                                    <th>LOKASI (RAK-LVL)</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody id="bodyRaw">
                                @php $noRaw = 1; @endphp
                                @forelse($masterBarang->where('kategori', 'bahan_baku') as $barang)
                                <tr class="item-row paginate-row" data-status="{{ in_array($barang->status, ['terkonfirmasi', 'selesai']) ? 'terkonfirmasi' : $barang->status }}" data-rak="{{ $barang->zonasi_rak ?? '' }}">
                                    <td>{{ $noRaw++ }}</td>
                                    <td><div class="font-bold text-body material-name">{{ $barang->nama_barang }}</div></td>
                                    <td><h6 class="mb-0 font-bold text-primary">{{ $barang->qty }} <span class="small font-normal text-muted">{{ strtoupper($barang->satuan) }}</span></h6></td>
                                    <td>
                                        @if($barang->status == 'pending') <span class="badge bg-light-warning text-warning">Pending SPV</span>
                                        @elseif($barang->status == 'approved') <span class="badge bg-light-danger text-danger">Butuh Plotting</span>
                                        @elseif($barang->status == 'diproses_operator') <span class="badge badge-progress-soft bg-info text-dark">Proses Operator</span>
                                        @elseif($barang->status == 'terkonfirmasi' || $barang->status == 'selesai') <span class="badge bg-light-success text-success">Sudah di Rak</span>
                                        @else <span class="badge bg-light-secondary">Draft</span> @endif
                                    </td>
                                    <td>
                                        @if($barang->zonasi_rak && $barang->level_rak) <span class="font-bold text-body">{{ $barang->zonasi_rak }}</span> - Lvl {{ $barang->level_rak }}
                                        @else <i class="text-muted small">Belum Diatur</i> @endif
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-link text-info p-0 me-2" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $barang->id }}"><i class="bi bi-pencil-square fs-5"></i></button>
                                        <form action="{{ route('foreman.master_barang.delete', $barang->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data material secara permanen? Data di rak otomatis akan menyesuaikan.');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger p-0"><i class="bi bi-trash3-fill fs-5"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr class="no-data"><td colspan="6" class="text-center py-4 text-muted">Belum ada data material terdaftar.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginasi Tabel Raw Material -->
                    <div id="pagination-Raw" class="custom-pagination mt-3"></div>
                </div>

            </div> <!-- End Tab Content -->
        </div>
    </div>
</div>

<!-- Modal Edit -->
@foreach($masterBarang as $barang)
<div class="modal fade" id="modalEdit{{ $barang->id }}" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('foreman.master_barang.update', $barang->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-header"><h6 class="modal-title">Edit Spesifikasi Material</h6></div>
                <div class="modal-body">
                    @if(in_array($barang->status, ['pending', 'approved', 'diproses_operator']))
                        <div class="alert alert-light-warning text-center border-0 shadow-sm mb-0">
                            <i class="bi bi-exclamation-triangle-fill fs-1 d-block mb-2 text-warning"></i>
                            <strong class="text-dark">Tidak Dapat Mengubah Data!</strong><br>
                            <span class="small text-muted">Data material ini tidak bisa diedit karena masih dalam antrean.</span>
                        </div>
                    @else
                        <input type="text" name="nama_barang" class="form-control mb-2" value="{{ $barang->nama_barang }}" required>
                        <input type="hidden" name="kategori" value="{{ $barang->kategori }}">
                        <select class="form-select mb-2" disabled>
                            <option value="barang_jadi" {{ $barang->kategori == 'barang_jadi' ? 'selected' : '' }}>Barang Casting</option>
                            <option value="bahan_baku" {{ $barang->kategori == 'bahan_baku' ? 'selected' : '' }}>Raw Material</option>
                        </select>
                        <div class="row mb-2">
                            <div class="col-6">
                                <label class="small text-muted mb-1">Nomor Part</label>
                                <input type="text" name="nomor_part" class="form-control" value="{{ $barang->nomor_part }}">
                            </div>
                            <div class="col-6">
                                <label class="small text-muted mb-1">Batch No</label>
                                <input type="text" name="batch_no" class="form-control" value="{{ $barang->batch_no }}">
                            </div>
                        </div>
                        <div class="row mb-2" style="{{ $barang->kategori == 'barang_jadi' ? '' : 'display: none;' }}">
                            <div class="col-4">
                                <label class="small text-muted mb-1">P (cm)</label>
                                <input type="number" step="0.01" name="panjang" class="form-control" value="{{ $barang->panjang }}">
                            </div>
                            <div class="col-4">
                                <label class="small text-muted mb-1">L (cm)</label>
                                <input type="number" step="0.01" name="lebar" class="form-control" value="{{ $barang->lebar }}">
                            </div>
                            <div class="col-4">
                                <label class="small text-muted mb-1">T (cm)</label>
                                <input type="number" step="0.01" name="tinggi" class="form-control" value="{{ $barang->tinggi }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <label class="small text-muted mb-1">Stok (Qty)</label>
                                <input type="number" name="qty" class="form-control mb-2" value="{{ $barang->qty }}" required>
                            </div>
                            <div class="col-6">
                                <label class="small text-muted mb-1">Satuan</label>
                                <select class="form-select mb-2 bg-light" disabled>
                                    <option value="pcs" {{ $barang->satuan == 'pcs' ? 'selected' : '' }}>Pcs</option>
                                    <option value="kg" {{ $barang->satuan == 'kg' ? 'selected' : '' }}>Kg</option>
                                    <option value="liter" {{ $barang->satuan == 'liter' ? 'selected' : '' }}>Liter</option>
                                </select>
                                <input type="hidden" name="satuan" value="{{ $barang->satuan }}">
                            </div>
                        </div>
                        
                        <div class="row mt-2">
                            <div class="col-12 mb-2"><span class="small font-bold text-danger">Peringatan: Merubah Lokasi atau Qty secara manual akan menugaskan ulang Operator!</span></div>
                            
                            <!-- Perbaikan Input Lokasi Menggunakan Master Rak -->
                            <div class="col-12">
                                <label class="small font-bold text-muted mb-1">Pilih Lokasi Rak & Level</label>
                                <select name="rak_id" class="form-select border-primary" required onchange="updateEditLevel(this, '{{$barang->id}}')">
                                    <option value="" disabled {{ !$barang->zonasi_rak ? 'selected' : '' }}>-- Pilih Rak --</option>
                                    @foreach($masterRak as $rak)
                                        @if(($barang->kategori == 'bahan_baku' && $rak->kategori_peruntukan == 'BAHAN_BAKU') ||
                                            ($barang->kategori == 'barang_jadi' && $rak->kategori_peruntukan == 'BARANG_JADI'))
                                            @php
                                                $levelData = [];
                                                if ($rak->area_gudang == 'Outdoor') {
                                                    $levelData = [['nama_level' => '1']];
                                                } else {
                                                    $levelData = $rak->levels;
                                                }
                                            @endphp
                                            <option value="{{ $rak->id }}" 
                                                data-area="{{ $rak->area_gudang }}"
                                                data-levels="{{ json_encode($levelData) }}"
                                                {{ ($barang->zonasi_rak == $rak->kode_rak) ? 'selected' : '' }}>
                                                {{ $rak->area_gudang == 'Outdoor' ? 'Area ' . $rak->kode_rak : 'Rak ' . $rak->kode_rak }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Level akan menyesuaikan dengan Rak -->
                            <div class="col-12 mt-2">
                                <label class="small font-bold text-muted mb-1">Pilih Level</label>
                                <select name="level_pilihan" id="edit-level-{{$barang->id}}" class="form-select border-primary" required>
                                    <option value="" disabled {{ !$barang->level_rak ? 'selected' : '' }}>-- Pilih Level --</option>
                                    @php
                                        $selectedRak = $masterRak->firstWhere('kode_rak', $barang->zonasi_rak);
                                    @endphp
                                    @if($selectedRak)
                                        @if($selectedRak->area_gudang == 'Outdoor')
                                            <option value="1" {{ $barang->level_rak == '1' ? 'selected' : '' }}>Lantai Area</option>
                                        @else
                                            @foreach($selectedRak->levels as $lvl)
                                                <option value="{{ $lvl->nama_level }}" {{ $barang->level_rak == $lvl->nama_level ? 'selected' : '' }}>
                                                    Lvl {{ $lvl->nama_level }}
                                                </option>
                                            @endforeach
                                        @endif
                                    @endif
                                </select>
                            </div>

                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ in_array($barang->status, ['pending', 'approved', 'diproses_operator']) ? 'Tutup' : 'Batal' }}</button>
                    @if(!in_array($barang->status, ['pending', 'approved', 'diproses_operator']))
                        <button type="submit" class="btn btn-info text-white">Simpan Perubahan Manual</button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script>
    // Fungsi Paginasi
    function initPagination(tableBodyId, paginationContainerId, rowsPerPage = 10) {
        const tbody = document.getElementById(tableBodyId);
        if (!tbody) return;
        const paginationContainer = document.getElementById(paginationContainerId);
        let currentPage = 1;

        tbody.updatePagination = function() { currentPage = 1; renderTable(); };

        function renderTable() {
            let allRows = Array.from(tbody.querySelectorAll('.paginate-row'));
            let validRows = allRows.filter(row => row.getAttribute('data-filtered-out') !== 'true');
            let totalPages = Math.ceil(validRows.length / rowsPerPage);
            if (currentPage > totalPages && totalPages > 0) currentPage = totalPages;

            let startIdx = (currentPage - 1) * rowsPerPage;
            let endIdx = startIdx + rowsPerPage;

            validRows.forEach((row, index) => {
                if (index >= startIdx && index < endIdx) { row.classList.remove('d-none-paginate'); } 
                else { row.classList.add('d-none-paginate'); }
            });

            paginationContainer.innerHTML = '';
            if (totalPages <= 1) return; 

            let btnPrev = document.createElement('button');
            btnPrev.innerHTML = '&laquo; Prev';
            btnPrev.disabled = (currentPage === 1);
            btnPrev.addEventListener('click', function(e) { e.preventDefault(); if (currentPage > 1) { currentPage--; renderTable(); } });
            paginationContainer.appendChild(btnPrev);

            for (let i = 1; i <= totalPages; i++) {
                let btn = document.createElement('button');
                btn.innerText = i;
                if (i === currentPage) btn.classList.add('active');
                btn.addEventListener('click', function(e) { e.preventDefault(); currentPage = i; renderTable(); });
                paginationContainer.appendChild(btn);
            }

            let btnNext = document.createElement('button');
            btnNext.innerHTML = 'Next &raquo;';
            btnNext.disabled = (currentPage === totalPages);
            btnNext.addEventListener('click', function(e) { e.preventDefault(); if (currentPage < totalPages) { currentPage++; renderTable(); } });
            paginationContainer.appendChild(btnNext);
        }
        renderTable();
    }

    // Inisialisasi Paginasi untuk kedua tabel saat halaman dimuat
    document.addEventListener("DOMContentLoaded", function() {
        initPagination('bodyCasting', 'pagination-Casting', 10);
        initPagination('bodyRaw', 'pagination-Raw', 10);
    });

    // Fungsi Filter Data
    function applyFilters() {
        let search = document.getElementById("filterSearch").value.toLowerCase();
        let status = document.getElementById("filterStatus").value;
        let rak = document.getElementById("filterRak").value;
        let tr = document.querySelectorAll(".item-row");

        tr.forEach(row => {
            let textMaterial = row.querySelector('.material-name') ? row.querySelector('.material-name').innerText.toLowerCase() : "";
            let textPart = row.querySelector('.part-no') ? row.querySelector('.part-no').innerText.toLowerCase() : "";
            
            let matchSearch = (search === "" || textMaterial.includes(search) || textPart.includes(search));
            let matchStatus = (status === "" || row.getAttribute("data-status") === status);
            let matchRak = (rak === "" || row.getAttribute("data-rak") === rak);

            if (matchSearch && matchStatus && matchRak) {
                row.setAttribute('data-filtered-out', 'false');
            } else {
                row.setAttribute('data-filtered-out', 'true');
            }
        });

        // Update paginasi untuk kedua tabel secara serentak
        let tbodyCasting = document.getElementById('bodyCasting');
        if(tbodyCasting && tbodyCasting.updatePagination) tbodyCasting.updatePagination();
        
        let tbodyRaw = document.getElementById('bodyRaw');
        if(tbodyRaw && tbodyRaw.updatePagination) tbodyRaw.updatePagination();
    }

    // Fungsi Reset Filter
    function resetFilters() {
        document.getElementById("filterSearch").value = "";
        document.getElementById("filterStatus").value = "";
        document.getElementById("filterRak").value = "";
        applyFilters();
    }

    function updateEditLevel(selectElement, formId) {
        let levelSelect = document.getElementById(`edit-level-${formId}`);
        levelSelect.innerHTML = '<option value="" disabled selected>-- Pilih Level --</option>';
        
        let selectedOption = selectElement.options[selectElement.selectedIndex];
        if(!selectedOption.value) return;

        let levelsData = selectedOption.getAttribute('data-levels');
        if(levelsData) {
            let levels = JSON.parse(levelsData);
            levels.forEach(lvl => {
                let option = document.createElement('option');
                option.value = lvl.nama_level;
                
                let areaGudang = selectedOption.getAttribute('data-area');
                
                if (lvl.nama_level === '1' && areaGudang === 'Outdoor') {
                    option.text = 'Lantai Area';
                } else {
                    option.text = `Lvl ${lvl.nama_level}`;
                }
                
                levelSelect.appendChild(option);
            });
        }
    }
</script>
@endsection