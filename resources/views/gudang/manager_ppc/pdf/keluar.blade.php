<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $judul ?? 'Laporan' }}</title>
    <!DOCTYPE html>

<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $judul ?? 'Laporan Barang Keluar' }}</title>

```
<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
    }

    body{
        font-family:Arial, sans-serif;
        font-size:12px;
        color:#333;
        line-height:1.5;
    }

    .container{
        width:100%;
        padding:20px;
    }

    .header{
        text-align:center;
        margin-bottom:25px;
        border-bottom:2px solid #000;
        padding-bottom:15px;
    }

    .header h1{
        font-size:18px;
        margin-bottom:5px;
    }

    .header p{
        font-size:11px;
        margin:2px 0;
    }

    .info-row{
        margin-bottom:20px;
        font-size:11px;
    }

    .info-row p{
        margin-bottom:5px;
    }

    table{
        width:90%;
        border-collapse:collapse;
        margin-top:15px;
        margin-left:auto;
        margin-right:auto;
    }

    table thead th{
        border:1px solid #000;
        background:#f0f0f0;
        padding:8px;
        text-align:center;
        font-size:11px;
    }

    table tbody td{
        border:1px solid #000;
        padding:8px;
        font-size:11px;
    }

    .text-center{
        text-align:center;
    }

    .text-right{
        text-align:right;
    }

    .stamp-area{
        margin-top:50px;
        width:100%;
    }

    .stamp{
        width:40%;
        float:left;
        text-align:center;
    }

    .stamp-right{
        width:40%;
        float:right;
        text-align:center;
    }

    .stamp-line{
        margin-top:60px;
        border-top:1px solid #000;
        padding-top:5px;
    }

    .footer{
        clear:both;
        margin-top:100px;
        border-top:1px solid #ccc;
        padding-top:10px;
        text-align:center;
        font-size:10px;
        color:#666;
    }
</style>
```

</head>

<body>

<div class="container">

```
<!-- HEADER -->
<div class="header">
    <h1>{{ $judul ?? 'LAPORAN BARANG KELUAR' }}</h1>
    <p>PT METINCA PRIMA INDUSTRIAL WORK JAKARTA</p>
    <p>Divisi Gudang & Produksi</p>
</div>

<!-- INFO LAPORAN -->
<div class="info-row">
    <p>
        <strong>Tanggal Cetak :</strong>
        {{ $tanggal ?? now()->format('d-m-Y H:i:s') }}
    </p>

    <p>
        <strong>Total Data :</strong>
        {{ count($laporan) }} Transaksi
    </p>

    <p>
        <strong>Sumber Data :</strong>
        Transaksi Barang Keluar Gudang
    </p>
</div>

<!-- TABEL -->
<table>
    <thead>
        <tr>
            <th width="5%">NO</th>
            <th width="13%">TANGGAL</th>
            <th width="24%">NAMA BARANG</th>
            <th width="14%">PART NUMBER</th>
            <th width="15%">BATCH NO</th>
            <th width="19%">PEMOHON / TUJUAN</th>
            <th width="10%">QTY KELUAR</th>
        </tr>
    </thead>

    <tbody>

    @forelse($laporan as $index => $item)

        <tr>

            <td class="text-center">
                {{ $index + 1 }}
            </td>

            <td class="text-center">
                {{ $item->waktu_pengajuan
                    ? \Carbon\Carbon::parse($item->waktu_pengajuan)->format('d/m/Y')
                    : '-' }}
            </td>

            <td>
                {{ $item->nama_barang }}
            </td>

            <td class="text-center">
                {{ isset($item->kategori) && $item->kategori == 'bahan_baku' ? '-' : ($item->nomor_part ?? '-') }}
            </td>

            <td class="text-center">
                {{ isset($item->kategori) && $item->kategori == 'bahan_baku' ? '-' : ($item->batch_no ?? '-') }}
            </td>

            <td>
                {{ $item->pemohon ?? $item->tujuan ?? '-' }}
            </td>

            <td class="text-center">
                <strong>
                    {{ number_format($item->jumlah_keluar) }}
                </strong>
                {{ $item->satuan ?? 'Unit' }}
            </td>

        </tr>

    @empty

        <tr>
            <td colspan="7" class="text-center">
                Tidak ada data barang keluar
            </td>
        </tr>

    @endforelse

        @php
            $totalKeluar = $laporan->sum('jumlah_keluar');
        @endphp
        
        <tr>
            <td colspan="6" class="text-right">
                <strong>Total Barang Keluar</strong>
            </td>
            <td class="text-center">
                <strong>{{ number_format($totalKeluar) }}</strong>
            </td>
        </tr>

    </tbody>
</table>

<!-- TANDA TANGAN -->
<div class="stamp-area">

    <div class="stamp">
        <p>Mengetahui,</p>
        <p>Manager PPC</p>

        <div class="stamp-line">
            ( __________________ )
        </div>
    </div>

    <div class="stamp-right">
        <p>Dibuat Oleh,</p>
        <p>Supervisor Gudang</p>

        <div class="stamp-line">
            ( __________________ )
        </div>
    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    Dokumen ini dicetak otomatis oleh Sistem Informasi Gudang
    pada {{ now()->format('d M Y H:i:s') }}
</div>
```

</div>

</body>
</html>

    </div>
</body>
</html>