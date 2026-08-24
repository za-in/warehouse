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
</style>

<div class="page-heading mb-4">
    <h3 class="font-bold text-dark mb-1">Riwayat Barang</h3>
</div>

<div class="page-content">
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;" id="riwayat">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <h5 class="card-title text-dark font-bold mb-0"><i class="bi bi-activity text-secondary me-2"></i>Log Aktivitas & Real-Time Tracking</h5>
            <p class="text-muted small mb-0">Pantau proses penempatan dan status pergerakan barang secara langsung.</p>
        </div>
        <div class="card-body px-4 pb-4 pt-3">
            <!-- FILTER -->
            <div class="row mb-3 g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" id="searchRiwayat" class="form-control bg-light" placeholder="🔍 Cari Nama/Part..." onkeyup="filterTabelTracking()">
                </div>
                <div class="col-md-3">
                    <select id="filterLokasiRiwayat" class="form-select bg-light" onchange="filterTabelTracking()">
                        <option value="">Semua Lokasi Rak</option>
                        <!-- Isi dropdown lokasi rak di sini jika datanya dikirim -->
                    </select>
                </div>
                <div class="col-md-4">
                    <select id="filterStatusRiwayat" class="form-select bg-light" onchange="filterTabelTracking()">
                        <option value="">Semua Status</option>
                        <option value="diajukan">Diajukan (Menunggu SPV)</option>
                        <option value="di-acc">Di-ACC (Menunggu Plotting)</option>
                        <option value="di-plotting">Di-Plotting (Proses Operator)</option>
                        <option value="selesai di rak">Selesai di Rak</option>
                        <option value="request keluar">Request Keluar</option>
                        <option value="barang telah keluar">Barang Telah Keluar</option>
                    </select>
                </div>
                <div class="col-md-1 text-end">
                    <button class="btn btn-primary w-100" onclick="resetFilterTracking()"><i class="bi bi-arrow-clockwise"></i></button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;" id="tabelRiwayat">
                    <thead class="table-light">
                        <tr>
                            <th>MATERIAL KORPORAT</th>
                            <th>KATEGORI</th>
                            <th>VOLUME</th>
                            <th>LOKASI SAAT INI</th>
                            <th>STATUS TRACKING</th>
                        </tr>
                    </thead>
                    <tbody id="bodyRiwayat">
                        @foreach($riwayatGabungan as $item)
                        @php
                            $lokasiVal = ($item instanceof \App\Models\BarangMasuk && $item->zonasi_rak) ? $item->zonasi_rak : 'menunggu';
                            $statusVal = '';
                            if($item instanceof \App\Models\BarangMasuk) {
                                if($item->status == 'pending') $statusVal = 'diajukan';
                                elseif($item->status == 'approved') $statusVal = 'di-acc';
                                elseif($item->status == 'diproses_operator') $statusVal = 'di-plotting';
                                elseif(in_array($item->status, ['terkonfirmasi', 'selesai'])) $statusVal = 'selesai di rak';
                            } else {
                                if($item->status_proses == 'pending') $statusVal = 'request keluar';
                                elseif($item->status_proses == 'selesai') $statusVal = 'barang telah keluar';
                            }
                        @endphp
                        <tr class="tracking-row paginate-row" data-lokasi="{{ $lokasiVal }}" data-status="{{ $statusVal }}">
                            <td class="font-bold text-dark tracking-name">
                                {{ $item->nama_barang ?? ($item->barang->nama_barang ?? 'Barang Keluar') }}
                                <br><span class="text-muted small fw-normal">{{ $item->nomor_part ?? '' }}</span>
                            </td>
                            <td>{{ isset($item->kategori) ? strtoupper($item->kategori) : 'PENGELUARAN' }}</td>
                            <td><span class="font-bold text-primary">{{ $item->qty_awal ?? $item->qty ?? $item->jumlah_keluar }}</span></td>
                            <td>{{ $item->zonasi_rak ?? ($item->pemohon ?? '-') }}</td>
                            <td>
                                @if($item instanceof \App\Models\BarangMasuk)
                                    @if($item->status == 'pending') <span class="badge bg-warning text-dark">Diajukan</span>
                                    @elseif($item->status == 'approved') <span class="badge bg-primary">Di-ACC</span>
                                    @elseif($item->status == 'diproses_operator') <span class="badge bg-info text-dark">Di-Plotting</span>
                                    @elseif(in_array($item->status, ['terkonfirmasi', 'selesai'])) <span class="badge bg-success">Selesai di Rak</span>
                                    @endif
                                @else
                                    @if($item->status_proses == 'pending') <span class="badge bg-warning text-dark">Request Keluar</span>
                                    @elseif($item->status_proses == 'selesai') <span class="badge bg-danger">Barang Telah Keluar</span>
                                    @endif
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- Wadah Paginasi Tabel Riwayat -->
            <div id="pagination-Riwayat" class="custom-pagination mt-3"></div>
        </div>
    </div>
</div>

<script>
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

    document.addEventListener("DOMContentLoaded", function() {
        initPagination('bodyRiwayat', 'pagination-Riwayat', 10);
    });

    function filterTabelTracking() {
        let search = document.getElementById("searchRiwayat").value.toLowerCase();
        let lok = document.getElementById("filterLokasiRiwayat").value;
        let stat = document.getElementById("filterStatusRiwayat").value;
        let rows = document.querySelectorAll("#bodyRiwayat .tracking-row");

        rows.forEach(row => {
            let name = row.querySelector('.tracking-name').innerText.toLowerCase();
            let rowLok = row.getAttribute("data-lokasi");
            let rowStat = row.getAttribute("data-status");

            let matchSearch = (search === "" || name.includes(search));
            let matchLok = (lok === "" || rowLok === lok);
            let matchStat = (stat === "" || rowStat === stat);

            if(matchSearch && matchLok && matchStat) {
                row.setAttribute('data-filtered-out', 'false');
            } else {
                row.setAttribute('data-filtered-out', 'true');
            }
        });

        let tbody = document.getElementById('bodyRiwayat');
        if(tbody && tbody.updatePagination) tbody.updatePagination();
    }

    function resetFilterTracking() {
        document.getElementById("searchRiwayat").value = "";
        document.getElementById("filterLokasiRiwayat").value = "";
        document.getElementById("filterStatusRiwayat").value = "";
        filterTabelTracking();
    }
</script>
@endsection