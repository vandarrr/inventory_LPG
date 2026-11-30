
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi Masuk</title>

    <style>
        @page {
            margin: 28px 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #263238;
            line-height: 1.5;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #1e293b;
            padding-bottom: 14px;
            margin-bottom: 22px;
        }

        .company {
            font-size: 17px;
            font-weight: bold;
            margin: 0;
        }

        .subtitle {
            font-size: 10px;
            color: #64748b;
            margin-top: 4px;
        }

        .report-title {
            font-size: 15px;
            font-weight: bold;
            margin-top: 18px;
            margin-bottom: 4px;
        }

        .transaction-number {
            font-size: 11px;
            color: #475569;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            background: #f1f5f9;
            padding: 8px;
            margin-top: 18px;
            margin-bottom: 0;
            border: 1px solid #dbe3ec;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .details td {
            padding: 8px;
            border: 1px solid #dbe3ec;
            vertical-align: top;
        }

        .label {
            width: 32%;
            font-weight: bold;
            background: #f8fafc;
        }

        .quantity {
            color: #15803d;
            font-size: 15px;
            font-weight: bold;
        }

        .description {
            min-height: 45px;
            white-space: pre-line;
        }

        .photo-section {
            margin-top: 18px;
            page-break-inside: avoid;
        }

        .photo {
            display: block;
            max-width: 100%;
            max-height: 320px;
            margin: 12px auto;
        }

        .no-photo {
            color: #64748b;
            font-style: italic;
            padding: 12px 0;
        }

        .footer {
            position: fixed;
            bottom: -12px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #64748b;
            border-top: 1px solid #dbe3ec;
            padding-top: 7px;
        }
    </style>
</head>
<body>

    <div class="header">
        <p class="company">PT GEMA BUMI ARTA</p>
        <div class="subtitle">Sistem Inventory dan Distribusi LPG</div>

        <div class="report-title">BUKTI TRANSAKSI PANGKALAN MASUK</div>

        <div class="transaction-number">
            Nomor: {{ $transaksiPangkalan->nomor_transaksi }}
        </div>
    </div>

    <div class="section-title">Informasi Transaksi</div>

    <table class="details">
        <tr>
            <td class="label">Nomor Transaksi</td>
            <td>{{ $transaksiPangkalan->nomor_transaksi ?: '-' }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Transaksi</td>
            <td>
                {{ $transaksiPangkalan->tanggal_transaksi
                    ? \Carbon\Carbon::parse($transaksiPangkalan->tanggal_transaksi)->translatedFormat('d F Y')
                    : '-' }}
            </td>
        </tr>
        <tr>
            <td class="label">Jenis Transaksi</td>
            <td>Transaksi Pangkalan Masuk</td>
        </tr>
        <tr>
            <td class="label">Produk</td>
            <td>LPG 3 Kg</td>
        </tr>
        <tr>
            <td class="label">Jumlah Diterima</td>
            <td class="quantity">
                +{{ number_format((int) $transaksiPangkalan->jumlah, 0, ',', '.') }} tabung
            </td>
        </tr>
    </table>

    <div class="section-title">Informasi Supir dan Surat Jalan</div>

    <table class="details">
        <tr>
            <td class="label">Nama Supir</td>
            <td>{{ $transaksiPangkalan->supir ?: '-' }}</td>
        </tr>
        <tr>
            <td class="label">Kontak Supir</td>
            <td>{{ $transaksiPangkalan->kontak ?: '-' }}</td>
        </tr>
        <tr>
            <td class="label">Nomor Surat Jalan</td>
            <td>{{ $transaksiPangkalan->nomor_surat_jalan ?: '-' }}</td>
        </tr>
        <tr>
            <td class="label">Keterangan</td>
            <td class="description">
                {{ $transaksiPangkalan->keterangan ?: 'Tidak ada keterangan.' }}
            </td>
        </tr>
    </table>

    <div class="photo-section">
        <div class="section-title">Dokumentasi Transaksi</div>

        @if ($transaksiPangkalan->dokumentasi)
            @php
                $pathFoto = storage_path(
                    'app/public/' . $transaksiPangkalan->dokumentasi
                );
            @endphp

            @if (is_file($pathFoto))
                <img
                    class="photo"
                    src="{{ $pathFoto }}"
                    alt="Dokumentasi transaksi">
            @else
                <div class="no-photo">
                    File dokumentasi tidak ditemukan pada penyimpanan.
                </div>
            @endif
        @else
            <div class="no-photo">
                Tidak ada dokumentasi foto untuk transaksi ini.
            </div>
        @endif
    </div>

    <div class="footer">
        PT Gema Bumi Arta — Dokumen dibuat pada
        {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>
