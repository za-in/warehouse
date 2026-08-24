@extends('layouts.app')

@section('content')
<style>
    .filtered-out { display: none !important; }
</style>

<div class="page-heading mb-4">
    <h3 class="font-bold text-body mb-1">Log Aktivitas</h3>
</div>

<div class="page-content spv-dashboard">
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;" id="log-aktivitas">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <h5 class="card-title text-body font-bold mb-0"><i class="bi bi-activity text-secondary me-2"></i>Log Aktivitas & Real-Time Tracking</h5>
            <p class="text-muted small mb-0 mt-1">Pantau seluruh detail aktivitas yang berjalan.</p>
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
                        <option value="">Semua Aktor</option>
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
                            <td><span class="text-body font-semibold">{{ $log->waktu->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}</span> WIB</td>
                            <td class="col-hide-sm">
                                @if($log->jenis == 'MASUK') <span class="badge bg-light-success text-success"><i class="bi bi-box-arrow-in-down"></i> MASUK</span>
                                @else <span class="badge bg-light-danger text-danger"><i class="bi bi-box-arrow-up"></i> KELUAR</span>
                                @endif
                            </td>
                            <td class="font-bold text-body tracking-name">
                                {{ $log->item->nama_barang }} <br>
                                <span class="text-muted small fw-normal">Part: {{ $log->item->nomor_part ?? '-' }}</span>
                            </td>
                            <td>
                                @if($log->jenis == 'MASUK')
                                    <span class="font-bold text-primary">{{ $log->item->qty_awal ?? $log->item->qty }}</span> {{ strtoupper($log->item->satuan) }}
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
        initPagination('tabelRiwayat', 'paginated-row-log', 'pg-tabelRiwayat');
    });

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