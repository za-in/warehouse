@extends('layouts.app')

@section('title', 'Riwayat Tugas Eksekusi')

@section('content')
<div class="page-heading mb-4">
    <h4 class="text-body font-bold mb-1">Riwayat Tugas Eksekusi</h4>
    <p class="text-subtitle text-muted small mb-0">Rekaman seluruh daftar tugas operasional Anda (Selesai & Belum Dikerjakan).</p>
</div>

<div class="page-content">
    <section class="row" id="riwayat-tugas">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius: 10px;">
                <div class="card-header bg-success text-white" style="border-radius: 10px 10px 0 0;">
                    <h5 class="card-title text-white mb-0"><i class="bi bi-check2-all me-2"></i> Riwayat Tugas & Status Pengerjaan</h5>
                </div>
                <div class="card-body px-4 py-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>WAKTU MASUK TUGAS</th>
                                    <th>JENIS TUGAS</th>
                                    <th>MATERIAL</th>
                                    <th>LOKASI RAK</th>
                                    <th>KETERANGAN</th>
                                    <th>STATUS PENGERJAAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayatTugas ?? [] as $riwayat)
                                <tr @if(isset($riwayat->jenis_tugas) && $riwayat->jenis_tugas == 'rak_penuh') class="table-light" @endif>
                                    <td class="small">{{ isset($riwayat->updated_at) ? \Carbon\Carbon::parse($riwayat->updated_at)->format('d M Y, H:i') : '-' }} WIB</td>
                                    <td>
                                        @if(isset($riwayat->jenis_tugas))
                                            @if($riwayat->jenis_tugas == 'penempatan')
                                                <span class="badge bg-primary"><i class="bi bi-box-in me-1"></i>Penempatan Barang</span>
                                            @elseif($riwayat->jenis_tugas == 'rak_penuh')
                                                <span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i>Penempatan Ditolak</span>
                                            @elseif($riwayat->jenis_tugas == 'pengeluaran')
                                                <span class="badge bg-warning text-dark"><i class="bi bi-truck me-1"></i>Pengeluaran Barang</span>
                                            @else
                                                <span class="badge bg-secondary">Tugas Sistem</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="font-bold text-body">
                                        {{ is_object($riwayat) ? ($riwayat->nama_barang ?? 'Barang Terhapus') : 'Data Invalid' }}
                                    </td>
                                    <td>
                                        @if(isset($riwayat->zonasi_rak) && $riwayat->zonasi_rak != '-')
                                            <span class="badge bg-light-primary text-primary border border-primary-subtle">
                                                Rak {{ $riwayat->zonasi_rak }} - Lvl {{ ($riwayat->level_rak == '1' && (isset($riwayat->area_gudang) ? $riwayat->area_gudang : 'Indoor') == 'Outdoor') ? 'Lantai' : $riwayat->level_rak }}
                                            </span>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td class="small">
                                        @if(isset($riwayat->jenis_tugas) && $riwayat->jenis_tugas == 'rak_penuh')
                                            <span class="text-danger">
                                                <i class="bi bi-info-circle me-1"></i>
                                                {{ $riwayat->catatan_penolakan ?? 'Rak Penuh - Ditolak' }}
                                            </span>
                                        @elseif(isset($riwayat->jenis_tugas) && $riwayat->jenis_tugas == 'penempatan')
                                            <span class="text-success">
                                                Qty: <strong>{{ $riwayat->qty ?? 0 }}</strong> {{ $riwayat->satuan ?? 'Unit' }}
                                            </span>
                                        @elseif(isset($riwayat->jenis_tugas) && $riwayat->jenis_tugas == 'pengeluaran')
                                            <span class="text-warning">
                                                Qty: <strong>{{ $riwayat->jumlah_keluar ?? 0 }}</strong> Unit
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <!-- LOGIKA STATUS BARU -->
                                        @if(isset($riwayat->jenis_tugas) && $riwayat->jenis_tugas == 'rak_penuh')
                                            <span class="badge bg-light-danger text-danger"><i class="bi bi-x-circle-fill me-1"></i>Ditolak</span>
                                        
                                        @elseif(
                                            (isset($riwayat->jenis_tugas) && $riwayat->jenis_tugas == 'penempatan' && $riwayat->status == 'diproses_operator') || 
                                            (isset($riwayat->jenis_tugas) && $riwayat->jenis_tugas == 'pengeluaran' && $riwayat->status_proses == 'approved')
                                        )
                                            <span class="badge bg-light-warning text-warning"><i class="bi bi-hourglass-split me-1"></i>Belum Dikerjakan</span>
                                        
                                        @else
                                            <span class="badge bg-light-success text-success"><i class="bi bi-check-circle-fill me-1"></i>Tuntas</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat tugas saat ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 text-center text-muted mb-5 mt-2">
            <p class="small">
                <i class="bi bi-info-circle me-1"></i>
                Semua daftar penugasan (baik yang sudah Tuntas maupun yang Belum Dikerjakan) akan muncul secara *real-time* di tabel ini.
            </p>
        </div>
    </section>
</div>
@endsection