<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Wisata - Astra Beach</title>
    <style>
        @page {
            margin: 20mm;
            @bottom-center {
                content: "Halaman " counter(page) " dari " counter(pages);
                font-family: 'DejaVu Sans', sans-serif;
                font-size: 10px;
                color: #666;
            }
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px solid #006994;
            padding-bottom: 15px;
        }
        .header h1 {
            color: #006994;
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #006994;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 12px;
            border: 1px solid #006994;
        }
        td {
            padding: 8px 10px;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background-color: #f5deb3;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA DESTINASI WISATA - ASTRA BEACH</h1>
        <p>Portal & Manajemen Wisata Pantai</p>
        <p>NIM: 251011700507 - Rekayasa Web UAS</p>
    </div>

    <div class="info">
        <div>
            <strong>Tanggal Cetak:</strong> {{ $tanggalCetak }}
        </div>
        <div>
            <strong>Total Destinasi:</strong> {{ $wisatas->count() }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 15%;">ID Wisata</th>
                <th style="width: 30%;">Nama Wisata</th>
                <th style="width: 25%;">Lokasi</th>
                <th style="width: 15%;" class="text-right">Harga Tiket</th>
                <th style="width: 20%;">Jam Operasional</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($wisatas as $wisata)
            <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td><strong>{{ $wisata->id_wisata }}</strong></td>
                <td>{{ $wisata->nama_wisata }}</td>
                <td>{{ $wisata->lokasi }}</td>
                <td class="text-right">Rp {{ number_format($wisata->harga_tiket, 0, ',', '.') }}</td>
                <td>{{ $wisata->jam_operasional }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh Admin Astra Beach - Halaman ini adalah laporan resmi data destinasi wisata pantai Astra Beach.</p>
    </div>
</body>
</html>