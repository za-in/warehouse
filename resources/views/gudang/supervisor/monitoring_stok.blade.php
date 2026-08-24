@extends('layouts.app')

@section('content')
<style>
    .filter-box { border-radius: 8px; padding: 1rem; }
    .filtered-out { display: none !important; }
</style>

<div class="page-heading mb-4">
    <h3 class="font-bold text-body mb-1">Monitoring Stok Aktual</h3>
</div>

<div class="page-content spv-dashboard">
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px; border-left: 4px solid #435ebe !important;">
        <div class="card-header bg-transparent pt-4 px-4 pb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="font-bold text-body mb-0"><i class="bi bi-box-seam-fill me-2"></i>Monitoring Stok Aktual</h5>
            <a href="{{ route('supervisor.cetak_pdf') }}" target="_blank" class="btn btn-sm btn-secondary"><i class="bi bi-printer-fill me-1"></i> Cetak PDF</a>
        </div>
        <div class="card-body px-4 pb-4 mt-3">

            <!-- Search + Tombol Filter -->
            <div class="row g-2 align-items-center mb-2 toolbar-search">
                <div class="col-9 col-md-10">
                    <div class="position-relative">
                        <!-- Placeholder disesuaikan karena PART NO dihapus -->
                        <input type="text" id="searchStok" class="form-control form-control-sm ps-4" placeholder="Cari Nama Material, Batch, Kategori, atau Rak..." onkeyup="filterStok()">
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
                <div class="filter-box shadow-sm border">
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label font-semibold text-body">Kategori Material</label>
                            <select id="filterKategoriStok" class="form-select form-select-sm" onchange="filterStok()">
                                <option value="">Semua Kategori</option>
                                <!-- Label diubah ke perumpamaan baru, tapi value tetap bawaan database -->
                                <option value="bahan_baku">Raw Material</option>
                                <option value="barang_jadi">Barang Casting</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label font-semibold text-body">Lokasi Rak</label>
                            <select id="filterRakStok" class="form-select form-select-sm" onchange="filterStok()">
                                <option value="">Semua Rak</option>
                                @foreach($masterRak as $rak)
                                <option value="{{ $rak->kode_rak }}">{{ $rak->kode_rak }}</option>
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
                    <thead class="table-dark">
                        <tr>
                            <th>NO</th>
                            <th>MATERIAL</th>
                            <th class="col-hide-sm">KATEGORI</th>
                            <th>LOKASI RAK</th>
                            <th>STOK</th>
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
                            <td class="font-bold text-body filter-name">
                                {{ $stok->nama_barang }}
                            </td>
                            
                            <!-- Logika merubah nama kategori dari database ke tampilan -->
                            <td class="col-hide-sm filter-kategori">
                                @if($stok->kategori == 'bahan_baku')
                                    <span class="badge bg-light-warning text-warning">Raw Material</span>
                                @elseif($stok->kategori == 'barang_jadi')
                                    <span class="badge bg-light-primary text-primary">Barang Casting</span>
                                @else
                                    <span class="badge bg-light-secondary text-secondary">{{ $stok->kategori }}</span>
                                @endif
                            </td>
                            
                            <td>
                                @if($stok->zonasi_rak == 'diluar_gudang') Di Luar Gudang
                                @else Rak {{ $stok->zonasi_rak }} - Lvl {{ $stok->level_rak }}
                                @endif
                            </td>
                            <td><span class="text-primary font-bold">{{ $stok->qty }}</span> {{ strtoupper($stok->satuan) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-3 text-muted empty-row">Belum ada stok barang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <p id="noResultStok" class="text-center text-muted py-3 mb-0" style="display:none;">Data tidak ditemukan.</p>
            </div>
            <!-- Paginasi -->
            <div id="pg-tabelMonitoringStok" class="d-flex justify-content-end mt-2"></div>
        </div>
    </div>
</div>

<script>
    function initPagination(tableId, rowClass, paginationId, rowsPerPage = 10) {
        let currentPage = 1;
        window['renderPage_' + tableId] = function(page) {
            currentPage = page;
            let rows = Array.from(document.querySelectorAll(`#${tableId} tbody tr.${rowClass}`)).filter(r => !r.classList.contains('filtered-out'));
            let totalPages = Math.ceil(rows.length / rowsPerPage) || 1;
            if(currentPage > totalPages) currentPage = totalPages;
            let start = (currentPage - 1) * rowsPerPage;
            let end = start + rowsPerPage;
            
            Array.from(document.querySelectorAll(`#${tableId} tbody tr.${rowClass}`)).forEach(r => r.style.display = 'none');
            rows.forEach((r, idx) => { if(idx >= start && idx < end) r.style.display = ''; });
            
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
        window['renderPage_' + tableId](1);
    }

    document.addEventListener("DOMContentLoaded", function() {
        initPagination('tabelMonitoringStok', 'paginated-row-stok', 'pg-tabelMonitoringStok');
    });

    function filterStok() {
        const search = document.getElementById("searchStok").value.toLowerCase();
        const kFilter = document.getElementById("filterKategoriStok").value;
        const rFilter = document.getElementById("filterRakStok").value.toLowerCase();
        
        let rows = document.querySelectorAll("#tabelMonitoringStok tbody tr.paginated-row-stok");
        let visibleCount = 0;

        rows.forEach(row => {
            let rowR = row.getAttribute("data-rak");
            let rowK = row.getAttribute("data-kategori");
            
            // Pencarian JavaScript disesuaikan dari .filter-part menjadi .filter-kategori
            let matchText = (row.querySelector('.filter-name').innerText.toLowerCase().includes(search) || row.querySelector('.filter-kategori').innerText.toLowerCase().includes(search));
            let match = matchText && (kFilter==="" || rowK===kFilter) && (rFilter==="" || rowR===rFilter);
            
            if (match) { row.classList.remove('filtered-out'); visibleCount++; } 
            else { row.classList.add('filtered-out'); row.style.display = 'none'; }
        });

        document.getElementById("noResultStok").style.display = visibleCount === 0 ? "" : "none";
        document.getElementById("filterActiveBadge").style.display = (rFilter !== "" || kFilter !== "") ? "inline-block" : "none";
        window['renderPage_tabelMonitoringStok'](1);
    }

    function resetFilterStok() {
        document.getElementById("searchStok").value = "";
        document.getElementById("filterKategoriStok").value = "";
        document.getElementById("filterRakStok").value = "";
        filterStok();
    }
</script>
@endsection