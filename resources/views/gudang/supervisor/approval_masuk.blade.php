@extends('layouts.app')

@section('content')
<div class="page-heading mb-4">
    <h3 class="font-bold text-body mb-1">Approval Barang Masuk</h3>
</div>

<div class="page-content spv-dashboard">
    @if(session('success'))
    <div class="alert alert-light-success border-0 shadow-sm d-flex align-items-center p-3 mb-4" style="border-radius: 8px;">
        <i class="bi bi-check-circle-fill me-3 fs-5 text-success"></i>
        <div class="small text-body font-semibold">{{ session('success') }}</div>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-light-danger border-0 shadow-sm p-3 mb-4"><i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px; border-left: 4px solid #435ebe !important;">
        <div class="card-header bg-transparent pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
            <h5 class="font-bold text-primary mb-0"><i class="bi bi-box-arrow-in-down me-2"></i>Antrean Persetujuan Barang Masuk</h5>
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalRiwayatAccMasuk">
                <i class="bi bi-check-circle-fill me-1"></i> Riwayat ACC Anda
            </button>
        </div>
        <div class="card-body px-4 pb-4 mt-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th>NO</th>
                            <th>MATERIAL</th>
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
                            <td class="font-bold text-body">
                                {{ $item->nama_barang }}
                                @if(!empty($item->batch_no) && $item->batch_no != '-')
                                    <br><span class="badge bg-light-secondary text-secondary border mt-1 fw-normal" style="font-size: 11px;"><i class="bi bi-upc-scan"></i> Batch: {{ $item->batch_no }}</span>
                                @endif
                            </td>
                            <td class="col-hide-sm"><span class="badge bg-body-tertiary text-body border">{{ $item->nomor_part }}</span></td>
                            
                            <!-- Bagian manipulasi teks kategori tanpa mengubah database -->
                            <td class="col-hide-sm">
                                <span class="badge bg-light-info text-info">
                                    @if(strtolower($item->kategori) == 'barang_jadi' || strtolower($item->kategori) == 'barang jadi')
                                        BARANG CASTING
                                    @elseif(strtolower($item->kategori) == 'bahan_baku' || strtolower($item->kategori) == 'bahan baku')
                                        RAW MATERIAL
                                    @else
                                        {{ strtoupper($item->kategori) }}
                                    @endif
                                </span>
                            </td>
                            
                            <td><h6 class="mb-0 text-primary">{{ $item->qty }} <span class="small font-normal text-muted">{{ strtoupper($item->satuan) }}</span></h6></td>
                            <td class="text-center">
                                <form action="{{ route('supervisor.approve_masuk', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success px-2 me-1"><i class="bi bi-check-lg"></i></button>
                                </form>
                                <button type="button" class="btn btn-sm btn-danger px-2" data-bs-toggle="modal" data-bs-target="#modalTolakMasuk{{ $item->id }}"><i class="bi bi-x-lg"></i></button>
                            </td>
                        </tr>

                        <!-- Modal Tolak Masuk -->
                        <div class="modal fade" id="modalTolakMasuk{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-body-secondary">
                                        <h6 class="modal-title font-bold text-body">Tolak & Minta Revisi</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('supervisor.reject_masuk', $item->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body text-start">
                                            <p class="small text-muted mb-2">Kembalikan <b>{{ $item->nama_barang }}</b> ke Foreman.</p>
                                            <label class="small font-semibold mb-1">Catatan / Alasan Penolakan <span class="text-danger">*</span></label>
                                            <textarea name="catatan" class="form-control" rows="3" required placeholder="Contoh: Qty salah, harap cek ulang SPK..."></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-danger btn-sm">Tolak & Kembalikan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr><td colspan="6" class="text-center py-3 text-muted">Tidak ada permohonan barang masuk saat ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Riwayat ACC Masuk -->
<div class="modal fade" id="modalRiwayatAccMasuk" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-body-secondary">
                <h6 class="modal-title font-bold text-body"><i class="bi bi-box-arrow-in-down text-primary me-2"></i>Histori Persetujuan Anda</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0">
                        <thead class="table-dark">
                            <tr><th>WAKTU ACC ANDA</th><th>MATERIAL (PART & BATCH)</th><th>QTY</th><th>KEPUTUSAN</th></tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatAccMasuk as $riw)
                            <tr>
                                <td class="font-bold text-body">{{ $riw->waktu->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
                                <td class="text-body">
                                    {{ $riw->item->nama_barang }} 
                                    <br><span class="text-muted small">Part: {{ $riw->item->nomor_part ?? '-' }} | Batch: {{ $riw->item->batch_no ?? '-' }}</span>
                                </td>
                                <td class="text-primary font-bold">{{ $riw->item->qty_awal ?? $riw->item->qty }} {{ strtoupper($riw->item->satuan) }}</td>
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
@endsection