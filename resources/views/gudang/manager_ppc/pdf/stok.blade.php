<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $judul ?? 'Laporan' }}</title>
    <!DOCTYPE html>

<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $judul ?? 'Laporan Stok Barang' }}</title>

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
        line-height:1.5;
        color:#333;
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
        background:#f0f0f0;
        border:1px solid #000;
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

    .badge{
        display:inline-block;
        padding:3px 6px;
        font-size:10px;
        font-weight:bold;
        border-radius:3px;
    }

    .badge-success{
        background:#d4edda;
        color:#155724;
    }

    .badge-warning{
        background:#fff3cd;
        color:#856404;
    }

    .badge-danger{
        background:#f8d7da;
        color:#721c24;
    }

    .note-box{
        margin-top:20px;
        padding:10px;
        border:1px solid #ccc;
        background:#f8f9fa;
        font-size:10px;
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
    <h1>{{ $judul ?? 'LAPORAN STOK BARANG' }}</h1>
    <p>PT METINCA PRIMA INDUSTRIAL WORK JAKARTA</p>
    <p>Divisi Gudang & Produksi</p>
</div>

<!-- INFORMASI -->
<div class="info-row">

    <p>
        <strong>Tanggal Cetak :</strong>
        {{ $tanggal ?? now()->format('d-m-Y H:i:s') }}
    </p>

    <p>
        <strong>Total Material :</strong>
        {{ count($laporan) }} Item
    </p>

    <p>
        <strong>Sumber Data :</strong>
        Master Stok Barang Gudang
    </p>

</div>

<!-- TABEL -->
<table>

    <thead>
        <tr>
            <th width="5%">NO</th>
            <th width="25%">NAMA BARANG</th>
            <th width="15%">PART NUMBER</th>
            <th width="15%">BATCH NO</th>
            <th width="12%">KATEGORI</th>
            <th width="15%">ZONASI RAK</th>
            <th width="13%">STOK</th>
        </tr>
    </thead>

    <tbody>

    @forelse($laporan as $index => $item)

        <tr>

            <td class="text-center">
                {{ $index + 1 }}
            </td>

            <td>
                <strong>{{ $item->nama_barang }}</strong>
            </td>

            <td class="text-center">
                {{ isset($item->kategori) && $item->kategori == 'bahan_baku' ? '-' : ($item->nomor_part ?? '-') }}
            </td>

            <td class="text-center">
                {{ isset($item->kategori) && $item->kategori == 'bahan_baku' ? '-' : ($item->batch_no ?? '-') }}
            </td>

            <td class="text-center">
                {{ $item->kategori ?? '-' }}
            </td>

            <td class="text-center">
                {{ $item->zonasi_rak ?? '-' }}
            </td>

            <td class="text-center">
                <strong>{{ number_format($item->qty) }}</strong>
                {{ $item->satuan ?? 'Unit' }}
            </td>

        </tr>

    @empty

        <tr>
            <td colspan="7" class="text-center">
                Tidak ada data stok barang
            </td>
        </tr>

    @endforelse

        @php
            $totalStok = $laporan->sum('qty');
        @endphp

        <tr>
            <td colspan="6" class="text-right">
                <strong>Total Stok Gudang</strong>
            </td>
            <td class="text-center">
                <strong>{{ number_format($totalStok) }}</strong>
            </td>
        </tr>

        <tr>
            <td colspan="6" class="text-right">
                <strong>Total Material</strong>
            </td>
            <td class="text-center">
                <strong>{{ count($laporan) }}</strong>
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