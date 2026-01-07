<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Arsip Dokumen</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 18px;
        }

        .header p {
            margin: 3px 0;
            font-size: 11px;
        }

        .info {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th {
            background-color: #7030A0;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }

        td {
            padding: 6px;
            font-size: 10px;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>SMKS ISLAM YPI 2 WAY JEPARA</h2>
        <p>Jl. Raya Way Jepara, Lampung Timur</p>
        <p>Telp: (0725) 123456 | Email: info@smkypi2.sch.id</p>
        <h3 style="margin-top: 15px;">LAPORAN ARSIP DOKUMEN</h3>
    </div>

    <div class="info">
        <table style="border: none; width: auto;">
            <tr style="border: none;">
                <td style="border: none; width: 150px;"><strong>Tahun Arsip</strong></td>
                <td style="border: none;">: {{ $filters['tahun_arsip'] ?? 'Semua' }}</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none;"><strong>Tanggal Cetak</strong></td>
                <td style="border: none;">: {{ now()->format('d M Y H:i') }}</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none;"><strong>Total Dokumen</strong></td>
                <td style="border: none;">: {{ $arsipDokumens->count() }} Dokumen</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 13%;">Kode Arsip</th>
                <th style="width: 30%;">Judul</th>
                <th style="width: 15%;">No. Dokumen</th>
                <th style="width: 13%;">Kategori</th>
                <th style="width: 10%;">Jenis</th>
                <th style="width: 8%;">Tahun</th>
                <th style="width: 7%;">Keamanan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($arsipDokumens as $index => $arsip)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $arsip->kode_arsip }}</td>
                    <td>{{ $arsip->judul }}</td>
                    <td>{{ $arsip->nomor_dokumen ?? '-' }}</td>
                    <td>{{ $arsip->kategori->nama ?? '-' }}</td>
                    <td>{{ strtoupper(str_replace('_', ' ', $arsip->jenis_dokumen)) }}</td>
                    <td style="text-align: center;">{{ $arsip->tahun_arsip }}</td>
                    <td>{{ strtoupper($arsip->tingkat_keamanan) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Way Jepara, {{ now()->format('d M Y') }}</p>
        <p style="margin-top: 60px;">
            <strong><u>Kepala Tata Usaha</u></strong>
        </p>
    </div>
</body>

</html>
