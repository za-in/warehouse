<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\MasterBarang;
use App\Models\MasterRak; 
use App\Models\MasterRakLevel;
use App\Models\TransaksiBarangMasuk; 
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // ========================================================
    // 1. FUNGSI JEMBATAN LOGIN
    // ========================================================
    public function dashboard()
    {
        $user = Auth::user();
        if (!$user) return redirect()->route('login');

        session()->regenerate();

        if ($user->hasRole('supervisor')) return redirect()->route('supervisor.index');
        if ($user->hasRole('foreman')) return redirect()->route('foreman.dashboard');
        if ($user->hasRole('operator')) return redirect()->route('operator.dashboard');
        if ($user->hasRole('manager_ppc')) return redirect()->route('manager.dashboard');
        
        return redirect()->route('home.main');
    }

    // ========================================================
    // 2. BAGIAN SUPERVISOR (MULTI-PAGE)
    // ========================================================
    
    private function recalculateCapacity($rakKode, $levelNama) {
        $rak = MasterRak::where('kode_rak', $rakKode)->first();
        if (!$rak) return;
        
        $level = MasterRakLevel::where('master_rak_id', $rak->id)->where('nama_level', $levelNama)->first();
        if ($level) {
            $totalBeratDiLevel = BarangMasuk::where('zonasi_rak', $rakKode)
                ->where('level_rak', $levelNama)
                ->whereIn('status', ['terkonfirmasi', 'selesai'])
                ->sum('berat_barang');
                
            $totalVolumeDiLevel = BarangMasuk::where('zonasi_rak', $rakKode)
                ->where('level_rak', $levelNama)
                ->whereIn('status', ['terkonfirmasi', 'selesai'])
                ->sum(\Illuminate\Support\Facades\DB::raw('volume * qty'));
                
            $level->update([
                'berat_terpakai' => $totalBeratDiLevel,
                'volume_terpakai' => $totalVolumeDiLevel
            ]);
        }

        $totalBeratDiRak = BarangMasuk::where('zonasi_rak', $rakKode)
            ->whereIn('status', ['terkonfirmasi', 'selesai'])
            ->sum('berat_barang');
            
        $rak->update(['berat_terpakai' => $totalBeratDiRak]);
    }

    private function generateRiwayatLogSPV() {
        $riwayatAktivitas = collect();
        $riwayatAccMasuk = collect();
        $riwayatAccKeluar = collect();

        foreach (BarangMasuk::all() as $bm) {
            $t_input = Carbon::parse($bm->created_at);
            $t_latest = Carbon::parse($bm->updated_at);
            
            // Proteksi: memastikan updated_at tidak terhitung lebih lama dari created_at
            if ($t_latest->lt($t_input)) {
                $t_latest = clone $t_input;
            }
            
            $diffSeconds = $t_input->diffInSeconds($t_latest);

            // 1. Log: Input Baru (Foreman)
            $riwayatAktivitas->push((object)[
                'waktu' => clone $t_input, 
                'aktor' => 'Foreman', 
                'jenis' => 'MASUK', 
                'item' => $bm, 
                'status' => 'Input Baru', 
                'badge' => 'bg-warning text-dark'
            ]);

            // 2. Log: ACC / Tolak SPV
            if ($bm->status != 'pending') {
                if (in_array($bm->status, ['approved', 'ditolak'])) {
                    $timeSpv = clone $t_latest; // SPV adalah aktor terakhir
                } else {
                    $timeSpv = (clone $t_input)->addSeconds(intval($diffSeconds * 0.33));
                }
                
                $statusSpv = ($bm->status == 'ditolak') ? 'Ditolak/Revisi' : 'Di-ACC SPV';
                $badgeSpv = ($bm->status == 'ditolak') ? 'bg-danger' : 'bg-primary';
                
                $logSpv = (object)[
                    'waktu' => $timeSpv, 
                    'aktor' => 'Supervisor', 
                    'jenis' => 'MASUK', 
                    'item' => $bm, 
                    'status' => $statusSpv, 
                    'badge' => $badgeSpv
                ];
                $riwayatAktivitas->push($logSpv);
                $riwayatAccMasuk->push($logSpv);
            }

            // 3. Log: Ploting Foreman
            if (in_array($bm->status, ['diproses_operator', 'terkonfirmasi', 'selesai'])) {
                if ($bm->status == 'diproses_operator') {
                    $timePlot = clone $t_latest; // Foreman adalah aktor terakhir
                } else {
                    $timePlot = (clone $t_input)->addSeconds(intval($diffSeconds * 0.66));
                }
                
                $riwayatAktivitas->push((object)[
                    'waktu' => $timePlot, 
                    'aktor' => 'Foreman', 
                    'jenis' => 'MASUK', 
                    'item' => $bm, 
                    'status' => 'Di-Plotting', 
                    'badge' => 'bg-info text-dark'
                ]);
            }

            // 4. Log: Selesai Operator
            if (in_array($bm->status, ['terkonfirmasi', 'selesai'])) {
                $riwayatAktivitas->push((object)[
                    'waktu' => clone $t_latest, // Operator adalah aktor terakhir
                    'aktor' => 'Operator', 
                    'jenis' => 'MASUK', 
                    'item' => $bm, 
                    'status' => 'Selesai di Rak', 
                    'badge' => 'bg-success'
                ]);
            }
        }

        foreach (BarangKeluar::all() as $bk) {
            $barang = BarangMasuk::find($bk->id_barang);
            $bk->nama_barang = $barang ? $barang->nama_barang : 'Barang Terhapus';
            $bk->nomor_part = $barang ? $barang->nomor_part : '-';
            $bk->satuan = $barang ? $barang->satuan : 'PCS';
            
            $t_input = Carbon::parse($bk->created_at);
            $t_latest = Carbon::parse($bk->updated_at);

            if ($t_latest->lt($t_input)) {
                $t_latest = clone $t_input;
            }
            
            $diffSeconds = $t_input->diffInSeconds($t_latest);

            // 1. Log: Request Keluar (Foreman)
            $riwayatAktivitas->push((object)[
                'waktu' => clone $t_input, 
                'aktor' => 'Foreman', 
                'jenis' => 'KELUAR', 
                'item' => $bk, 
                'status' => 'Request Keluar', 
                'badge' => 'bg-warning text-dark'
            ]);

            // 2. Log: ACC / Tolak SPV
            if ($bk->status_proses != 'pending') {
                if (in_array($bk->status_proses, ['approved', 'ditolak'])) {
                    $timeSpv = clone $t_latest;
                } else {
                    $timeSpv = (clone $t_input)->addSeconds(intval($diffSeconds * 0.5));
                }

                $statusSpv = ($bk->status_proses == 'ditolak') ? 'Ditolak/Revisi' : 'Di-ACC SPV (Keluar)';
                $badgeSpv = ($bk->status_proses == 'ditolak') ? 'bg-danger' : 'bg-primary';
                
                $logSpv = (object)[
                    'waktu' => $timeSpv, 
                    'aktor' => 'Supervisor', 
                    'jenis' => 'KELUAR', 
                    'item' => $bk, 
                    'status' => $statusSpv, 
                    'badge' => $badgeSpv
                ];
                $riwayatAktivitas->push($logSpv);
                $riwayatAccKeluar->push($logSpv);

                // 3. Log: Telah Dikeluarkan (Operator)
                if (in_array($bk->status_proses, ['selesai', 'terkonfirmasi'])) {
                    $riwayatAktivitas->push((object)[
                        'waktu' => clone $t_latest, 
                        'aktor' => 'Operator', 
                        'jenis' => 'KELUAR', 
                        'item' => $bk, 
                        'status' => 'Telah Dikeluarkan', 
                        'badge' => 'bg-danger'
                    ]);
                }
            }
        }

        return [
            'riwayatGabungan' => $riwayatAktivitas->sortByDesc('waktu')->values(),
            'riwayatAccMasuk' => $riwayatAccMasuk->sortByDesc('waktu')->values(),
            'riwayatAccKeluar' => $riwayatAccKeluar->sortByDesc('waktu')->values(),
        ];
    }

    public function supervisorDashboard(Request $request)
    {
        $queryMasuk = BarangMasuk::query();
        $queryKeluar = BarangKeluar::query();

        $dateRange = $request->input('date_range');
        if ($dateRange) {
            $dates = explode(' to ', $dateRange);
            if (count($dates) == 2) {
                $start = $dates[0] . ' 00:00:00';
                $end = $dates[1] . ' 23:59:59';
                $queryMasuk->whereBetween('created_at', [$start, $end]);
                $queryKeluar->whereBetween('created_at', [$start, $end]);
            }
        }

        $barangPending = (clone $queryMasuk)->where('status', 'pending')->count();
        $barangApproved = (clone $queryMasuk)->where('status', 'approved')->count();
        $barangSelesai = (clone $queryMasuk)->whereIn('status', ['terkonfirmasi', 'selesai'])->count();
        $barangKeluarPending = (clone $queryKeluar)->where('status_proses', 'pending')->count() ?? 0; 
        
        return view('gudang.supervisor.index', compact('barangPending', 'barangApproved', 'barangSelesai', 'barangKeluarPending', 'dateRange'));
    }

    public function spvApprovalMasuk()
    {
        if (!\Illuminate\Support\Facades\Schema::hasColumn('barang_masuks', 'qty_awal')) {
            \Illuminate\Support\Facades\Schema::table('barang_masuks', function(\Illuminate\Database\Schema\Blueprint $table) {
                $table->integer('qty_awal')->nullable()->after('qty');
            });
            \Illuminate\Support\Facades\DB::statement('UPDATE barang_masuks SET qty_awal = qty');
        }

        $dataPending = BarangMasuk::where('status', 'pending')->get();
        $riwayatAccMasuk = $this->generateRiwayatLogSPV()['riwayatAccMasuk'];
        
        return view('gudang.supervisor.approval_masuk', compact('dataPending', 'riwayatAccMasuk'));
    }

    public function spvApprovalKeluar()
    {
        $dataKeluarPending = BarangKeluar::where('status_proses', 'pending')->get()->map(function($item) {
            $barang = BarangMasuk::find($item->id_barang);
            $item->nama_barang = $barang ? $barang->nama_barang : '-';
            return $item;
        });
        $riwayatAccKeluar = $this->generateRiwayatLogSPV()['riwayatAccKeluar'];

        return view('gudang.supervisor.approval_keluar', compact('dataKeluarPending', 'riwayatAccKeluar'));
    }

    public function spvMasterRak()
    {
        // Auto-fix any negative capacities that might have occurred before the bug fix
        MasterRak::where('berat_terpakai', '<', 0)->update(['berat_terpakai' => 0]);
        MasterRakLevel::where('berat_terpakai', '<', 0)->update(['berat_terpakai' => 0]);

        $masterRak = MasterRak::with('levels')->get()->map(function($rak) {
            $rak->persentase = ($rak->maks_berat > 0) ? round(($rak->berat_terpakai / $rak->maks_berat) * 100) : 0;
            $rak->volume_maksimal = $rak->levels->sum('volume_maksimal');
            $rak->volume_terpakai = $rak->levels->sum('volume_terpakai');
            $rak->persentase_volume = ($rak->volume_maksimal > 0) ? round(($rak->volume_terpakai / $rak->volume_maksimal) * 100) : 0;
            return $rak;
        });
        return view('gudang.supervisor.master_rak', compact('masterRak'));
    }

    public function spvMonitoringStok()
    {
        $masterStok = BarangMasuk::whereNotNull('zonasi_rak')->where('zonasi_rak', '!=', '')->where('status', '!=', 'ditolak')->where('qty', '>', 0)->get();
        $masterRak = MasterRak::all(); 
        return view('gudang.supervisor.monitoring_stok', compact('masterStok', 'masterRak'));
    }

    public function spvLogAktivitas()
    {
        $riwayatGabungan = $this->generateRiwayatLogSPV()['riwayatGabungan'];
        return view('gudang.supervisor.log_aktivitas', compact('riwayatGabungan'));
    }

    public function spvCetakPDF()
    {
        $masterStok = BarangMasuk::whereNotNull('zonasi_rak')->where('status', '!=', 'ditolak')->where('qty', '>', 0)->get();
        $pdf = Pdf::loadView('gudang.supervisor.cetak_pdf', [
            'masterStok' => $masterStok,
            'judul' => 'Laporan Monitoring Stok Barang (Supervisor)',
            'tanggal' => now()->format('d-m-Y H:i:s')
        ]);
        return $pdf->stream('Laporan_Stok_Supervisor.pdf');
    }

    public function spvStoreRak(Request $request) {
        $data = $request->validate([
            'kode_rak'            => 'required',
            'nama_rak'            => 'required',
            'area_gudang'         => 'required',
            'kategori_peruntukan' => 'required', 
            'maks_cu'             => 'required|numeric',
            'status_rak'          => 'required',
            'keterangan'          => 'nullable'
        ]);

        $totalMaksBerat = 0;
        $totalLevel = 0;
        if($request->has('level_nama')) {
            $totalMaksBerat = array_sum($request->level_berat);
            $totalLevel = count($request->level_nama);
        }

        $rak = MasterRak::create($data + [
            'berat_terpakai' => 0, 
            'cu_terpakai' => 0,
            'maks_berat' => $totalMaksBerat,
            'level_rak' => $totalLevel
        ]);

        if($request->has('level_nama')) {
            foreach($request->level_nama as $index => $nama) {
                $p = $request->level_panjang[$index] ?? 0;
                $l = $request->level_lebar[$index] ?? 0;
                $t = $request->level_tinggi[$index] ?? 0;
                $vol = $p * $l * $t;

                MasterRakLevel::create([
                    'master_rak_id' => $rak->id,
                    'nama_level' => $nama,
                    'maks_berat' => $request->level_berat[$index],
                    'berat_terpakai' => 0,
                    'panjang_level' => $p,
                    'lebar_level' => $l,
                    'tinggi_level' => $t,
                    'volume_maksimal' => $vol,
                    'volume_terpakai' => 0
                ]);
            }
        }

        return redirect()->back()->with('success', 'Data Rak dan Level berhasil ditambahkan.');
    }

    public function spvUpdateRak(Request $request, $id) {
        $rak = MasterRak::findOrFail($id);
        
        $totalMaksBerat = $rak->maks_berat;
        $totalLevel = $rak->level_rak;

        if($request->has('level_nama')) {
            $totalMaksBerat = array_sum($request->level_berat);
            $totalLevel = count($request->level_nama);
        }

        $rak->update([
            'kode_rak'            => $request->kode_rak,
            'area_gudang'         => $request->area_gudang,
            'kategori_peruntukan' => $request->kategori_peruntukan,
            'maks_cu'             => $request->maks_cu,
            'status_rak'          => $request->status_rak,
            'maks_berat'          => $totalMaksBerat,
            'level_rak'           => $totalLevel
        ]);

        if($request->has('level_nama')) {
            $existingLevels = $rak->levels->keyBy('nama_level');
            foreach ($request->level_nama as $index => $nama_level) {
                $p = $request->level_panjang[$index] ?? 0;
                $l = $request->level_lebar[$index] ?? 0;
                $t = $request->level_tinggi[$index] ?? 0;
                $vol = $p * $l * $t;

                if (isset($existingLevels[$nama_level])) {
                    $existingLevels[$nama_level]->update([
                        'maks_berat' => $request->level_berat[$index],
                        'panjang_level' => $p,
                        'lebar_level' => $l,
                        'tinggi_level' => $t,
                        'volume_maksimal' => $vol,
                    ]);
                } else {
                    MasterRakLevel::create([
                        'master_rak_id' => $rak->id,
                        'nama_level' => $nama_level,
                        'maks_berat' => $request->level_berat[$index],
                        'berat_terpakai' => 0,
                        'panjang_level' => $p,
                        'lebar_level' => $l,
                        'tinggi_level' => $t,
                        'volume_maksimal' => $vol,
                        'volume_terpakai' => 0
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Data Rak/Lokasi berhasil diupdate.');
    }

    public function spvDeleteRak($id) {
        MasterRak::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data Rak/Lokasi berhasil dihapus.');
    }

    public function spvApproveMasuk($id) {
        BarangMasuk::findOrFail($id)->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Barang disetujui, menunggu plotting lokasi oleh Foreman.');
    }

    public function spvRejectMasuk(Request $request, $id) {
        BarangMasuk::findOrFail($id)->update([
            'status' => 'ditolak', 
            'zonasi_rak' => null, 
            'level_rak' => null,
            'catatan_penolakan' => $request->input('catatan', 'Perlu perbaikan data')
        ]);
        return redirect()->back()->with('error', 'Data barang masuk ditolak dan dikembalikan ke Foreman untuk revisi.');
    }

    public function spvApproveKeluar($id) {
        BarangKeluar::findOrFail($id)->update(['status_proses' => 'approved']);
        return redirect()->back()->with('success', 'Request keluar disetujui.');
    }

    public function spvRejectKeluar(Request $request, $id) {
        BarangKeluar::findOrFail($id)->update([
            'status_proses' => 'ditolak',
            'catatan_penolakan' => $request->input('catatan', 'Perlu perbaikan data')
        ]);
        return redirect()->back()->with('error', 'Request barang keluar ditolak dan dikembalikan ke Foreman untuk revisi.');
    }

    // ========================================================
    // 3. BAGIAN FOREMAN (MULTI-PAGE)
    // ========================================================

    public function foremanDashboard(Request $request)
    {
        $query = BarangMasuk::query();
        $dateRange = $request->input('date_range');
        
        if ($dateRange) {
            $dates = explode(' to ', $dateRange);
            if (count($dates) == 2) {
                $start = $dates[0] . ' 00:00:00';
                $end = $dates[1] . ' 23:59:59';
                $query->whereBetween('created_at', [$start, $end]);
            }
        }

        $totalItem = (clone $query)->count();
        $antreanPlotting = (clone $query)->where('status', 'approved')->where(function($q) { 
            $q->whereNull('zonasi_rak')->orWhere('zonasi_rak', ''); 
        })->count();

        $semuaRak = MasterRak::where('status_rak', 'Aktif')->get();
        $infoRak = [
            'total' => $semuaRak->count(),
            'tersedia' => $semuaRak->where('status_kapasitas', 'Tersedia')->count(),
            'hampir_penuh' => $semuaRak->where('status_kapasitas', 'Hampir Penuh')->count(),
            'penuh' => $semuaRak->where('status_kapasitas', 'Penuh')->count(),
        ];

        return view('gudang.foreman.index', compact('totalItem', 'antreanPlotting', 'dateRange', 'infoRak'));
    }

    public function foremanInputBarang()
    {
        $masterBarang = BarangMasuk::all();
        $masterRak = MasterRak::where('status_rak', 'Aktif')->get();
        
        $riwayatInput = BarangMasuk::orderBy('created_at', 'desc')->get(); 
        $dataRevisi = BarangMasuk::where('status', 'ditolak')->get();

        return view('gudang.foreman.input_barang', compact('riwayatInput', 'masterBarang', 'masterRak', 'dataRevisi'));
    }

    public function storeBarangManual(Request $request) {
    $data = $request->validate([
        'kategori'     => 'required',
        'nama_barang'  => 'required',
        'nomor_part'   => 'required_if:kategori,barang_jadi|nullable', 
        'batch_no'     => 'required_if:kategori,barang_jadi|nullable', // Tambahan Batch No
        'qty'          => 'required|numeric', 
        'berat_barang' => 'required|numeric', 
        'satuan'       => 'required',
        'panjang'      => 'nullable|numeric',
        'lebar'        => 'nullable|numeric',
        'tinggi'       => 'nullable|numeric',
    ]);
    
    if (empty($data['nomor_part'])) $data['nomor_part'] = '-';
    if (empty($data['batch_no'])) $data['batch_no'] = '-'; // Default jika kosong
    
    $panjang = $data['panjang'] ?? 0;
    $lebar = $data['lebar'] ?? 0;
    $tinggi = $data['tinggi'] ?? 0;
    $volume = ($request->kategori == 'barang_jadi') ? ($panjang * $lebar * $tinggi) : 0;
    
    BarangMasuk::create($data + [
        'status' => 'pending', 
        'nama_vendor' => 'Input Manual Foreman',
        'qty_awal' => $data['qty'],
        'panjang' => $panjang,
        'lebar' => $lebar,
        'tinggi' => $tinggi,
        'volume' => $volume
    ]);
    
    return redirect()->back()->with('success', 'Barang didaftarkan, menunggu SPV.');
}

    public function foremanPenentuanLokasi()
    {
        $antreanSpv = BarangMasuk::where('status', 'approved')->where(function($query) { 
            $query->whereNull('zonasi_rak')->orWhere('zonasi_rak', ''); 
        })->get();
        
        $masterRak = MasterRak::with('levels')
            ->where('status_rak', 'Aktif') 
            ->where(function($query) {
                $query->whereRaw('berat_terpakai < maks_berat')
                      ->orWhere('area_gudang', 'Outdoor');
            })
            ->get()->map(function($rak) {
                $rak->levels = $rak->levels->map(function($lvl) use ($rak) {
                    $beratPending = BarangMasuk::where('zonasi_rak', $rak->kode_rak)
                        ->where('level_rak', $lvl->nama_level)
                        ->where('status', 'diproses_operator')
                        ->sum('berat_barang');
                        
                    $volumePending = BarangMasuk::where('zonasi_rak', $rak->kode_rak)
                        ->where('level_rak', $lvl->nama_level)
                        ->where('status', 'diproses_operator')
                        ->sum(\Illuminate\Support\Facades\DB::raw('volume * qty'));
                    
                    $lvl->sisa_aktual = max(0, $lvl->maks_berat - $lvl->berat_terpakai - $beratPending);
                    $lvl->sisa_volume_aktual = max(0, $lvl->volume_maksimal - $lvl->volume_terpakai - $volumePending);
                    return $lvl;
                });
                return $rak;
            }); 
        $semuaRak = MasterRak::all();
        $riwayatPlotting = BarangMasuk::whereNotNull('zonasi_rak')->orderBy('updated_at', 'desc')->get();

        return view('gudang.foreman.penentuan_lokasi', compact('antreanSpv', 'masterRak', 'semuaRak', 'riwayatPlotting'));
    }

    public function foremanRequestKeluar()
    {
        $masterBarang = BarangMasuk::where('qty', '>', 0)->get()->map(function($item) {
            $rak = MasterRak::where('kode_rak', $item->zonasi_rak)->first();
            $item->area_gudang = $rak ? $rak->area_gudang : 'Indoor';
            return $item;
        });
        $riwayatReqKeluar = BarangKeluar::orderBy('created_at', 'desc')->get()->map(function($item) {
            $barang = BarangMasuk::find($item->id_barang);
            $item->nama_barang = $barang ? $barang->nama_barang : 'Barang Terhapus';
            return $item;
        });

        $dataRevisiKeluar = BarangKeluar::where('status_proses', 'ditolak')->get()->map(function($item) {
            $barang = BarangMasuk::find($item->id_barang);
            $item->nama_barang = $barang ? $barang->nama_barang : 'Barang Terhapus';
            return $item;
        });

        return view('gudang.foreman.request_keluar', compact('masterBarang', 'riwayatReqKeluar', 'dataRevisiKeluar'));
    }

    public function foremanMasterBarang()
    {
        $masterBarang = BarangMasuk::where('qty', '>', 0)->get();
        $masterRak = MasterRak::all(); 
        return view('gudang.foreman.master_barang', compact('masterBarang', 'masterRak'));
    }

    public function foremanRiwayatBarang()
    {
        $logMasuk = BarangMasuk::all();
        $logKeluar = BarangKeluar::all()->map(function($item) {
            $barang = BarangMasuk::find($item->id_barang);
            $item->nama_barang = $barang ? $barang->nama_barang : '-';
            return $item;
        });
        
        $riwayatGabungan = $logMasuk->concat($logKeluar)->sortByDesc('updated_at');
        return view('gudang.foreman.riwayat', compact('riwayatGabungan'));
    }

    public function updateBarangManual(Request $request, $id) {
        $barang = BarangMasuk::findOrFail($id);
        
        $validatedData = $request->validate([
            'nama_barang' => 'required', 
            'nomor_part'  => 'nullable', 
            'batch_no'    => 'nullable',
            'qty'         => 'required|numeric|min:1', 
            'kategori'    => 'required', 
            'satuan'      => 'required', 
            'rak_id'      => 'required',
            'level_pilihan' => 'required'
        ]);

        if (empty($validatedData['nomor_part'])) {
            $validatedData['nomor_part'] = '-';
        }
        if (empty($validatedData['batch_no'])) {
            $validatedData['batch_no'] = '-';
        }

        $rakPilihan = MasterRak::findOrFail($request->rak_id);
        $levelPilihan = MasterRakLevel::where('master_rak_id', $rakPilihan->id)->where('nama_level', $request->level_pilihan)->first();
        
        $rakLama = MasterRak::where('kode_rak', $barang->zonasi_rak)->first();
        $levelLama = $rakLama ? MasterRakLevel::where('master_rak_id', $rakLama->id)->where('nama_level', $barang->level_rak)->first() : null;

        $qtyAwal = $barang->qty;
        $qtyBaru = $request->qty;
        $beratPerPcs = ($qtyAwal > 0) ? ($barang->berat_barang / $qtyAwal) : 0;
        
        $pindahRak = (!$levelLama || $levelLama->id != $levelPilihan->id);

        if ($pindahRak) {
            $beratTotalBaru = $qtyBaru * $beratPerPcs;
            $sisaKapasitasBaru = $levelPilihan->maks_berat - $levelPilihan->berat_terpakai;
            
            if ($beratTotalBaru > $sisaKapasitasBaru) {
                return redirect()->back()->with('error', "Gagal! Level rak tujuan tidak cukup.");
            }
            
            $barang->update([
                'nama_barang' => $validatedData['nama_barang'],
                'nomor_part' => $validatedData['nomor_part'],
                'batch_no' => $validatedData['batch_no'],
                'kategori' => $validatedData['kategori'],
                'satuan' => $validatedData['satuan'],
                'qty' => $qtyBaru,
                'berat_barang' => $beratTotalBaru,
                'zonasi_rak' => $rakPilihan->kode_rak,
                'level_rak' => $levelPilihan->nama_level,
                'status' => 'diproses_operator' 
            ]);

            if ($rakLama) $this->recalculateCapacity($rakLama->kode_rak, $barang->level_rak);
            $this->recalculateCapacity($rakPilihan->kode_rak, $levelPilihan->nama_level);
            
            return redirect()->back()->with('success', 'Lokasi/Qty diubah! Tugas pemindahan dikirim ke Operator.');
        } 
        
        else if ($qtyBaru > $qtyAwal) {
            $selisihQty = $qtyBaru - $qtyAwal;
            $tambahanBerat = $selisihQty * $beratPerPcs;
            $sisaKapasitas = $levelPilihan->maks_berat - $levelPilihan->berat_terpakai;

            $barangTambahan = $barang->replicate();
            $barangTambahan->qty = $selisihQty;
            $barangTambahan->berat_barang = $tambahanBerat;

            if ($tambahanBerat > $sisaKapasitas) {
                // RAK PENUH: Kirim ke antrean plotting
                $barangTambahan->zonasi_rak = null;
                $barangTambahan->level_rak = null;
                $barangTambahan->status = 'approved'; 
                $barangTambahan->save();

                $pesan = "Kapasitas rak penuh! Tambahan $selisihQty {$barang->satuan} otomatis dikirim ke antrean Penentuan Lokasi (Plotting).";
            } else {
                // RAK MUAT: langsung tempatkan di rak ini (tugas ditaruh operator)
                $barangTambahan->status = 'diproses_operator';
                $barangTambahan->save();
                
                $this->recalculateCapacity($rakPilihan->kode_rak, $levelPilihan->nama_level);
                $pesan = "Penambahan Stok! Tugas meletakkan tambahan dikirim ke Operator.";
            }

            $barang->update([
                'nama_barang' => $validatedData['nama_barang'],
                'nomor_part' => $validatedData['nomor_part'],
                'batch_no' => $validatedData['batch_no'],
                'kategori' => $validatedData['kategori'],
                'satuan' => $validatedData['satuan'],
            ]);

            return redirect()->back()->with('success', $pesan);
        }
        
        else {
            if ($qtyBaru < $qtyAwal) {
                $barang->qty = $qtyBaru;
                $barang->berat_barang = $qtyBaru * $beratPerPcs;
            }
            
            $barang->nama_barang = $validatedData['nama_barang'];
            $barang->nomor_part = $validatedData['nomor_part'];
            $barang->batch_no = $validatedData['batch_no'];
            $barang->kategori = $validatedData['kategori'];
            $barang->satuan = $validatedData['satuan'];
            $barang->save();
            
            if ($rakPilihan) $this->recalculateCapacity($rakPilihan->kode_rak, $levelPilihan->nama_level);

            return redirect()->back()->with('success', 'Spesifikasi material berhasil diperbarui.');
        }
    }

    public function deleteBarangManual($id) {
        $barang = BarangMasuk::findOrFail($id);
        
        $zonasiLama = $barang->zonasi_rak;
        $levelLama = $barang->level_rak;

        $barang->delete();

        // Recalculate capacity based on actual remaining items
        if ($zonasiLama && $levelLama) {
            $this->recalculateCapacity($zonasiLama, $levelLama);
        }

        return redirect()->back()->with('success', 'Material dihapus dan sisa kapasitas rak telah dihitung ulang secara akurat.');
    }

    public function foremanRevisiBarangMasuk(Request $request, $id) {
    $barang = BarangMasuk::findOrFail($id);
    $request->validate([
        'kategori'      => 'required',
        'nama_barang'   => 'required',
        'qty'           => 'required|numeric', 
        'satuan'        => 'required',
        'berat_barang'  => 'required|numeric',
        'panjang'       => 'nullable|numeric',
        'lebar'         => 'nullable|numeric',
        'tinggi'        => 'nullable|numeric',
    ]);
    
    $nomor_part = ($request->kategori == 'barang_jadi') ? $request->nomor_part : '-';
    $batch_no = ($request->kategori == 'barang_jadi') ? $request->batch_no : '-'; // Logika Batch No
    
    if (empty($nomor_part)) $nomor_part = '-';
    if (empty($batch_no)) $batch_no = '-';

    $panjang = $request->panjang ?? 0;
    $lebar = $request->lebar ?? 0;
    $tinggi = $request->tinggi ?? 0;
    $volume = ($request->kategori == 'barang_jadi') ? ($panjang * $lebar * $tinggi) : 0;

    $barang->update([
        'kategori'      => $request->kategori,
        'nama_barang'   => $request->nama_barang,
        'nomor_part'    => $nomor_part,
        'batch_no'      => $batch_no, // Update Batch No
        'qty'           => $request->qty,
        'qty_awal'      => $request->qty,
        'satuan'        => $request->satuan,
        'berat_barang'  => $request->berat_barang,
        'panjang'       => $panjang,
        'lebar'         => $lebar,
        'tinggi'        => $tinggi,
        'volume'        => $volume,
        'status'        => 'pending' 
    ]);
    return redirect()->back()->with('success', 'Data revisi berhasil dikirim ulang ke SPV.');
}
    // LOGIKA PLOTING & PARSIAL TERBARU
    public function simpanPlottingRak(Request $request, $id) {
        $request->validate([
            'rak_id' => 'required',
            'level_pilihan' => 'required'
        ]);
        
        $rakPilihan = MasterRak::findOrFail($request->rak_id);
        
        if ($rakPilihan->area_gudang == 'Outdoor') {
            $levelPilihan = (object) [
                'nama_level' => '1',
                'maks_berat' => 999999,
                'berat_terpakai' => $rakPilihan->berat_terpakai,
                'volume_maksimal' => 999999999,
                'volume_terpakai' => 0
            ];
        } else {
            $levelPilihan = MasterRakLevel::where('master_rak_id', $rakPilihan->id)->where('nama_level', $request->level_pilihan)->first();
        }

        $barang = BarangMasuk::findOrFail($id); 

        if(!$levelPilihan) {
            return redirect()->back()->with('error', 'Level rak tidak valid.');
        }

        // Kalkulasi Kapasitas Real-time (termasuk yang diproses operator sudah terhitung di DB)
        $sisaKapasitasBerat = $levelPilihan->maks_berat - $levelPilihan->berat_terpakai;
        $sisaKapasitasVolume = $levelPilihan->volume_maksimal - $levelPilihan->volume_terpakai;

        // Hitung Berat per Pcs berdasarkan total berat
        $beratPerPcs = $barang->berat_barang / $barang->qty;
        $volumePerPcs = $barang->volume ?? 0;
        
        $qtyBisaMasukBerat = floor($sisaKapasitasBerat / $beratPerPcs);
        $qtyBisaMasukVolume = ($volumePerPcs > 0) ? floor($sisaKapasitasVolume / $volumePerPcs) : $barang->qty;
        
        // Pilih minimum dari kapasitas yang muat berdasarkan volume atau berat
        $qtyBisaMasuk = min($qtyBisaMasukBerat, $qtyBisaMasukVolume);

        if ($qtyBisaMasuk <= 0) {
            return redirect()->back()->with('error', 'Sisa kapasitas rak (Volume/Berat) tidak cukup untuk menampung minimal 1 satuan barang ini.');
        }

        // Kondisi Ploting Parsial
        if ($barang->qty > $qtyBisaMasuk) {
            $qtySisa = $barang->qty - $qtyBisaMasuk;
            $beratMasukSini = $qtyBisaMasuk * $beratPerPcs;
            $beratSisa = $qtySisa * $beratPerPcs;

            // Buat duplikat barang untuk sisa qty yang belum masuk
            $barangSisaBaru = $barang->replicate();
            $barangSisaBaru->qty = $qtySisa;
            $barangSisaBaru->berat_barang = $beratSisa;
            $barangSisaBaru->status = 'approved'; 
            $barangSisaBaru->zonasi_rak = null;
            $barangSisaBaru->level_rak = null;
            $barangSisaBaru->save();

            // Update barang saat ini untuk jumlah yang muat masuk ke rak
            $barang->update([
                'qty' => $qtyBisaMasuk,
                'berat_barang' => $beratMasukSini,
                'zonasi_rak' => $rakPilihan->kode_rak, 
                'level_rak' => $levelPilihan->nama_level, 
                'status' => 'diproses_operator'
            ]);

            return redirect()->back()->with('success', "Ploting Parsial Berhasil! $qtyBisaMasuk pcs diproses ke Rak {$rakPilihan->kode_rak} Level {$levelPilihan->nama_level}. Sisa $qtySisa pcs dikembalikan ke antrean.");
        } 
        else {
            // Ploting Penuh
            $barang->update([
                'zonasi_rak' => $rakPilihan->kode_rak, 
                'level_rak' => $levelPilihan->nama_level, 
                'status' => 'diproses_operator'
            ]);
            
            $this->recalculateCapacity($rakPilihan->kode_rak, $levelPilihan->nama_level);
            return redirect()->back()->with('success', "Seluruh barang ditugaskan ke Rak {$rakPilihan->kode_rak} Level {$levelPilihan->nama_level}.");
        }
    }
    
    public function foremanKirimRequestKeluar(Request $request) {
        $request->validate(['barang_masuk_id' => 'required', 'pemohon' => 'required', 'jumlah_keluar' => 'required|numeric']);
        BarangKeluar::create(['id_barang' => $request->barang_masuk_id, 'pemohon' => $request->pemohon, 'jumlah_keluar' => $request->jumlah_keluar, 'status_proses' => 'pending']);
        return redirect()->back()->with('success', 'Request barang keluar dikirim ke SPV.');
    }

    public function foremanRevisiBarangKeluar(Request $request, $id) {
        $bk = BarangKeluar::findOrFail($id);
        $request->validate([
            'barang_masuk_id' => 'required', 
            'pemohon' => 'required', 
            'jumlah_keluar' => 'required|numeric'
        ]);
        
        $bk->update([
            'id_barang' => $request->barang_masuk_id, 
            'pemohon' => $request->pemohon, 
            'jumlah_keluar' => $request->jumlah_keluar, 
            'status_proses' => 'pending' 
        ]);
        return redirect()->back()->with('success', 'Request pengeluaran berhasil direvisi dan dikirim ulang ke SPV.');
    }

    // ========================================================
    // 4. BAGIAN OPERATOR (MULTI-PAGE)
    // ========================================================

    public function operatorDashboard(Request $request)
    {
        $queryMasuk = BarangMasuk::query();
        $queryKeluar = BarangKeluar::query();
        $dateRange = $request->input('date_range');
        
        if ($dateRange) {
            $dates = explode(' to ', $dateRange);
            if (count($dates) == 2) {
                $start = $dates[0] . ' 00:00:00';
                $end = $dates[1] . ' 23:59:59';
                $queryMasuk->whereBetween('created_at', [$start, $end]);
                $queryKeluar->whereBetween('created_at', [$start, $end]);
            }
        }

        $tugasMasuk = (clone $queryMasuk)->where('status', 'diproses_operator')->count();
        $tugasKeluar = (clone $queryKeluar)->where('status_proses', 'approved')->count();

        return view('gudang.operator.index', compact('tugasMasuk', 'tugasKeluar', 'dateRange'));
    }

    public function opTugasPenempatan()
    {
        $tugasPenempatan = BarangMasuk::where('status', 'diproses_operator')->get()->map(function($item) {
            $rak = MasterRak::where('kode_rak', $item->zonasi_rak)->first();
            $item->area_gudang = $rak ? $rak->area_gudang : 'Indoor';
            return $item;
        });
        return view('gudang.operator.tugas_penempatan', compact('tugasPenempatan'));
    }

    public function opTugasPengeluaran()
    {
        $tugasPengeluaran = BarangKeluar::where('status_proses', 'approved')->get()->map(function($item) {
            $barang = BarangMasuk::find($item->id_barang);
            $item->nama_barang = $barang ? $barang->nama_barang : '-';
            $item->zonasi_rak = $barang ? $barang->zonasi_rak : '-';
            $item->level_rak = $barang ? $barang->level_rak : '-';
            $rak = MasterRak::where('kode_rak', $item->zonasi_rak)->first();
            $item->area_gudang = $rak ? $rak->area_gudang : 'Indoor';
            return $item;
        }); 
        return view('gudang.operator.tugas_pengeluaran', compact('tugasPengeluaran'));
    }

    public function opRiwayatTugas()
    {
        $riwayatPenempatan = BarangMasuk::whereIn('status', ['diproses_operator', 'terkonfirmasi', 'selesai'])
            ->get()->map(function($item) { 
                $item->jenis_tugas = 'penempatan'; 
                return $item; 
            });

        $riwayatRakPenuh = BarangMasuk::where('status', 'approved')
            ->whereNotNull('catatan_penolakan')
            ->get()->map(function($item) { 
                $item->jenis_tugas = 'rak_penuh'; 
                return $item; 
            });

        $riwayatPengeluaran = BarangKeluar::whereIn('status_proses', ['approved', 'selesai'])
            ->get()->map(function($item) {
                $item->jenis_tugas = 'pengeluaran';
                $barang = BarangMasuk::find($item->id_barang);
                $item->nama_barang = $barang ? $barang->nama_barang : 'Barang Terhapus';
                $item->zonasi_rak = $barang ? $barang->zonasi_rak : '-';
                $item->level_rak = $barang ? $barang->level_rak : '-';
                $rak = MasterRak::where('kode_rak', $item->zonasi_rak)->first();
                $item->area_gudang = $rak ? $rak->area_gudang : 'Indoor';
                return $item;
            });

        $riwayatTugas = $riwayatPenempatan->concat($riwayatPengeluaran)->concat($riwayatRakPenuh)->sortByDesc('updated_at');
        
        return view('gudang.operator.riwayat_tugas', compact('riwayatTugas'));
    }

    public function opRakPenuh($id) {
        $barang = BarangMasuk::findOrFail($id);
        
        $barang->update([
            'status' => 'approved', 
            'zonasi_rak' => null, 
            'level_rak' => null, 
            'catatan_penolakan' => 'Rak Aktual Penuh'
        ]);
        
        return redirect()->back()->with('error', 'Laporan rak penuh dikirim ke Foreman untuk re-plotting!');
    }

    public function opKonfirmasiPenempatan($id) {
        $barangBaruMasuk = BarangMasuk::findOrFail($id);

        $rak = MasterRak::where('kode_rak', $barangBaruMasuk->zonasi_rak)->first();
        $level = $rak ? MasterRakLevel::where('master_rak_id', $rak->id)->where('nama_level', $barangBaruMasuk->level_rak)->first() : null;

        $barangSamaDiRak = BarangMasuk::where('nama_barang', $barangBaruMasuk->nama_barang)
            ->where('nomor_part', $barangBaruMasuk->nomor_part)
            ->where('zonasi_rak', $barangBaruMasuk->zonasi_rak)
            ->where('level_rak', $barangBaruMasuk->level_rak)
            ->whereIn('status', ['terkonfirmasi', 'selesai'])
            ->where('id', '!=', $barangBaruMasuk->id)
            ->first();

        if ($barangSamaDiRak) {
            $barangSamaDiRak->increment('qty', $barangBaruMasuk->qty);
            $barangSamaDiRak->increment('berat_barang', $barangBaruMasuk->berat_barang);
            
            // Fix untuk data lama yang belum memiliki volume
            if (($barangSamaDiRak->volume == 0 || is_null($barangSamaDiRak->volume)) && $barangBaruMasuk->volume > 0) {
                $barangSamaDiRak->update([
                    'volume' => $barangBaruMasuk->volume,
                    'panjang' => $barangBaruMasuk->panjang,
                    'lebar' => $barangBaruMasuk->lebar,
                    'tinggi' => $barangBaruMasuk->tinggi
                ]);
            }
            
            $barangBaruMasuk->delete();
            $msg = 'Barang diletakkan dan stok tergabung otomatis dengan material di rak!';
        } 
        else {
            $barangBaruMasuk->update(['status' => 'terkonfirmasi']);
            $msg = 'Barang sukses diletakkan dan Kapasitas Master Rak telah diupdate.';
        }

        if($rak && $level) {
            $this->recalculateCapacity($rak->kode_rak, $level->nama_level);
        }

        return redirect()->back()->with('success', $msg);
    }

    public function opKonfirmasiPengeluaran($id) {
        $pengeluaran = BarangKeluar::findOrFail($id);
        
        if ($pengeluaran->status_proses == 'selesai') {
            return redirect()->back()->with('error', 'Tugas sudah selesai.');
        }

        $barang = BarangMasuk::find($pengeluaran->id_barang_masuk ?? $pengeluaran->id_barang);

        if ($barang) {
            $berat_satuan = $barang->qty > 0 ? ($barang->berat_barang / $barang->qty) : 0;
            $berat_keluar = $berat_satuan * $pengeluaran->jumlah_keluar;

            $barang->qty -= $pengeluaran->jumlah_keluar;
            $barang->berat_barang -= $berat_keluar;
            if ($barang->qty < 0) $barang->qty = 0;
            if ($barang->berat_barang < 0) $barang->berat_barang = 0;
            
            if ($barang->qty == 0) {
                $barang->status = 'habis';
            }
            $barang->save();

            if ($barang->zonasi_rak && $barang->level_rak) {
                $rak = MasterRak::where('kode_rak', $barang->zonasi_rak)->first();
                if ($rak) {
                    $level = MasterRakLevel::where('master_rak_id', $rak->id)->where('nama_level', $barang->level_rak)->first();
                    
                    $totalBeratDiLevel = BarangMasuk::where('zonasi_rak', $barang->zonasi_rak)
                        ->where('level_rak', $barang->level_rak)
                        ->whereIn('status', ['terkonfirmasi', 'selesai'])
                        ->sum('berat_barang');
                        
                    $totalBeratDiRak = BarangMasuk::where('zonasi_rak', $barang->zonasi_rak)
                        ->whereIn('status', ['terkonfirmasi', 'selesai'])
                        ->sum('berat_barang');
                    
                    if ($level) {
                        $this->recalculateCapacity($barang->zonasi_rak, $barang->level_rak);
                    }
                }
            }
        }

        $pengeluaran->update([
            'status_proses' => 'selesai',
            'waktu_dikeluarkan' => now()
        ]);

        return redirect()->back()->with('success', 'Barang berhasil dikeluarkan dari rak dan kapasitas rak telah disesuaikan secara real time.');
    }

    // ========================================================
    // 5. BAGIAN MANAGER PPC (MULTI-PAGE)
    // ========================================================

    public function managerDashboard(Request $request)
    {
        $queryMasuk = DB::table('barang_masuks');
        $queryKeluar = DB::table('transaksi_barang_keluar');
        $dateRange = $request->input('date_range');

        if ($dateRange) {
            $dates = explode(' to ', $dateRange);
            if (count($dates) == 2) {
                $start = $dates[0] . ' 00:00:00';
                $end = $dates[1] . ' 23:59:59';
                $queryMasuk->whereBetween('created_at', [$start, $end]);
                $queryKeluar->whereBetween('waktu_pengajuan', [$start, $end]); 
            }
        }

        $totalMasuk = (clone $queryMasuk)->where('status', 'terkonfirmasi')->sum('qty');
        $totalKeluar = (clone $queryKeluar)->sum('jumlah_keluar');
        $totalStok = (clone $queryMasuk)->sum('qty'); 
        $stokMenipis = (clone $queryMasuk)->where('qty', '<', 10)->count();

        return view('gudang.manager_ppc.index', compact('totalMasuk', 'totalKeluar', 'totalStok', 'stokMenipis', 'dateRange'));
    }

    public function managerLaporanMasuk(Request $request)
    {
        $query = DB::table('barang_masuks')->select('nama_barang', 'nomor_part', 'batch_no', 'kategori', 'qty', 'status', 'created_at');
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween(DB::raw('DATE(created_at)'), [$request->start_date, $request->end_date]);
        }
        
        $laporanMasuk = $query->latest()->get();
        return view('gudang.manager_ppc.laporan_masuk', compact('laporanMasuk'));
    }

    public function managerLaporanKeluar(Request $request)
    {
        $query = DB::table('transaksi_barang_keluar as tbk')
            ->join('barang_masuks as bm', 'tbk.id_barang', '=', 'bm.id')
            ->select('tbk.*', 'bm.nama_barang', 'bm.nomor_part', 'bm.batch_no', 'bm.kategori', 'bm.satuan');
            
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween(DB::raw('DATE(tbk.waktu_pengajuan)'), [$request->start_date, $request->end_date]);
        }
            
        $laporanKeluar = $query->orderBy('tbk.waktu_pengajuan', 'DESC')->get();
        return view('gudang.manager_ppc.laporan_keluar', compact('laporanKeluar'));
    }

    public function managerLaporanStok(Request $request)
    {
        $query = DB::table('barang_masuks')->select('id', 'nama_barang', 'nomor_part', 'batch_no', 'qty', 'zonasi_rak', 'kategori', 'satuan', 'status');
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween(DB::raw('DATE(created_at)'), [$request->start_date, $request->end_date]);
        }
        
        $laporanStok = $query->orderBy('nama_barang')->get();
        return view('gudang.manager_ppc.laporan_stok', compact('laporanStok'));
    }

    public function managerCetakPDF(Request $request)
    {
        $tipe = $request->query('tipe');
        $start = $request->query('start_date');
        $end = $request->query('end_date');
        $tanggal = now()->format('d-m-Y H:i:s');
        
        $periodeStr = ($start && $end) ? "Periode: " . date('d/m/Y', strtotime($start)) . " - " . date('d/m/Y', strtotime($end)) : "Periode: Semua Waktu";

        if ($tipe === 'masuk') {
            $query = DB::table('barang_masuks')
                ->select('nama_barang', 'nomor_part', 'batch_no', 'kategori', 'qty', 'status', 'created_at')
                ->whereIn('status', ['terkonfirmasi', 'selesai']);
            
            if ($start && $end) {
                $query->whereBetween(DB::raw('DATE(created_at)'), [$start, $end]);
            }
                
            $dataMasuk = $query->latest()->get();
                
            $pdf = Pdf::loadView('gudang.manager_ppc.pdf.masuk', [
                'laporan' => $dataMasuk, 
                'judul'   => 'Laporan Barang Masuk',
                'tanggal' => $tanggal,
                'periode' => $periodeStr
            ]);
            
            return $pdf->stream('Laporan_Barang_Masuk.pdf');
        } 
        elseif ($tipe === 'keluar') {
            $query = DB::table('transaksi_barang_keluar as tbk')
                ->join('barang_masuks as bm', 'tbk.id_barang', '=', 'bm.id')
                ->select('tbk.*', 'bm.nama_barang', 'bm.nomor_part', 'bm.batch_no', 'bm.kategori', 'bm.satuan')
                ->whereIn('tbk.status_proses', ['terkonfirmasi', 'selesai']);
                
            if ($start && $end) {
                $query->whereBetween(DB::raw('DATE(tbk.waktu_pengajuan)'), [$start, $end]);
            }
                
            $dataKeluar = $query->orderBy('tbk.waktu_pengajuan', 'DESC')->get();
                
            $pdf = Pdf::loadView('gudang.manager_ppc.pdf.keluar', [
                'laporan' => $dataKeluar, 
                'judul'   => 'Laporan Barang Keluar',
                'tanggal' => $tanggal,
                'periode' => $periodeStr
            ]);
            
            return $pdf->stream('Laporan_Barang_Keluar.pdf');
        } 
        elseif ($tipe === 'stok') {
            $query = DB::table('barang_masuks')
                ->select('id', 'nama_barang', 'nomor_part', 'batch_no', 'qty', 'zonasi_rak', 'kategori', 'satuan', 'status')
                ->whereIn('status', ['terkonfirmasi', 'selesai']);
            
            if ($start && $end) {
                $query->whereBetween(DB::raw('DATE(created_at)'), [$start, $end]);
            }
                
            $dataStok = $query->orderBy('nama_barang')->get();
                
            $pdf = Pdf::loadView('gudang.manager_ppc.pdf.stok', [
                'laporan' => $dataStok, 
                'judul'   => 'Laporan Stok & Peta Lokasi',
                'tanggal' => $tanggal,
                'periode' => $periodeStr
            ]);
            
            return $pdf->stream('Laporan_Stok_Lokasi.pdf');
        }
        
        abort(404, 'Tipe laporan tidak valid atau tidak ditemukan.');
    }
}