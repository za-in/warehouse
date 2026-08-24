@extends('layouts.app')

@section('content')
<div class="page-heading mb-4">
    <h3 class="font-bold text-body mb-1">Approval Barang Keluar</h3>
</div>

<div class="page-content spv-dashboard">
    @if(session('success'))
    <div class="alert alert-light-success border-0 shadow-sm p-3 mb-4"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-light-danger border-0 shadow-sm p-3 mb-4"><i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px; border-left: 4px solid #dc3545 !important;">
        <div class="card-header bg-transparent pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
            <h5 class="font-bold text-danger mb-0"><i class="bi bi-box-arrow-up me-2"></i>Antrean Persetujuan Barang Keluar</h5>
            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalRiwayatAccKeluar">
                <i class="bi bi-check-circle-fill me-1"></i> Riwayat ACC Anda
            </button>
        </div>
        <div class="card-body px-4 pb-4 mt-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th>NO</th>
                            <th>NAMA MATERIAL</th>
                            <th class="col-hide-sm">NAMA PERUSAHAAN</th>
                            <th>JUMLAH</th>
                            <th class="col-hide-sm">TANGGAL</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataKeluarPending as $index => $keluar)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="font-bold text-body">{{ $keluar->nama_barang }}</td>
                            <td class="col-hide-sm">{{ $keluar->pemohon }}</td>
                            <td><h6 class="mb-0 text-danger">{{ $keluar->jumlah_keluar }}</h6></td>
                            <td class="col-hide-sm">{{ $keluar->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center">
                                <form action="{{ route('supervisor.approve_keluar', $keluar->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success px-2 me-1"><i class="bi bi-check-lg"></i></button>
                                </form>
                                <button type="button" class="btn btn-sm btn-danger px-2" data-bs-toggle="modal" data-bs-target="#modalTolakKeluar{{ $keluar->id }}"><i class="bi bi-x-lg"></i></button>
                            </td>
                        </tr>

                        <!-- Modal Tolak Keluar -->
                        <div class="modal fade" id="modalTolakKeluar{{ $keluar->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-body-secondary">
                                        <h6 class="modal-title font-bold text-body">Tolak & Minta Revisi</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('supervisor.reject_keluar', $keluar->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body text-start">
                                            <p class="small text-muted mb-2">Kembalikan request <b>{{ $keluar->nama_barang }}</b> ke Foreman.</p>
                                            <label class="small font-semibold mb-1">Catatan Penolakan <span class="text-danger">*</span></label>
                                            <textarea name="catatan" class="form-control" rows="3" required placeholder="Contoh: Stok tidak cukup, kurangi qty..."></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-danger btn-sm">Tolak & Kembalikan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr><td colspan="6" class="text-center py-3 text-muted">Tidak ada permohonan barang keluar saat ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Riwayat ACC Keluar -->
<div class="modal fade" id="modalRiwayatAccKeluar" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-body-secondary">
                <h6 class="modal-title font-bold text-body"><i class="bi bi-box-arrow-up text-danger me-2"></i>Histori Persetujuan Anda</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0">
                        <thead class="table-dark">
                            <tr><th>WAKTU ACC ANDA</th><th>NAMA PERUSAHAAN</th><th>MATERIAL DIAMBIL</th><th>KEPUTUSAN</th></tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatAccKeluar as $riw)
                            <tr>
                                <td class="font-bold text-body">{{ $riw->waktu->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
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
@endsection