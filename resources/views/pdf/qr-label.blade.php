<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>QR Label</title>
    <style>
        @page {
            margin: 5mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            text-align: center;
        }

        .container {
            border: 2px solid #000;
            padding: 8px;
            width: 90mm;
            height: 70mm;
        }

        .header {
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 3px;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
        }

        .qr-code {
            margin: 3px auto;
            text-align: center;
        }

        .qr-code img {
            width: 90px;
            height: 90px;
        }

        .info {
            font-size: 8px;
            margin-top: 3px;
            text-align: left;
            padding: 0 5px;
        }

        .info-row {
            margin: 2px 0;
            word-wrap: break-word;
        }

        .label {
            font-weight: bold;
        }

        .footer {
            font-size: 7px;
            color: #666;
            margin-top: 3px;
            border-top: 1px solid #ccc;
            padding-top: 2px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            SMKS ISLAM YPI 2 WAY JEPARA<br>
            SISTEM KEARSIPAN DIGITAL
        </div>

        <div class="qr-code">
            <img src="{{ $qrCodeBase64 }}" alt="QR">
        </div>

        <div class="info">
            <div class="info-row">
                <span class="label">Jenis:</span> {{ $type }}
            </div>
            <div class="info-row">
                <span class="label">Nomor:</span> {{ $nomor }}
            </div>
            <div class="info-row">
                <span class="label">{{ $info1_label }}:</span> {{ $info1_value }}
            </div>
            <div class="info-row">
                <span class="label">{{ $info2_label }}:</span> {{ $info2_value }}
            </div>
        </div>

        <div class="footer">
            Scan QR untuk akses digital<br>
            {{ $printed_at }}
        </div>
    </div>
</body>

</html>
