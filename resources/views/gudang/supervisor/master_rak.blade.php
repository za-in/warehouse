@extends('layouts.app')

@section('content')
<div class="page-heading mb-4">
    <h3 class="font-bold text-body mb-1">Manajemen Rak & Lokasi</h3>
</div>

<div class="page-content spv-dashboard">
    @if(session('success'))
    <div class="alert alert-light-success border-0 shadow-sm d-flex align-items-center p-3 mb-4" style="border-radius: 8px;">
        <i class="bi bi-check-circle-fill me-3 fs-5 text-success"></i>
        <div class="small text-body font-semibold">{{ session('success') }}</div>
    </div>
    @endif

    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px; border-left: 4px solid #198754 !important;">
        <div class="card-header bg-transparent pt-4 px-4 pb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="font-bold text-success mb-0"><i class="bi bi-grid-1x2-fill me-2"></i>Kapasitas & Lokasi Rak</h5>
            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahRak">
                <i class="bi bi-plus-lg me-1"></i> Tambah Lokasi
            </button>
        </div>
        <div class="card-body px-4 pb-4 mt-3">
            <div class="table-responsive mb-2">
                <table class="table table-hover align-middle mb-0" id="tabelRak">
                    <thead class="table-light">
                        <tr>
                            <th>NO</th>
                            <th>KODE RAK / AREA</th>
                            <th class="col-hide-sm">KATEGORI</th>
                            <th>STATUS LEVEL</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($masterRak as $index => $rak)
                        <tr class="paginated-row-rak">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="font-bold text-body fs-5">{{ $rak->kode_rak }}</span>
                                @if($rak->status_rak == 'Aktif')
                                    <i class="bi bi-check-circle-fill text-success ms-1" title="Aktif"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger ms-1" title="Tidak Aktif"></i>
                                @endif
                                <br>
                                <span class="badge bg-light-primary text-primary mt-1">{{ $rak->area_gudang }}</span>
                            </td>
                            <td class="col-hide-sm">
                                <span class="badge {{ $rak->kategori_peruntukan == 'BAHAN_BAKU' ? 'bg-light-warning text-warning' : ($rak->kategori_peruntukan == 'BARANG_JADI' ? 'bg-light-primary text-primary' : 'bg-light-secondary text-secondary') }}">
                                    {{ $rak->kategori_peruntukan == 'BAHAN_BAKU' ? 'Raw Material' : ($rak->kategori_peruntukan == 'BARANG_JADI' ? 'Barang Casting' : $rak->kategori_peruntukan) }}
                                </span>
                            </td>
                            <td>
                                <!-- Dropdown Level Indicator -->
                                <button class="btn btn-sm btn-outline-info w-100 text-start d-flex justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#lvl-{{$rak->id}}">
                                    <span>Terdapat {{ $rak->levels->count() }} Level</span>
                                    <i class="bi bi-chevron-down"></i>
                                </button>
                                <div class="collapse mt-2" id="lvl-{{$rak->id}}">
                                    <ul class="list-group list-group-sm rounded-0">
                                        @foreach($rak->levels as $lvl)
                                        <li class="list-group-item bg-light-secondary border-0 mb-1 d-flex flex-column" style="border-radius: 6px;">
                                            <div class="d-flex justify-content-between font-bold small mb-1">
                                                <span>Level {{ $lvl->nama_level }}</span>
                                                <span class="text-primary">{{ $lvl->berat_terpakai }} / {{ $lvl->maks_berat }} kg</span>
                                            </div>
                                            <div class="progress progress-sm mb-1" style="height: 6px;">
                                                @php $pct = ($lvl->maks_berat > 0) ? ($lvl->berat_terpakai / $lvl->maks_berat)*100 : 0; @endphp
                                                <div class="progress-bar {{ $pct > 80 ? 'bg-danger' : 'bg-success' }}" style="width: {{ $pct }}%"></div>
                                            </div>
                                            <div class="d-flex justify-content-between font-bold small mt-1 mb-1">
                                                <span>Volume</span>
                                                <span class="text-info">{{ rtrim(rtrim(number_format($lvl->volume_terpakai, 2), '0'), '.') }} / {{ rtrim(rtrim(number_format($lvl->volume_maksimal, 2), '0'), '.') }} cm³</span>
                                            </div>
                                            <div class="progress progress-sm mb-1" style="height: 6px;">
                                                @php $pctVol = ($lvl->volume_maksimal > 0) ? ($lvl->volume_terpakai / $lvl->volume_maksimal)*100 : 0; @endphp
                                                <div class="progress-bar {{ $pctVol > 80 ? 'bg-danger' : 'bg-info' }}" style="width: {{ $pctVol }}%"></div>
                                            </div>
                                            <span class="small text-muted mt-1">Kapasitas Maksimal: {{ $lvl->maks_berat }} kg | Vol: {{ rtrim(rtrim(number_format($lvl->volume_maksimal, 2), '0'), '.') }} cm³</span>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </td>
                            <td class="text-center text-nowrap">
                                @php
                                    $adaIsiRak = $rak->levels->sum('berat_terpakai') > 0;
                                @endphp
                                <!-- Tombol Edit -->
                                <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#modalEditRak_{{ $rak->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <!-- Tombol Hapus -->
                                @if($adaIsiRak)
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="alert('Tidak dapat menghapus rak ini karena masih terdapat barang di dalamnya. Kosongkan rak terlebih dahulu!')"><i class="bi bi-trash"></i></button>
                                @else
                                    <form action="{{ route('supervisor.rak.delete', $rak->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus lokasi rak ini? Semua data level akan hilang secara permanen.');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Data lokasi rak belum ditambahkan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div id="pg-tabelRak" class="d-flex justify-content-end mt-2"></div>
        </div>
    </div>
</div>

<!-- Modal Tambah Rak -->
<div class="modal fade text-left" id="modalTambahRak" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header bg-light">
                <h5 class="modal-title font-bold text-success">Tambah Master Lokasi Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('supervisor.rak.store') }}" method="POST">
                @csrf
                <input type="hidden" name="nama_rak" value="-">
                <input type="hidden" name="status_rak" value="Aktif">
                <input type="hidden" name="keterangan" value="">

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 form-group mb-3">
                            <label class="font-semibold text-muted mb-1" id="label-kode-rak">Kode Rak</label>
                            <input type="text" name="kode_rak" class="form-control" required placeholder="Contoh: H1" id="input-kode-rak">
                        </div>
                        <div class="col-md-4 form-group mb-3">
                            <label class="font-semibold text-muted mb-1">Area Gudang</label>
                            <select name="area_gudang" id="select-area-gudang" class="form-select" required onchange="toggleAreaGudang()">
                                <option value="" disabled selected>-- Pilih Area --</option>
                                <option value="Indoor">Indoor</option>
                                <option value="Outdoor">Outdoor</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group mb-3">
                            <label class="font-semibold text-muted mb-1">Kategori Peruntukan</label>
                            <select name="kategori_peruntukan" class="form-select" required>
                                <option value="" disabled selected>-- Pilih Kategori --</option>
                                <option value="BAHAN_BAKU">Raw Material</option>
                                <option value="BARANG_JADI">Barang Casting</option>
                            </select>
                        </div>
                        <div class="col-md-12 form-group mb-3 d-none">
                            <input type="number" step="0.01" name="maks_cu" class="form-control" value="0">
                        </div>
                        
                        <div class="col-12 mt-3" id="section-pengaturan-level">
                            <div class="p-3 border rounded border-primary">
                                <h6 class="font-bold text-primary mb-3"><i class="bi bi-layers"></i> Pengaturan Level Rak</h6>
                                <div id="container-level">
                                    <div class="row mb-2 level-row align-items-end">
                                        <div class="col-md-2">
                                            <label class="small text-muted">Level</label>
                                            <input type="text" name="level_nama[]" class="form-control form-control-sm level-input" value="1" readonly>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="small text-muted">P (cm)</label>
                                            <input type="number" step="0.01" name="level_panjang[]" class="form-control form-control-sm level-input" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="small text-muted">L (cm)</label>
                                            <input type="number" step="0.01" name="level_lebar[]" class="form-control form-control-sm level-input" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="small text-muted">T (cm)</label>
                                            <input type="number" step="0.01" name="level_tinggi[]" class="form-control form-control-sm level-input" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="small text-muted">Maks Berat (Kg)</label>
                                            <input type="number" step="0.01" name="level_berat[]" class="form-control form-control-sm level-input" required>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="hapusLevel(this)" disabled><i class="bi bi-trash"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-primary mt-2" onclick="tambahLevelUI()"><i class="bi bi-plus"></i> Tambah Level</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4">Simpan Rak Baru</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleAreaGudang() {
        let area = document.getElementById('select-area-gudang').value;
        let sectionLevel = document.getElementById('section-pengaturan-level');
        let labelKodeRak = document.getElementById('label-kode-rak');
        let inputKodeRak = document.getElementById('input-kode-rak');
        let levelInputs = sectionLevel.querySelectorAll('.level-input');
        
        if (area === 'Outdoor') {
            sectionLevel.style.display = 'none';
            labelKodeRak.innerText = 'Nama Area / Lokasi';
            inputKodeRak.placeholder = 'Contoh: Area Lapangan A';
            
            levelInputs.forEach(input => {
                input.required = false;
                input.disabled = true;
            });
        } else {
            sectionLevel.style.display = 'block';
            labelKodeRak.innerText = 'Kode Rak';
            inputKodeRak.placeholder = 'Contoh: H1';
            
            levelInputs.forEach(input => {
                input.required = true;
                input.disabled = false;
            });
        }
    }
</script>

<!-- Modal Edit Rak (Untuk Semua Data) -->
@foreach($masterRak as $rak)
@php
    $adaIsi = $rak->levels->sum('berat_terpakai') > 0;
@endphp
<div class="modal fade text-left" id="modalEditRak_{{ $rak->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header bg-light">
                <h5 class="modal-title font-bold text-primary">Edit Master Lokasi: {{ $rak->kode_rak }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('supervisor.rak.update', $rak->id) }}" method="POST">
                @csrf @method('PUT')
                <input type="hidden" name="nama_rak" value="-">
                <input type="hidden" name="keterangan" value="">

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3 form-group mb-3">
                            <label class="font-semibold text-muted mb-1" id="label-kode-edit-{{$rak->id}}">{{ $rak->area_gudang == 'Outdoor' ? 'Nama Area / Lokasi' : 'Kode Rak' }}</label>
                            <input type="text" name="kode_rak" class="form-control" value="{{ $rak->kode_rak }}" required id="input-kode-edit-{{$rak->id}}" placeholder="{{ $rak->area_gudang == 'Outdoor' ? 'Contoh: Area Lapangan A' : 'Contoh: H1' }}">
                        </div>
                        <div class="col-md-3 form-group mb-3">
                            <label class="font-semibold text-muted mb-1">Area Gudang</label>
                            @if($adaIsi)
                                <input type="hidden" name="area_gudang" value="{{ $rak->area_gudang }}">
                            @endif
                            <select name="area_gudang" id="select-area-edit-{{$rak->id}}" class="form-select" required onchange="toggleAreaGudangEdit('{{$rak->id}}')" {{ $adaIsi ? 'disabled' : '' }}>
                                <option value="Indoor" {{ $rak->area_gudang == 'Indoor' ? 'selected' : '' }}>Indoor</option>
                                <option value="Outdoor" {{ $rak->area_gudang == 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
                            </select>
                        </div>
                        <div class="col-md-3 form-group mb-3">
                            <label class="font-semibold text-muted mb-1">Kategori</label>
                            @if($adaIsi)
                                <input type="hidden" name="kategori_peruntukan" value="{{ $rak->kategori_peruntukan }}">
                            @endif
                            <select name="kategori_peruntukan" class="form-select" required {{ $adaIsi ? 'disabled' : '' }}>
                                <option value="BAHAN_BAKU" {{ $rak->kategori_peruntukan == 'BAHAN_BAKU' ? 'selected' : '' }}>Raw Material</option>
                                <option value="BARANG_JADI" {{ $rak->kategori_peruntukan == 'BARANG_JADI' ? 'selected' : '' }}>Barang Casting</option>
                            </select>
                        </div>
                        <div class="col-md-3 form-group mb-3">
                            <label class="font-semibold text-muted mb-1">Status Rak</label>
                            @if($adaIsi)
                                <input type="hidden" name="status_rak" value="{{ $rak->status_rak }}">
                            @endif
                            <select name="status_rak" class="form-select border-primary" required {{ $adaIsi ? 'disabled' : '' }}>
                                <option value="Aktif" {{ $rak->status_rak == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Tidak Aktif" {{ $rak->status_rak == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="col-md-12 form-group mb-3 d-none">
                            <input type="number" step="0.01" name="maks_cu" class="form-control" value="{{ $rak->maks_cu ?? 0 }}">
                        </div>

                        <div class="col-12 mt-2" id="section-edit-level-{{$rak->id}}" style="{{ $rak->area_gudang == 'Outdoor' ? 'display: none;' : 'display: block;' }}">
                            <div class="p-3 border rounded border-primary">
                                <h6 class="font-bold text-primary mb-3"><i class="bi bi-layers"></i> Sesuaikan Kapasitas Level Rak</h6>
                                
                                <div id="container-edit-level-{{$rak->id}}">
                                    @foreach($rak->levels as $lvl)
                                    <div class="row mb-2 level-row align-items-end">
                                        <div class="col-md-2">
                                            <label class="small text-muted">Level</label>
                                            <input type="text" name="level_nama[]" class="form-control form-control-sm edit-level-input-{{$rak->id}}" value="{{ $lvl->nama_level }}" readonly title="Nama level tidak bisa diubah">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="small text-muted">P (cm)</label>
                                            <input type="number" step="0.01" name="level_panjang[]" class="form-control form-control-sm edit-level-input-{{$rak->id}}" value="{{ $lvl->panjang_level }}" {{ $rak->area_gudang == 'Outdoor' ? 'disabled' : 'required' }}>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="small text-muted">L (cm)</label>
                                            <input type="number" step="0.01" name="level_lebar[]" class="form-control form-control-sm edit-level-input-{{$rak->id}}" value="{{ $lvl->lebar_level }}" {{ $rak->area_gudang == 'Outdoor' ? 'disabled' : 'required' }}>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="small text-muted">T (cm)</label>
                                            <input type="number" step="0.01" name="level_tinggi[]" class="form-control form-control-sm edit-level-input-{{$rak->id}}" value="{{ $lvl->tinggi_level }}" {{ $rak->area_gudang == 'Outdoor' ? 'disabled' : 'required' }}>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="small text-muted">Maks Berat</label>
                                            <input type="number" step="0.01" name="level_berat[]" class="form-control form-control-sm edit-level-input-{{$rak->id}}" value="{{ $lvl->maks_berat }}" {{ $rak->area_gudang == 'Outdoor' ? 'disabled' : 'required' }}>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-sm btn-secondary w-100 disabled" title="Level sudah terbuat"><i class="bi bi-lock-fill"></i></button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-sm btn-primary mt-2" onclick="tambahLevelEditUI('{{$rak->id}}')"><i class="bi bi-plus"></i> Tambah Level Baru</button>
                                
                                <div class="mt-3 small text-muted">
                                    <i class="bi bi-info-circle-fill text-primary me-1"></i>Catatan: Nama level yang sudah ada dikunci untuk mengamankan stok. Anda bebas menambahkan level baru jika kapasitas rak ingin diperluas.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script>
    function tambahLevelUI() {
        let container = document.getElementById('container-level');
        let rowCount = container.querySelectorAll('.level-row').length + 1;
        let html = `
            <div class="row mb-2 level-row align-items-end">
                <div class="col-md-2">
                    <input type="text" name="level_nama[]" class="form-control form-control-sm level-input" value="${rowCount}" readonly>
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" name="level_panjang[]" class="form-control form-control-sm level-input" placeholder="P(cm)" required>
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" name="level_lebar[]" class="form-control form-control-sm level-input" placeholder="L(cm)" required>
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" name="level_tinggi[]" class="form-control form-control-sm level-input" placeholder="T(cm)" required>
                </div>
                <div class="col-md-3">
                    <input type="number" step="0.01" name="level_berat[]" class="form-control form-control-sm level-input" placeholder="Kg" required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="hapusLevel(this)"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }
    
    function tambahLevelEditUI(rakId) {
        let container = document.getElementById('container-edit-level-' + rakId);
        let rowCount = container.querySelectorAll('.level-row').length + 1;
        let html = `
            <div class="row mb-2 level-row align-items-end mt-2">
                <div class="col-md-2">
                    <input type="text" name="level_nama[]" class="form-control form-control-sm edit-level-input-${rakId}" value="${rowCount}" readonly>
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" name="level_panjang[]" class="form-control form-control-sm edit-level-input-${rakId}" placeholder="P(cm)" required>
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" name="level_lebar[]" class="form-control form-control-sm edit-level-input-${rakId}" placeholder="L(cm)" required>
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" name="level_tinggi[]" class="form-control form-control-sm edit-level-input-${rakId}" placeholder="T(cm)" required>
                </div>
                <div class="col-md-3">
                    <input type="number" step="0.01" name="level_berat[]" class="form-control form-control-sm edit-level-input-${rakId}" placeholder="Kg" required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="hapusLevel(this)"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }

    function toggleAreaGudangEdit(rakId) {
        let area = document.getElementById('select-area-edit-' + rakId).value;
        let sectionLevel = document.getElementById('section-edit-level-' + rakId);
        let labelKodeRak = document.getElementById('label-kode-edit-' + rakId);
        let inputKodeRak = document.getElementById('input-kode-edit-' + rakId);
        let levelInputs = document.querySelectorAll('.edit-level-input-' + rakId);
        
        if (area === 'Outdoor') {
            sectionLevel.style.display = 'none';
            labelKodeRak.innerText = 'Nama Area / Lokasi';
            inputKodeRak.placeholder = 'Contoh: Area Lapangan A';
            
            levelInputs.forEach(input => {
                input.required = false;
                // input.disabled = true; // Wait, for old levels we set them to disabled if outdoor so they don't submit. Let's do it here.
                if (input.name !== 'level_nama[]' || !input.readOnly) {
                    // For the existing names they are readonly. Disabling them is fine.
                    input.disabled = true;
                } else {
                    input.disabled = true; // Actually disable all
                }
            });
        } else {
            sectionLevel.style.display = 'block';
            labelKodeRak.innerText = 'Kode Rak';
            inputKodeRak.placeholder = 'Contoh: H1';
            
            levelInputs.forEach(input => {
                input.required = true;
                input.disabled = false;
            });
        }
    }

    function hapusLevel(btn) {
        btn.closest('.level-row').remove();
    }

    function initPagination(tableId, rowClass, paginationId, rowsPerPage = 10) {
        let currentPage = 1;
        window['renderPage_' + tableId] = function(page) {
            currentPage = page;
            let rows = Array.from(document.querySelectorAll(`#${tableId} tbody tr.${rowClass}`));
            let totalPages = Math.ceil(rows.length / rowsPerPage) || 1;
            if(currentPage > totalPages) currentPage = totalPages;
            let start = (currentPage - 1) * rowsPerPage;
            let end = start + rowsPerPage;
            
            rows.forEach(r => r.style.display = 'none');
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
        initPagination('tabelRak', 'paginated-row-rak', 'pg-tabelRak');
    });
</script>
@endsection