@extends('layouts.app')

@section('content')
<style>
    .table-scrollable { max-height: 280px; overflow-y: auto; }
    .table-scrollable .sticky-top th { position: sticky; top: 0; z-index: 10; box-shadow: 0 1px 2px rgba(0,0,0,0.1); }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: var(--bs-secondary-bg); border-radius: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 4px; }
</style>

<div class="page-heading mb-4">
    <h3 class="font-bold text-body mb-1">Penentuan Lokasi Plotting</h3>
</div>

<div class="page-content">
    @if(session('success'))
    <div class="alert alert-light-success border-0 shadow-sm p-3 mb-4"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-light-danger border-0 shadow-sm p-3 mb-4"><i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px; border-left: 4px solid #198754 !important;">
        <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title text-success font-bold mb-0"><i class="bi bi-layers-half me-2"></i>Penentuan Lokasi Plotting (Smart Filter)</h5>
                <p class="text-muted small mb-0">Pilih Rak dan Level dengan spesifikasi yang telah diatur oleh SPV.</p>
            </div>
            <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalRiwayatPlotting">
                <i class="bi bi-clock-history me-1"></i> Riwayat Plotting
            </button>
        </div>
        <div class="card-body px-4 pb-4">
            <div class="table-scrollable custom-scrollbar">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                    <thead class="table-secondary sticky-top">
                        <tr>
                            <th>MATERIAL</th>
                            <th>PART NO</th>
                            <th>KATEGORI</th>
                            <th>QTY/BERAT</th>
                            <th>RAK TERSEDIA</th>
                            <th>PILIHAN LEVEL</th>
                            <th>AKSI KIRIM</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($antreanSpv as $antrean)
                    @php
                        // Kalkulasi berat per satuan (pcs)
                        $beratPerPcs = $antrean->qty > 0 ? ($antrean->berat_barang / $antrean->qty) : 0;
                    @endphp
                    <form action="{{ route('foreman.penataan.simpan', $antrean->id) }}" method="POST" id="form-plot-{{ $antrean->id }}">
                        @csrf
                    </form>
                    <tr>
                        <td class="font-bold text-body">{{ $antrean->nama_barang }}</td>
                        <td>
                            <span class="badge bg-body-tertiary text-body border">{{ $antrean->nomor_part }}</span>
                            @if($antrean->kategori == 'barang_jadi' && !empty($antrean->batch_no) && $antrean->batch_no != '-')
                                <br><span class="badge bg-light-secondary text-body border mt-1 fw-normal" style="font-size: 11px;"><i class="bi bi-upc-scan me-1"></i>Batch: {{ $antrean->batch_no }}</span>
                            @elseif($antrean->kategori == 'bahan_baku')
                                <br><span class="badge bg-light-secondary text-body border mt-1 fw-normal" style="font-size: 11px;">Batch: -</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-body-secondary text-info border border-info">
                                @if($antrean->kategori == 'bahan_baku')
                                    RAW MATERIAL
                                @elseif($antrean->kategori == 'barang_jadi')
                                    BARANG CASTING
                                @else
                                    {{ strtoupper(str_replace('_', ' ', $antrean->kategori)) }}
                                @endif
                            </span>
                        </td>
                        <td>
                            <span class="font-bold text-primary">{{ $antrean->qty }}</span> {{ strtoupper($antrean->satuan) }}<br>
                            <small class="text-muted">{{ $antrean->berat_barang }} Kg ({{ round($beratPerPcs, 2) }} Kg/{{ $antrean->satuan }})</small>
                            @if($antrean->volume > 0)
                                <br><small class="text-info"><i class="bi bi-box-seam me-1"></i>{{ round($antrean->volume, 2) }} cm³/unit</small>
                            @endif
                        </td>
                        <td id="td-rak-{{ $antrean->id }}">
                            @if($antrean->kategori == 'bahan_baku')
                                <select class="form-select form-select-sm border-primary mb-1 area-select" onchange="filterRakByArea(this, '{{ $antrean->id }}')" style="width: 140px;" required>
                                    <option value="" disabled selected>-- Pilih Area --</option>
                                    <option value="Indoor">Indoor</option>
                                    <option value="Outdoor">Outdoor</option>
                                </select>
                            @endif
                            <select name="rak_id" id="rak-select-{{ $antrean->id }}" form="form-plot-{{ $antrean->id }}" class="form-select form-select-sm border-success zona-select" onchange="updateLevelDropdown(this, '{{ $antrean->id }}', {{ $beratPerPcs }}, {{ $antrean->volume ?? 0 }})" style="width: 140px; {{ $antrean->kategori == 'bahan_baku' ? 'display:none;' : '' }}" required>
                                <option value="" disabled selected class="default-rak-option">-- Pilih Rak --</option>
                                @foreach($masterRak as $rak)
                                    @if(($antrean->kategori == 'bahan_baku' && $rak->kategori_peruntukan == 'BAHAN_BAKU') ||
                                        ($antrean->kategori == 'barang_jadi' && $rak->kategori_peruntukan == 'BARANG_JADI'))
                                        
                                        @php
                                            $rakBisaDipilih = false;
                                            $levelData = [];

                                            if ($rak->area_gudang == 'Outdoor') {
                                                $rakBisaDipilih = true;
                                                $levelData = [['nama_level' => '1', 'sisa_aktual' => 999999, 'maks_berat' => 999999, 'berat_terpakai' => 0]];
                                            } else {
                                                foreach($rak->levels as $lvl) {
                                                    $sisaAktual = $lvl->sisa_aktual ?? ($lvl->maks_berat - $lvl->berat_terpakai);
                                                    $sisaAktual = round($sisaAktual, 2);
                                                    
                                                    if ($sisaAktual >= round($beratPerPcs, 2)) {
                                                        $rakBisaDipilih = true;
                                                    }
                                                }
                                                $levelData = $rak->levels;
                                            }
                                        @endphp

                                        @if($rakBisaDipilih)
                                            <option value="{{ $rak->id }}" class="rak-option" data-area="{{ $rak->area_gudang }}" data-levels="{{ json_encode($levelData) }}">
                                                {{ $rak->area_gudang == 'Outdoor' ? 'Area ' . $rak->kode_rak : 'Rak ' . $rak->kode_rak }}
                                            </option>
                                        @endif

                                    @endif
                                @endforeach
                            </select>
                        </td>
                        <td id="td-level-{{ $antrean->id }}">
                            <select name="level_pilihan" form="form-plot-{{ $antrean->id }}" id="level-select-{{ $antrean->id }}" class="form-select form-select-sm border-primary level-select" style="min-width: 120px;" required>
                                <option value="" disabled selected>Pilih Lvl</option>
                            </select>
                        </td>
                        <td>
                            <button type="submit" form="form-plot-{{ $antrean->id }}" class="btn btn-sm btn-success px-3"><i class="bi bi-send-fill"></i></button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-3 text-muted">Tidak ada antrean.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Riwayat Plotting -->
<div class="modal fade" id="modalRiwayatPlotting" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-body-secondary">
                <h6 class="modal-title font-bold text-body"><i class="bi bi-layers-half text-success me-2"></i>Riwayat Plotting Lokasi (Foreman)</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 text-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0" style="font-size: 0.85rem;">
                        <thead class="table-dark">
                            <tr><th>WAKTU PLOTTING</th><th>MATERIAL (PART)</th><th>RAK TUJUAN</th><th>LEVEL</th></tr>
                        </thead>
                        <tbody>
                            @foreach($riwayatPlotting as $riw)
                            <tr>
                                <td class="font-bold text-body">{{ $riw->updated_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
                                <td>{{ $riw->nama_barang }} <span class="text-muted small">({{ $riw->nomor_part }})</span></td>
                                <td class="text-success font-bold">Rak {{ $riw->zonasi_rak }}</td>
                                <td>Level {{ $riw->level_rak }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function filterRakByArea(selectArea, formId) {
        let selectedArea = selectArea.value;
        let selectRak = document.getElementById(`rak-select-${formId}`);
        let levelSelect = document.getElementById(`level-select-${formId}`);
        let tdRak = document.getElementById(`td-rak-${formId}`);
        let tdLevel = document.getElementById(`td-level-${formId}`);
        let defaultRakOption = selectRak.querySelector('.default-rak-option');
        
        // Reset Rak and Level select
        selectRak.value = "";
        levelSelect.innerHTML = '<option value="" disabled selected>Pilih Lvl</option>';
        
        if (selectedArea) {
            selectRak.style.display = 'block';
            Array.from(selectRak.options).forEach(option => {
                if (option.value === "") return; // Skip placeholder
                if (option.getAttribute('data-area') === selectedArea) {
                    option.hidden = false;
                    option.disabled = false;
                } else {
                    option.hidden = true;
                    option.disabled = true;
                }
            });

            if (selectedArea === 'Outdoor') {
                tdLevel.appendChild(selectRak);
                levelSelect.style.display = 'none';
                levelSelect.required = false;
                levelSelect.innerHTML = '<option value="1" selected>Lantai Area</option>';
                if (defaultRakOption) defaultRakOption.text = '-- Pilih Area --';
            } else {
                tdRak.appendChild(selectRak);
                levelSelect.style.display = 'block';
                levelSelect.required = true;
                if (defaultRakOption) defaultRakOption.text = '-- Pilih Rak --';
            }
        } else {
            selectRak.style.display = 'none';
        }
    }

    function updateLevelDropdown(selectElement, formId, beratPerPcs, volumePerPcs = 0) {
        let levelSelect = document.getElementById(`level-select-${formId}`);
        levelSelect.innerHTML = '<option value="" disabled selected>Pilih Lvl</option>';
        
        let selectedOption = selectElement.options[selectElement.selectedIndex];
        if(!selectedOption.value) return;

        let areaGudang = selectedOption.getAttribute('data-area');
        let levelsData = selectedOption.getAttribute('data-levels');
        if(levelsData) {
            let levels = JSON.parse(levelsData);
            levels.forEach(lvl => {
                let sisaKg = lvl.sisa_aktual !== undefined ? lvl.sisa_aktual : (lvl.maks_berat - lvl.berat_terpakai);
                let sisaVol = lvl.sisa_volume_aktual !== undefined ? lvl.sisa_volume_aktual : (lvl.volume_maksimal - lvl.volume_terpakai);
                
                // Pembulatan angka desimal panjang agar tampilan bersih
                sisaKg = Math.round(sisaKg * 100) / 100;
                sisaVol = Math.round(sisaVol * 100) / 100;
                let beratPcsBulat = Math.round(beratPerPcs * 100) / 100;
                let volumePcsBulat = Math.round(volumePerPcs * 100) / 100;

                let option = document.createElement('option');
                option.value = lvl.nama_level;
                
                if (lvl.nama_level === '1' && areaGudang === 'Outdoor') {
                    option.text = 'Lantai Area';
                    option.selected = true;
                } else {
                    // Evaluasi ketat kapasitas
                    if (sisaKg <= 0 || (volumePcsBulat > 0 && sisaVol <= 0)) {
                        option.disabled = true;
                        option.text = `Lvl ${lvl.nama_level} - PENUH`;
                    } else if (sisaKg < beratPcsBulat || (volumePcsBulat > 0 && sisaVol < volumePcsBulat)) {
                        option.disabled = true;
                        option.text = `Lvl ${lvl.nama_level} - TIDAK MUAT`;
                    } else {
                        option.text = `Lvl ${lvl.nama_level} (Sisa ${sisaKg}Kg, ${sisaVol}cm³)`;
                    }
                }
                
                levelSelect.appendChild(option);
            });
        }
    }
</script>
@endsection