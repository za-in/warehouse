@extends('layouts.app')

@section('title', 'Laporan Barang Keluar')

@section('content')
<div class="page-heading mb-4">
    <h4 class="text-body font-bold mb-1">Laporan Barang Keluar</h4>
</div>

<div class="page-content">
    <section class="row" id="laporan-keluar">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 10px;">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center pt-4 px-4 flex-wrap gap-3">
                    <div>
                        <h5 class="card-title text-body font-bold mb-0">
                            <i class="bi bi-arrow-up-right-square text-success me-2"></i>Laporan Barang Keluar
                        </h5>
                        <p class="text-muted small mb-0">Riwayat material yang telah didistribusikan.</p>
                    </div>
                    <form method="GET" action="{{ route('manager.laporan_keluar') }}" class="d-flex align-items-center gap-2">
                        <div class="input-group input-group-sm shadow-sm" style="border-radius: 20px; overflow: hidden; border: 1px solid #e9ecef;">
                            <span class="input-group-text bg-white border-0"><i class="bi bi-calendar-range text-muted"></i></span>
                            <input type="date" name="start_date" class="form-control border-0 shadow-none" value="{{ request('start_date') }}" required>
                            <span class="input-group-text bg-white border-0 text-muted small">s/d</span>
                            <input type="date" name="end_date" class="form-control border-0 shadow-none" value="{{ request('end_date') }}" required>
                            <button type="submit" class="btn btn-success px-3"><i class="bi bi-filter"></i> Filter</button>
                            @if(request('start_date') && request('end_date'))
                                <a href="{{ route('manager.laporan_keluar') }}" class="btn btn-light border-start"><i class="bi bi-x"></i></a>
                            @endif
                        </div>
                        <a href="{{ route('manager.cetak_pdf', ['tipe' => 'keluar', 'start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill font-semibold px-3 shadow-sm">
                            <i class="bi bi-printer-fill me-1"></i> Cetak Laporan
                        </a>
                    </form>
                </div>
                
                <div class="card-body px-4 pb-4 pt-2">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-dark">
                                <tr>
                                    <th>TANGGAL & WAKTU</th>
                                    <th>MATERIAL</th>
                                    <th>PART NO</th>
                                    <th>BATCH NO</th>
                                    <th>PEMOHON / TUJUAN</th>
                                    <th>QTY KELUAR</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($laporanKeluar as $item)
                                <tr>
                                    <td>
                                        <div class="font-bold text-body">{{ $item->waktu_pengajuan ? \Carbon\Carbon::parse($item->waktu_pengajuan)->format('d M Y') : '-' }}</div>
                                        <div class="small text-muted">{{ $item->waktu_pengajuan ? \Carbon\Carbon::parse($item->waktu_pengajuan)->format('H:i:s') : '' }}</div>
                                    </td>
                                    <td class="font-bold text-success">{{ $item->nama_barang }}</td>
                                    <td><span class="badge bg-body-tertiary text-body">{{ isset($item->kategori) && $item->kategori == 'bahan_baku' ? '-' : ($item->nomor_part ?? '-') }}</span></td>
                                    <td><span class="badge bg-body-tertiary text-body">{{ isset($item->kategori) && $item->kategori == 'bahan_baku' ? '-' : ($item->batch_no ?? '-') }}</span></td>
                                    <td>{{ $item->pemohon ?? $item->tujuan ?? '-' }}</td>
                                    <td><span class="font-bold text-danger">{{ $item->jumlah_keluar }}</span> {{ $item->satuan }}</td>
                                    <td>
                                        @if($item->status_proses == 'selesai') <span class="badge bg-success">Selesai</span>
                                        @else <span class="badge bg-warning text-dark">{{ ucfirst($item->status_proses) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="7" class="text-center py-3 text-muted">Belum ada data barang keluar.</td></tr>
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