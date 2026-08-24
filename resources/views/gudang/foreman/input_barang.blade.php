@extends('layouts.app')

@section('content')
<div class="page-heading mb-4">
    <h3 class="font-bold text-body mb-1">Input Barang Masuk</h3>
</div>

<div class="page-content">
    @if(session('success'))
    <div class="alert alert-light-success border-0 shadow-sm p-3 mb-4"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
    @endif
    @if ($errors->any())
    <div class="alert alert-danger shadow-sm border-0 mb-4">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- SECTION: DAFTAR REVISI -->
    @if(isset($dataRevisi) && $dataRevisi->count() > 0)
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px; border-left: 4px solid #ffc107 !important;">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <h5 class="card-title text-warning font-bold mb-0"><i class="bi bi-exclamation-triangle-fill me-2"></i>Data Butuh Revisi (Ditolak SPV)</h5>
            <p class="text-muted small mb-0 mt-1">Perbaiki data di bawah ini dan ajukan ulang ke Supervisor.</p>
        </div>
        <div class="card-body px-4 pb-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th>MATERIAL</th>
                            <th>KATEGORI</th>
                            <th>QTY</th>
                            <th>CATATAN SPV</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataRevisi as $rev)
                        <tr>
                            <td class="font-bold text-body">
                                {{ $rev->nama_barang }} <br>
                                <span class="small text-muted">Part: {{ $rev->nomor_part }} | Batch: {{ $rev->batch_no ?? '-' }}</span>
                            </td>
                            <td>{{ $rev->kategori == 'bahan_baku' ? 'RAW MATERIAL' : 'BARANG CASTING' }}</td>
                            <td>{{ $rev->qty }} {{ strtoupper($rev->satuan) }}</td>
                            <td class="text-danger font-semibold">{{ $rev->catatan_penolakan ?? 'Perlu perbaikan data' }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalRevisiMasuk{{ $rev->id }}">
                                    <i class="bi bi-pencil-square"></i> Revisi
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Form Revisi -->
                        <div class="modal fade" id="modalRevisiMasuk{{ $rev->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-body-secondary">
                                        <h6 class="modal-title font-bold text-body">Revisi Barang Masuk</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('foreman.revisi_masuk', $rev->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body text-start">
                                            <div class="mb-3">
                                                <label class="small font-semibold mb-1">Kategori <span class="text-danger">*</span></label>
                                                <select name="kategori" class="form-select kategori-revisi" required onchange="toggleRevisiCasting(this, {{ $rev->id }})">
                                                    <option value="bahan_baku" {{ $rev->kategori == 'bahan_baku' ? 'selected' : '' }}>Raw Material</option>
                                                    <option value="barang_jadi" {{ $rev->kategori == 'barang_jadi' ? 'selected' : '' }}>Barang Casting</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="small font-semibold mb-1">Nama Barang <span class="text-danger">*</span></label>
                                                <input type="text" name="nama_barang" class="form-control" value="{{ $rev->nama_barang }}" required>
                                            </div>
                                            
                                            <div class="row casting-fields-revisi-{{ $rev->id }}" style="display: {{ $rev->kategori == 'barang_jadi' ? 'flex' : 'none' }};">
                                                <div class="col-md-6 mb-3">
                                                    <label class="small font-semibold mb-1">Nomor Part</label>
                                                    <input type="text" name="nomor_part" class="form-control input-part-revisi-{{ $rev->id }}" value="{{ $rev->nomor_part }}">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="small font-semibold mb-1">Batch No</label>
                                                    <input type="text" name="batch_no" class="form-control input-batch-revisi-{{ $rev->id }}" value="{{ $rev->batch_no }}">
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label class="small font-semibold mb-1">P (cm)</label>
                                                    <input type="number" step="0.01" name="panjang" class="form-control input-dim-revisi-{{ $rev->id }}" value="{{ $rev->panjang }}" oninput="hitungVolumeRevisi({{ $rev->id }})">
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label class="small font-semibold mb-1">L (cm)</label>
                                                    <input type="number" step="0.01" name="lebar" class="form-control input-dim-revisi-{{ $rev->id }}" value="{{ $rev->lebar }}" oninput="hitungVolumeRevisi({{ $rev->id }})">
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label class="small font-semibold mb-1">T (cm)</label>
                                                    <input type="number" step="0.01" name="tinggi" class="form-control input-dim-revisi-{{ $rev->id }}" value="{{ $rev->tinggi }}" oninput="hitungVolumeRevisi({{ $rev->id }})">
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <label class="small font-semibold mb-1">Vol (cm³)</label>
                                                    <input type="text" id="volume-revisi-{{ $rev->id }}" class="form-control bg-light" value="{{ $rev->volume }}" readonly>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <label class="small font-semibold mb-1">Qty <span class="text-danger">*</span></label>
                                                    <input type="number" name="qty" class="form-control" value="{{ $rev->qty }}" required>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label class="small font-semibold mb-1">Satuan <span class="text-danger">*</span></label>
                                                    <input type="text" name="satuan" class="form-control" value="{{ $rev->satuan }}" required>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label class="small font-semibold mb-1">Total Berat (Kg)<span class="text-danger">*</span></label>
                                                    <input type="number" name="berat_barang" class="form-control" value="{{ $rev->berat_barang }}" required>
                                                </div>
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

    <!-- SECTION: INPUT BARANG BARU -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;" id="input_barang">
        <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title text-body font-bold mb-0"><i class="bi bi-box-arrow-in-down text-primary me-2"></i>Registrasi Input Barang Masuk</h5>
                <p class="text-subtitle text-muted small mb-0">Gunakan form ini untuk mendaftarkan barang baru ke sistem antrean verifikasi SPV.</p>
            </div>
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalRiwayatInput">
                <i class="bi bi-clock-history me-1"></i> Riwayat Input
            </button>
        </div>
        <div class="card-body px-4 pb-4">
            <form action="{{ route('foreman.master_barang.store') }}" method="POST">
                @csrf
                <div class="row">
                    <!-- Kategori -->
                    <div class="col-md-12 mb-3">
                        <label class="small font-semibold mb-1">Pilih Kategori Kebutuhan <span class="text-danger">*</span></label>
                        <select name="kategori" id="kategoriSelect" class="form-select border-primary" required onchange="toggleCastingFields()">
                            <option value="" disabled selected>-- Silakan Pilih Kategori Terlebih Dahulu --</option>
                            <option value="bahan_baku">Raw Material</option>
                            <option value="barang_jadi">Barang Casting</option>
                        </select>
                    </div>

                    <!-- Nama Barang -->
                    <div class="col-md-12 mb-3" id="namaBarangContainer">
                        <label class="small font-semibold mb-1">Nama Barang / Material <span class="text-danger">*</span></label>
                        <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Plate Besi Baja" required>
                    </div>
                    
                    <!-- Khusus Casting: Nomor Part & Batch No -->
                    <div class="col-md-6 mb-3 casting-fields" style="display: none;">
                        <label class="small font-semibold mb-1 text-primary">Nomor Part / Model ID <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_part" id="nomorPartInput" class="form-control" placeholder="Contoh: PN-9982X">
                    </div>
                    <div class="col-md-6 mb-3 casting-fields" style="display: none;">
                        <label class="small font-semibold mb-1 text-primary">Batch No <span class="text-danger">*</span></label>
                        <input type="text" name="batch_no" id="batchNoInput" class="form-control" placeholder="Contoh: BATCH-001">
                    </div>
                    <div class="col-md-12 mb-3 casting-fields" style="display: none;">
                        <label class="small font-semibold mb-1 text-primary">Dimensi Unit Penyimpanan (Kardus/Box/Pallet) <span class="text-danger">*</span></label>
                        <div class="row">
                            <div class="col-md-3">
                                <input type="number" step="0.01" name="panjang" id="inputPanjang" class="form-control" placeholder="Panjang (cm)" oninput="hitungVolumeUtama()">
                            </div>
                            <div class="col-md-3">
                                <input type="number" step="0.01" name="lebar" id="inputLebar" class="form-control" placeholder="Lebar (cm)" oninput="hitungVolumeUtama()">
                            </div>
                            <div class="col-md-3">
                                <input type="number" step="0.01" name="tinggi" id="inputTinggi" class="form-control" placeholder="Tinggi (cm)" oninput="hitungVolumeUtama()">
                            </div>
                            <div class="col-md-3">
                                <input type="text" id="inputVolume" class="form-control bg-light text-primary font-bold" placeholder="Volume (cm³)" readonly>
                            </div>
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-info-circle text-info"></i> Dimensi 1 unit penyimpanan utuh, misal: 1 kardus. Volume dihitung otomatis.</small>
                    </div>

                    <!-- Detail Kuantitas -->
                    <div class="col-md-4 mb-3">
                        <label class="small font-semibold mb-1">Volume Kuantitas Aktual <span class="text-danger">*</span></label>
                        <input type="number" name="qty" class="form-control" placeholder="0" min="1" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="small font-semibold mb-1">Satuan <span class="text-danger">*</span></label>
                        <select name="satuan" class="form-select" required>
                            <option value="pcs">Pcs</option> 
                            <option value="liter">Liter</option> 
                            <option value="lusin">Lusin</option> 
                            <option value="pack">Pack</option> 
                            <option value="ton">Ton</option> 
                            <option value="kuintal">Kuintal</option> 
                            <option value="ons">Ons</option>
                            <option value="kg">Kg</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="small font-semibold mb-1">Total Berat Keseluruhan (Kg)<span class="text-danger">*</span></label>
                       <input type="number" name="berat_barang" class="form-control" placeholder="Masukkan total berat..." required>
                       <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-info-circle text-info"></i> Masukkan berat total keseluruhan barang. Misal: 10 pcs dengan total berat 50 Kg, input angka 50.</small>
                    </div>

                    <div class="col-12 text-end mt-2">
                        <button type="submit" class="btn btn-primary font-semibold px-4"><i class="bi bi-cloud-arrow-up-fill me-1"></i> Ajukan Masuk Dokumen</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Riwayat Input -->
<div class="modal fade" id="modalRiwayatInput" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-body-secondary">
                <h6 class="modal-title font-bold text-body"><i class="bi bi-box-arrow-in-down text-primary me-2"></i>Riwayat Histori Input Barang</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0" style="font-size: 0.85rem;">
                        <thead class="table-dark">
                            <tr><th>WAKTU INPUT</th><th>MATERIAL (PART & BATCH)</th><th>KATEGORI</th><th>QTY</th><th>BERAT</th></tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatInput as $riw)
                            <tr>
                                <td class="font-bold text-body">
                                    {{ $riw->created_at ? $riw->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '-' }} WIB
                                </td>
                                <td class="text-body">
                                    {{ $riw->nama_barang }} 
                                    @if($riw->kategori == 'barang_jadi')
                                        <br><span class="text-muted small">Part: {{ $riw->nomor_part ?? '-' }} | Batch: {{ $riw->batch_no ?? '-' }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($riw->kategori == 'bahan_baku') Raw Material
                                    @elseif($riw->kategori == 'barang_jadi') Barang Casting
                                    @else {{ str_replace('_', ' ', strtoupper($riw->kategori)) }}
                                    @endif
                                </td>
                                <td class="text-primary font-bold">{{ $riw->qty }} {{ strtoupper($riw->satuan) }}</td>
                                <td class="text-success font-bold">{{ $riw->berat_barang }} Kg</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted">Belum ada data riwayat input.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // JS Untuk Form Input Utama
    function toggleCastingFields() {
        const kategori = document.getElementById('kategoriSelect').value;
        const castingFields = document.querySelectorAll('.casting-fields');
        const partNoInput = document.getElementById('nomorPartInput');
        const batchNoInput = document.getElementById('batchNoInput');

        if (kategori === 'barang_jadi') {
            castingFields.forEach(el => el.style.display = 'block');
            partNoInput.setAttribute('required', 'required');
            batchNoInput.setAttribute('required', 'required');
            document.getElementById('inputPanjang').setAttribute('required', 'required');
            document.getElementById('inputLebar').setAttribute('required', 'required');
            document.getElementById('inputTinggi').setAttribute('required', 'required');
        } else {
            castingFields.forEach(el => el.style.display = 'none');
            partNoInput.removeAttribute('required');
            batchNoInput.removeAttribute('required');
            partNoInput.value = ''; 
            batchNoInput.value = ''; 
            document.getElementById('inputPanjang').removeAttribute('required');
            document.getElementById('inputLebar').removeAttribute('required');
            document.getElementById('inputTinggi').removeAttribute('required');
            document.getElementById('inputPanjang').value = '';
            document.getElementById('inputLebar').value = '';
            document.getElementById('inputTinggi').value = '';
            document.getElementById('inputVolume').value = '';
        }
    }
    
    function hitungVolumeUtama() {
        let p = parseFloat(document.getElementById('inputPanjang').value) || 0;
        let l = parseFloat(document.getElementById('inputLebar').value) || 0;
        let t = parseFloat(document.getElementById('inputTinggi').value) || 0;
        document.getElementById('inputVolume').value = (p * l * t).toFixed(2);
    }
    
    function hitungVolumeRevisi(id) {
        let inputs = document.querySelectorAll('.input-dim-revisi-' + id);
        if(inputs.length >= 3) {
            let p = parseFloat(inputs[0].value) || 0;
            let l = parseFloat(inputs[1].value) || 0;
            let t = parseFloat(inputs[2].value) || 0;
            document.getElementById('volume-revisi-' + id).value = (p * l * t).toFixed(2);
        }
    }

    // JS Untuk Form Revisi Modal
    function toggleRevisiCasting(selectElement, id) {
        const kategori = selectElement.value;
        const castingFields = document.querySelector('.casting-fields-revisi-' + id);
        const partNoInput = document.querySelector('.input-part-revisi-' + id);
        const batchNoInput = document.querySelector('.input-batch-revisi-' + id);

        const dimInputs = document.querySelectorAll('.input-dim-revisi-' + id);

        if (kategori === 'barang_jadi') {
            castingFields.style.display = 'flex';
            partNoInput.setAttribute('required', 'required');
            batchNoInput.setAttribute('required', 'required');
            dimInputs.forEach(el => el.setAttribute('required', 'required'));
        } else {
            castingFields.style.display = 'none';
            partNoInput.removeAttribute('required');
            batchNoInput.removeAttribute('required');
            dimInputs.forEach(el => el.removeAttribute('required'));
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        toggleCastingFields();
    });
</script>
@endsection