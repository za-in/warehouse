@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container .select2-selection--single { height: 38px; border: 1px solid #dee2e6; border-radius: 0.375rem; }
    .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 36px; color: inherit; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; }
    /* Dark Mode Fix for Select2 */
    [data-bs-theme="dark"] .select2-container--default .select2-selection--single { background-color: var(--bs-body-bg); border-color: var(--bs-border-color); }
    [data-bs-theme="dark"] .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--bs-body-color); }
    [data-bs-theme="dark"] .select2-dropdown { background-color: var(--bs-body-bg); color: var(--bs-body-color); border-color: var(--bs-border-color); }
</style>

<div class="page-heading mb-4">
    <h3 class="font-bold text-body mb-1">Request Barang Keluar</h3>
</div>

<div class="page-content">
    @if(session('success'))
    <div class="alert alert-light-success border-0 shadow-sm p-3 mb-4"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
    @endif
    @if ($errors->any())
    <div class="alert alert-danger shadow-sm border-0 mb-4">
        <ul class="mb-0">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
    </div>
    @endif

    <!-- SECTION: DAFTAR REVISI REQUEST KELUAR -->
    @if(isset($dataRevisiKeluar) && $dataRevisiKeluar->count() > 0)
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px; border-left: 4px solid #ffc107 !important;">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <h5 class="card-title text-warning font-bold mb-0"><i class="bi bi-exclamation-triangle-fill me-2"></i>Request Butuh Revisi (Ditolak SPV)</h5>
            <p class="text-muted small mb-0 mt-1">Perbaiki kuantitas atau detail request di bawah ini lalu ajukan ulang.</p>
        </div>
        <div class="card-body px-4 pb-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th>MATERIAL</th>
                            <th>PEMOHON/DIVISI</th>
                            <th>JUMLAH REQUEST</th>
                            <th>CATATAN SPV</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataRevisiKeluar as $rev)
                        <tr>
                            <td class="font-bold text-body">{{ $rev->nama_barang }}</td>
                            <td>{{ $rev->pemohon }}</td>
                            <td>{{ $rev->jumlah_keluar }}</td>
                            <td class="text-danger font-semibold">{{ $rev->catatan_penolakan ?? 'Perbaiki qty' }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalRevisiKeluar{{ $rev->id }}">
                                    <i class="bi bi-pencil-square"></i> Revisi
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Revisi Keluar -->
                        <div class="modal fade" id="modalRevisiKeluar{{ $rev->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-body-secondary">
                                        <h6 class="modal-title font-bold text-body">Revisi Request Pengeluaran</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('foreman.revisi_keluar', $rev->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body text-start">
                                            <!-- Hidden ID Material yang sama -->
                                            <input type="hidden" name="barang_masuk_id" value="{{ $rev->id_barang }}">
                                            
                                            <div class="mb-3">
                                                <label class="small font-semibold mb-1 text-body">Material Request</label>
                                                <input type="text" class="form-control" value="{{ $rev->nama_barang }}" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="small font-semibold mb-1 text-body">Nama PT / Divisi <span class="text-danger">*</span></label>
                                                <input type="text" name="pemohon" class="form-control" value="{{ $rev->pemohon }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="small font-semibold mb-1 text-body">Jumlah Revisi <span class="text-danger">*</span></label>
                                                @php
                                                    $stokSisaRev = $masterBarang->firstWhere('id', $rev->id_barang)->qty ?? 999;
                                                @endphp
                                                <input type="number" name="jumlah_keluar" class="form-control" value="{{ $rev->jumlah_keluar }}" min="1" max="{{ $stokSisaRev }}" required oninput="if(parseInt(this.value) > parseInt(this.max)) this.value = this.max;">
                                                <small class="text-muted">Maksimal stok saat ini: {{ $stokSisaRev }}</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-warning btn-sm">Ajukan Ulang ke SPV</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- SECTION: REQUEST BARU -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;" id="request_keluar">
        <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title text-body font-bold mb-0"><i class="bi bi-box-arrow-up text-danger me-2"></i>Form Pengajuan Permintaan Barang Keluar</h5>
                <p class="text-muted small mb-0">Kirim nota pengeluaran muatan material eksternal ke Supervisor untuk diverifikasi.</p>
            </div>
            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalRiwayatKeluar">
                <i class="bi bi-clock-history me-1"></i> Riwayat Request
            </button>
        </div>
        <div class="card-body px-4 pb-4">
            <form action="{{ route('foreman.request_keluar.kirim') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="small font-semibold mb-1 text-body">Kategori Pengeluaran <span class="text-danger">*</span></label>
                        <select id="kategoriKeluar" class="form-select border-danger" required onchange="renderBarang()">
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            <option value="barang_jadi">Barang Casting (Ke Customer / PT)</option>
                            <option value="bahan_baku">Raw Material (Ke Internal / Produksi)</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="small font-semibold mb-1 text-body">Nama PT Customer / Divisi Tujuan <span class="text-danger">*</span></label>
                        <input type="text" name="pemohon" class="form-control" placeholder="Contoh: PT. Maju Jaya / Divisi Perakitan" required>
                    </div>

                    <div class="col-md-8 mb-3">
                        <label class="small font-semibold mb-1 text-body">Pilih Material Gudang <span class="text-danger">*</span></label>
                        <select name="barang_masuk_id" id="selectBarang" class="form-select" required>
                            <option value="" disabled selected>-- Silakan Pilih Kategori Terlebih Dahulu --</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="small font-semibold mb-1 text-body">Jumlah Volume Yang Dikeluarkan <span class="text-danger">*</span></label>
                        <input type="number" id="inputJumlahKeluar" name="jumlah_keluar" class="form-control" placeholder="0" min="1" required>
                    </div>

                    <div class="col-12 text-end mt-2">
                        <button type="submit" class="btn btn-danger font-semibold px-4"><i class="bi bi-send-check-fill me-1"></i> Ajukan Ke Supervisor</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Riwayat Keluar -->
<div class="modal fade" id="modalRiwayatKeluar" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-body-secondary">
                <h6 class="modal-title font-bold text-body"><i class="bi bi-box-arrow-up text-danger me-2"></i>Riwayat Request Pengeluaran</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0" style="font-size: 0.85rem;">
                        <thead class="table-dark">
                            <tr><th>WAKTU REQUEST</th><th>CUSTOMER / DIVISI</th><th>MATERIAL DIAMBIL</th><th>JUMLAH</th></tr>
                        </thead>
                        <tbody>
                            @foreach($riwayatReqKeluar as $riw)
                            <tr>
                                <td class="font-bold text-body">{{ $riw->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
                                <td>{{ $riw->pemohon }}</td>
                                <td>{{ $riw->nama_barang }}</td>
                                <td class="text-danger font-bold">{{ $riw->jumlah_keluar }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    const dataMasterBarang = [
        @foreach($masterBarang->whereIn('status', ['terkonfirmasi', 'selesai']) as $b)
        {
            id: "{{ $b->id }}",
            kategori: "{{ $b->kategori }}",
            qty: "{{ $b->qty }}",
            teks: "{{ $b->nama_barang }} @if($b->nomor_part) (Part: {{ $b->nomor_part }}) @endif | Rak {{ $b->zonasi_rak }} Lvl {{ ($b->level_rak == '1' && $b->area_gudang == 'Outdoor') ? 'Lantai' : $b->level_rak }} | Sisa: {{ $b->qty }} {{ strtoupper($b->satuan) }}"
        },
        @endforeach
    ];

    function renderBarang() {
        const kategoriDipilih = document.getElementById('kategoriKeluar').value;
        const selectElemen = $('#selectBarang'); 

        selectElemen.empty();
        selectElemen.append(new Option('-- Pilih Stok Tersedia --', '', true, true));

        const dataDisaring = dataMasterBarang.filter(b => {
            return kategoriDipilih === "" || b.kategori === kategoriDipilih;
        });

        dataDisaring.forEach(b => {
            selectElemen.append(new Option(b.teks, b.id, false, false));
        });

        if(dataDisaring.length === 0 && kategoriDipilih !== "") {
            selectElemen.empty();
            selectElemen.append(new Option('-- Tidak ada stok ditemukan untuk kategori ini --', '', true, true));
        }

        selectElemen.trigger('change');
    }

    $(document).ready(function() {
        $('#selectBarang').select2({
            width: '100%',
            placeholder: "-- Silakan Pilih Kategori Terlebih Dahulu --",
            allowClear: true
        });

        $('#selectBarang').on('change', function() {
            let selectedId = $(this).val();
            let selectedBarang = dataMasterBarang.find(b => b.id === selectedId);
            let inputJumlah = document.getElementById('inputJumlahKeluar');
            if (selectedBarang) {
                inputJumlah.max = selectedBarang.qty;
                inputJumlah.placeholder = "Maks: " + selectedBarang.qty;
                if(parseInt(inputJumlah.value) > parseInt(selectedBarang.qty)) {
                    inputJumlah.value = selectedBarang.qty;
                }
            } else {
                inputJumlah.removeAttribute('max');
                inputJumlah.placeholder = "0";
            }
        });

        $('#inputJumlahKeluar').on('input', function() {
            if(this.max) {
                if(parseInt(this.value) > parseInt(this.max)) {
                    this.value = this.max;
                }
            }
        });

        renderBarang();
    });
</script>
@endsection