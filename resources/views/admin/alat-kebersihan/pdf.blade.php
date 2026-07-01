<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris Alat Kebersihan Kantor</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            color: #1f2937;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo-box {
            display: inline-block;
            width: 42px;
            height: 42px;
            line-height: 42px;
            background-color: #003368;
            color: #ffffff;
            font-weight: bold;
            font-size: 16px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 8px;
        }

        .brand-name {
            font-size: 14px;
            font-weight: bold;
            color: #003368;
            letter-spacing: 1px;
        }

        .report-title {
            font-size: 18px;
            font-weight: bold;
            margin: 10px 0 4px;
            color: #1f2937;
        }

        .report-date {
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background-color: #003368;
            color: #ffffff;
            text-transform: uppercase;
            font-size: 10px;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .foto-alat {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="logo-box">SI</div>
        <div class="brand-name">SI INVENTARIS</div>
        <div class="report-title">Laporan Inventaris Alat Kebersihan</div>
        <div class="report-date">Tanggal Cetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width:25px;">No</th>
                <th>Nama Alat</th>
                <th>Jenis</th>
                <th>Kondisi</th>
                <th>Lokasi Penyimpanan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->nama_alat }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->kondisi }}</td>
                    <td>{{ $item->lokasi_penyimpanan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada data alat kebersihan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
