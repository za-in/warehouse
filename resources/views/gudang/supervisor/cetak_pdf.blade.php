<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Stok</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; font-weight: bold; }
        .header h1 { margin: 0; padding: 0; font-size: 22px; text-transform: uppercase; }
        .header h2 { margin: 5px 0 0 0; font-size: 18px; text-transform: uppercase; }
        .header h3 { margin: 5px 0 0 0; font-size: 16px; text-transform: uppercase; font-weight: normal; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px 8px; text-align: left; vertical-align: middle; }
        th { text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .date-print { text-align: right; margin-bottom: 5px; font-size: 11px; font-style: italic; }
    </style>
</head>
<body>

    <div class="header">
        <h1>P.T. Metinca Prima Industrial Works</h1>
        <h2>FOUNDRY DIVISION</h2>
        <h3>LAPORAN STOCK CASTING GUDANG</h3>
    </div>
    
    <div class="date-print">
        Tanggal Cetak: {{ $tanggal }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Nama Material</th>
                <th style="width: 10%;">Part No</th>
                <th style="width: 10%;">Batch No</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 10%;">Lokasi Rak</th>
                <th style="width: 20%;">Dimensi / Volume</th>
                <th style="width: 10%;">Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse($masterStok as $index => $stok)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $stok->nama_barang }}</td>
                <td class="text-center">{{ $stok->nomor_part ?? '-' }}</td>
                <td class="text-center">{{ $stok->batch_no ?? '-' }}</td>
                <td class="text-center">
                    @if($stok->kategori == 'bahan_baku')
                        Raw Material
                    @elseif($stok->kategori == 'barang_jadi')
                        Barang Casting
                    @else
                        {{ strtoupper($stok->kategori) }}
                    @endif
                </td>
                <td class="text-center">
                    @if($stok->zonasi_rak == 'diluar_gudang')
                        Di Luar Gudang
                    @else
                        Rak {{ $stok->zonasi_rak }} - Lvl {{ $stok->level_rak }}
                    @endif
                </td>
                <td class="text-center">
                    @if($stok->volume > 0)
                        {{ rtrim(rtrim(number_format($stok->panjang, 2), '0'), '.') }}x{{ rtrim(rtrim(number_format($stok->lebar, 2), '0'), '.') }}x{{ rtrim(rtrim(number_format($stok->tinggi, 2), '0'), '.') }} cm<br>
                        ({{ rtrim(rtrim(number_format($stok->volume, 2), '0'), '.') }} cm³)
                    @else
                        -
                    @endif
                </td>
                <td class="text-center"><b>{{ $stok->qty }}</b> {{ strtoupper($stok->satuan) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Data stok tidak tersedia.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <table style="width: 100%; border: none; margin-top: 40px;">
        <tr style="border: none;">
            <td style="width: 70%; border: none;"></td>
            <td style="width: 30%; text-align: center; border: none;">
                <p style="margin: 0;">Bekasi, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                <p style="margin: 5px 0 0 0;">Mengetahui,</p>
                <p style="margin: 5px 0 0 0;"><strong>Supervisor Gudang</strong></p>
                <br><br><br><br><br>
                <p style="margin: 0;"><strong>( ______________________ )</strong></p>
            </td>
        </tr>
    </table>

</body>
</html>