@extends('layouts.app')

@section('title', 'Tugas Pengeluaran Barang')

@section('content')
<div class="page-heading mb-4">
    <h4 class="text-body font-bold mb-1">Tugas Pengeluaran Barang</h4>
    <p class="text-subtitle text-muted small mb-0">Instruksi pengambilan material dari dalam gudang.</p>
</div>

<div class="page-content">

    @if(session('success'))
    <div class="alert alert-light-success border-0 shadow-sm d-flex align-items-center p-3 mb-4" style="border-radius: 8px;">
        <i class="bi bi-check-circle-fill me-3 fs-5 text-success"></i>
        <div class="small text-dark font-semibold">{{ session('success') }}</div>
    </div>
    @endif

    <section class="row" id="tugas-pengeluaran">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius: 10px;">
                <div class="card-header bg-transparent border-bottom pt-4 pb-3">
                    <h6 class="card-title text-warning font-bold mb-0" style="color: #d97706 !important;"><i class="bi bi-truck me-2"></i> Daftar Tugas Pengeluaran</h6>
                </div>
                <div class="card-body px-4 py-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>MATERIAL</th>
                                    <th>LOKASI AMBIL</th>
                                    <th>QTY KELUAR</th>
                                    <th>STATUS</th>
                                    <th class="text-center">AKSI EKSEKUSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tugasPengeluaran ?? [] as $keluar)
                                <tr>
                                    <td class="font-bold text-body">{{ $keluar->nama_barang }}</td>
                                    <td>
                                        <span class="badge bg-light-primary text-primary border border-primary-subtle">
                                            Rak {{ $keluar->zonasi_rak }} - Lvl {{ ($keluar->level_rak == '1' && $keluar->area_gudang == 'Outdoor') ? 'Lantai' : $keluar->level_rak }}
                                        </span>
                                    </td>
                                    <td><span class="font-bold text-danger">{{ $keluar->jumlah_keluar }}</span> Unit</td>
                                    
                                    <td>
                                        @if($keluar->status_proses == 'approved')
                                            <span class="badge bg-light-danger text-danger px-2 py-1 border border-danger-subtle"><i class="bi bi-exclamation-circle me-1"></i> Segera Ambil</span>
                                        @else
                                            <span class="badge bg-light-info text-info px-2 py-1"><i class="bi bi-info-circle me-1"></i> {{ ucfirst($keluar->status_proses) }}</span>
                                        @endif
                                    </td>
                                    
                                    <td class="text-center">
                                        @if($keluar->status_proses == 'approved')
                                            <form action="{{ route('operator.konfirmasi_pengeluaran', $keluar->id) }}" method="POST" class="m-0 d-inline-block">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-warning text-dark border-warning px-3 font-semibold" title="Konfirmasi barang diambil dari rak" onclick="return confirm('Konfirmasi material sudah diambil dari rak dan siap dikeluarkan?')">
                                                    <i class="bi bi-box-arrow-up"></i> Keluar
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted small font-semibold"><i class="bi bi-check2-all text-success"></i> Tuntas</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada instruksi pengeluaran barang.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection