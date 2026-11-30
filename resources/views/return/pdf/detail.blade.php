
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        * { box-sizing: border-box; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            line-height: 1.35;
            color: #263238;
            margin: 0;
        }

        .top-line {
            height: 4px;
            background: {{ $warna }};
            margin-bottom: 12px;
        }

        .header {
            width: 100%;
            border-bottom: 1px solid #cbd2da;
            padding-bottom: 9px;
            margin-bottom: 12px;
        }

        .company {
            font-size: 17px;
            font-weight: bold;
            margin: 0 0 3px;
        }

        .muted { color: #667085; }

        .right { text-align: right; }

        .title {
            font-size: 14px;
            margin: 0 0 4px;
        }

        .section {
            font-weight: bold;
            font-size: 9px;
            margin: 12px 0 6px;
            padding-bottom: 4px;
            border-bottom: 1px solid #d8dee6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .info th, .info td {
            border: 1px solid #d8dee6;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }

        .info th {
            width: 32%;
            font-weight: normal;
            background: #f3f5f7;
            color: #475467;
        }

        .quantity {
            border: 1px solid {{ $warna }};
            padding: 8px 10px;
            margin-top: 9px;
            background: #fafafa;
        }

        .quantity strong {
            display: block;
            font-size: 17px;
            color: {{ $warna }};
            margin-top: 2px;
        }

        .notes {
            white-space: pre-wrap;
            overflow-wrap: break-word;
        }

        .photo {
            text-align: center;
            border: 1px solid #d8dee6;
            padding: 5px;
        }

        .photo img {
            max-width: 280px;
            max-height: 105px;
        }

        .signatures {
            margin-top: 14px;
            page-break-inside: avoid;
        }

        .signatures td {
            width: 50%;
            border: none;
            text-align: center;
            vertical-align: top;
            padding: 0 12px;
        }

        .sign-space { height: 35px; }

        .sign-name {
            border-top: 1px solid #98a2b3;
            padding-top: 4px;
        }

        .footer {
            border-top: 1px solid #d8dee6;
            margin-top: 12px;
            padding-top: 5px;
            text-align: center;
            font-size: 8px;
            color: #667085;
        }
    </style>
</head>
<body>
    <div class="top-line"></div>

    <table class="header">
        <tr>
            <td>
                <div class="company">PT Gema Bumi Arta</div>
                <div class="muted">Inventory System · Depok</div>
            </td>
            <td class="right">
                <strong style="color: {{ $warna }};">{{ $jenis }}</strong><br>
                <span class="muted">DOKUMEN TRANSAKSI</span>
            </td>
        </tr>
    </table>

    <h1 class="title">{{ $judul }}</h1>
    <div class="muted">
        Nomor: {{ $transaksiReturn->nomor_transaksi }}
    </div>

    <div class="section">INFORMASI TRANSAKSI</div>

    <table class="info">
        <tr>
            <th>Tanggal Transaksi</th>
            <td>
                {{ $transaksiReturn->tanggal_transaksi
                    ? \Carbon\Carbon::parse($transaksiReturn->tanggal_transaksi)->format('d/m/Y')
                    : '—' }}
            </td>
        </tr>
        <tr>
            <th>Jenis Transaksi</th>
            <td>{{ $jenis }}</td>
        </tr>
        @if ($transaksiReturn->jenis_transaksi === 'masuk')
            <tr>
                <th>Sumber</th>
                <td>Supir</td>
            </tr>
        @else
            <tr>
                <th>Pangkalan Tujuan</th>
                <td>{{ $transaksiReturn->pangkalan?->nama_pangkalan ?? '—' }}</td>
            </tr>
        @endif
        <tr>
            <th>Nama Supir</th>
            <td>{{ $transaksiReturn->supir ?: '—' }}</td>
        </tr>
        <tr>
            <th>Kontak</th>
            <td>{{ $transaksiReturn->kontak ?: '—' }}</td>
        </tr>
        <tr>
            <th>Nomor Referensi</th>
            <td>{{ $transaksiReturn->nomor_referensi ?: '—' }}</td>
        </tr>
        <tr>
            <th>Keterangan</th>
            <td class="notes">{{ $transaksiReturn->keterangan ?: '—' }}</td>
        </tr>
    </table>

    <div class="quantity">
        TOTAL LPG 3 KG
        <strong>
            {{ number_format($transaksiReturn->jumlah, 0, ',', '.') }}
            <span style="font-size:9px;font-weight:normal;">tabung</span>
        </strong>
    </div>

    <div class="section">DOKUMENTASI</div>

    @php
        $fileDokumentasi = $transaksiReturn->dokumentasi
            ? public_path('storage/' . $transaksiReturn->dokumentasi)
            : null;
    @endphp

    @if ($fileDokumentasi && file_exists($fileDokumentasi))
        <div class="photo">
            <img src="{{ $fileDokumentasi }}" alt="Dokumentasi Return">
        </div>
    @else
        <div class="muted">Tidak ada dokumentasi transaksi.</div>
    @endif

    <table class="signatures">
        <tr>
            <td>
                <div>
                    {{ $transaksiReturn->jenis_transaksi === 'masuk'
                        ? 'Diserahkan oleh,'
                        : 'Diserahkan oleh (Supir),' }}
                </div>
                <div class="sign-space"></div>
                <div class="sign-name">
                    {{ $transaksiReturn->supir ?: 'Nama Supir' }}
                </div>
            </td>
            <td>
                <div>
                    {{ $transaksiReturn->jenis_transaksi === 'masuk'
                        ? 'Diterima oleh,'
                        : 'Diterima oleh (Pangkalan),' }}
                </div>
                <div class="sign-space"></div>
                <div class="sign-name">
                    {{ $transaksiReturn->jenis_transaksi === 'keluar'
                        ? ($transaksiReturn->pangkalan?->nama_pangkalan ?? 'Nama Penerima')
                        : 'Nama Penerima' }}
                </div>
            </td>
        </tr>
    </table>

    <div class="footer">
        PT Gema Bumi Arta · {{ $transaksiReturn->nomor_transaksi }}
    </div>
</body>
</html>
