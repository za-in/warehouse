@extends('layouts.app')

@section('title', 'Tugas Penempatan Masuk')

@section('content')
<div class="page-heading mb-4">
    <h4 class="text-body font-bold mb-1">Tugas Penempatan Barang Masuk</h4>
    <p class="text-subtitle text-muted small mb-0">Instruksi penempatan material ke koordinat rak.</p>
</div>

<div class="page-content">

    @if(session('success'))
    <div class="alert alert-light-success border-0 shadow-sm d-flex align-items-center p-3 mb-4" style="border-radius: 8px;">
        <i class="bi bi-check-circle-fill me-3 fs-5 text-success"></i>
        <div class="small text-body font-semibold">{{ session('success') }}</div>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-light-danger border-0 shadow-sm d-flex align-items-center p-3 mb-4" style="border-radius: 8px;">
        <i class="bi bi-exclamation-circle-fill me-3 fs-5 text-danger"></i>
        <div class="small text-body font-semibold">{{ session('error') }}</div>
    </div>
    @endif

    <section class="row" id="tugas-penempatan">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius: 10px;">
                <div class="card-header bg-transparent border-bottom pt-4 pb-3">
                    <h6 class="card-title text-primary font-bold mb-0"><i class="bi bi-box-arrow-in-down me-2"></i> Daftar Tugas Penempatan</h6>
                </div>
                <div class="card-body px-4 py-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>MATERIAL</th>
                                    <th>PART NO</th>
                                    <th>QTY MASUK</th> 
                                    <th>TUJUAN LOKASI</th>
                                    <th>STATUS</th>
                                    <th class="text-center">AKSI EKSEKUSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tugasPenempatan as $item)
                                <tr>
                                    <td class="font-bold text-body">{{ $item->nama_barang }}</td>
                                    <td>
                                        @if($item->kategori == 'barang_jadi')
                                            <span class="font-bold text-body">{{ $item->nomor_part ?? '-' }}</span>
                                            @if(!empty($item->batch_no) && $item->batch_no != '-')
                                                <br><span class="badge bg-light-secondary text-secondary border mt-1 fw-normal" style="font-size: 11px;"><i class="bi bi-upc-scan"></i> Batch: {{ $item->batch_no }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    
                                    <td><span class="font-bold text-success">{{ $item->qty }}</span> {{ $item->satuan ?? 'Unit' }}</td> 
                                    
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            <span class="badge bg-light-primary text-primary px-2 py-1 border border-primary-subtle"><i class="bi bi-geo-alt-fill me-1"></i> Rak {{ $item->zonasi_rak }}</span>
                                            <span class="badge bg-light-secondary text-secondary px-2 py-1 border border-secondary-subtle">Lvl {{ ($item->level_rak == '1' && $item->area_gudang == 'Outdoor') ? 'Lantai' : $item->level_rak }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($item->status == 'diproses_operator') 
                                            <span class="badge bg-light-warning text-warning px-2 py-1"><i class="bi bi-hourglass-split me-1"></i> Menunggu</span>
                                        @else 
                                            <span class="badge bg-light-success text-success px-2 py-1"><i class="bi bi-check-circle me-1"></i> Selesai</span> 
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($item->status == 'diproses_operator')
                                            <div class="d-flex justify-content-center gap-1">
                                                <form action="{{ route('operator.konfirmasi_penempatan', $item->id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-success px-2" title="Konfirmasi barang ditaruh di rak" onclick="return confirm('Apakah barang benar-benar sudah diletakkan di koordinat rak yang sesuai?')">
                                                        <i class="bi bi-check2-circle"></i> Selesai
                                                    </button>
                                                </form>

                                                <form action="{{ route('operator.rak_penuh', $item->id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2" title="Laporkan jika rak ini penuh" onclick="return confirm('Laporkan rak penuh?')">
                                                        <i class="bi bi-exclamation-triangle"></i> Penuh
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-muted small font-semibold"><i class="bi bi-check2-all text-success"></i> Tuntas</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada instruksi penempatan baru dari Foreman.</td></tr>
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