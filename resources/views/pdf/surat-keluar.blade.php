<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Surat Keluar</title>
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
            background-color: #70AD47;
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

        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }

        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background-color: #fff3cd;
            color: #856404;
        }

        .badge-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .badge-info {
            background-color: #d1ecf1;
            color: #0c5460;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>SMKS ISLAM YPI 2 WAY JEPARA</h2>
        <p>Jl. Raya Way Jepara, Lampung Timur</p>
        <p>Telp: (0725) 123456 | Email: info@smkypi2.sch.id</p>
        <h3 style="margin-top: 15px;">LAPORAN BUKU AGENDA SURAT KELUAR</h3>
    </div>

    <div class="info">
        <table style="border: none; width: auto;">
            <tr style="border: none;">
                <td style="border: none; width: 150px;"><strong>Periode</strong></td>
                <td style="border: none;">:
                    @if (isset($filters['dari']) && isset($filters['sampai']))
                        {{ \Carbon\Carbon::parse($filters['dari'])->format('d M Y') }} s/d
                        {{ \Carbon\Carbon::parse($filters['sampai'])->format('d M Y') }}
                    @else
                        Semua
                    @endif
                </td>
            </tr>
            <tr style="border: none;">
                <td style="border: none;"><strong>Tanggal Cetak</strong></td>
                <td style="border: none;">: {{ now()->format('d M Y H:i') }}</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none;"><strong>Total Surat</strong></td>
                <td style="border: none;">: {{ $suratKeluars->count() }} Surat</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">No. Surat</th>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 15%;">Tujuan</th>
                <th style="width: 30%;">Perihal</th>
                <th style="width: 10%;">Kategori</th>
                <th style="width: 15%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suratKeluars as $index => $surat)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $surat->nomor_surat }}</td>
                    <td>{{ $surat->tanggal_surat->format('d/m/Y') }}</td>
                    <td>{{ $surat->tujuan }}</td>
                    <td>{{ $surat->perihal }}</td>
                    <td>{{ $surat->kategori->nama ?? '-' }}</td>
                    <td>
                        <span
                            class="badge badge-{{ $surat->status == 'terkirim' ? 'success' : ($surat->status == 'menunggu_ttd' ? 'warning' : 'info') }}">
                            {{ strtoupper(str_replace('_', ' ', $surat->status)) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data</td>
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
