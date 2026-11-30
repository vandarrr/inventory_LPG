
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi Pangkalan Keluar</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 30px 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #202020;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 17px;
            margin: 0 0 6px;
        }

        .header h2 {
            font-size: 12px;
            margin: 0 0 5px;
        }

        .header p {
            font-size: 9px;
            color: #555;
            margin: 3px 0;
        }

        .document-title {
            text-align: center;
            margin-bottom: 20px;
        }

        .document-title h3 {
            font-size: 14px;
            margin: 0 0 5px;
        }

        .document-title p {
            color: #666;
            margin: 0;
            font-size: 9px;
        }

        .status {
            display: inline-block;
            background: #fff0f0;
            color: #b42318;
            border: 1px solid #e5aaaa;
            padding: 5px 12px;
            font-weight: bold;
            margin-top: 8px;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            background: #e8edf3;
            padding: 8px;
            border: 1px solid #cbd0d6;
            margin-top: 15px;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }

        .detail-table td {
            border: 1px solid #cbd0d6;
            padding: 9px;
            vertical-align: top;
        }

        .detail-table .label {
            width: 35%;
            color: #555;
            background: #f8f9fa;
        }

        .quantity-box {
            border: 1px solid #cbd0d6;
            padding: 15px;
            margin-top: 15px;
            text-align: center;
        }

        .quantity-label {
            font-size: 9px;
            color: #555;
        }

        .quantity-number {
            font-size: 23px;
            font-weight: bold;
            color: #b42318;
            margin-top: 6px;
        }

        .documentation {
            margin-top: 12px;
            text-align: center;
        }

        .documentation img {
            max-width: 450px;
            max-height: 300px;
            object-fit: contain;
        }

        .documentation-note {
            color: #777;
            font-size: 9px;
        }

        .footer {
            position: fixed;
            bottom: -15px;
            left: 0;
            right: 0;
            border-top: 1px solid #ccc;
            padding-top: 6px;
            text-align: right;
            font-size: 8px;
            color: #666;
        }

        .signature {
            margin-top: 45px;
            width: 100%;
            text-align: right;
        }

        .signature div {
            display: inline-block;
            width: 180px;
            text-align: center;
        }

        .signature-space {
            height: 55px;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">
        <h1>PT GEMA BUMI ARTA</h1>
        <h2>ADMINISTRASI DISTRIBUSI LPG</h2>
        <p>Dokumen transaksi penyaluran stok LPG kepada pangkalan</p>
        <p>Dicetak pada {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    {{-- JUDUL --}}
    <div class="document-title">
        <h3>BUKTI TRANSAKSI PANGKALAN KELUAR</h3>

        <p>
            Nomor Transaksi:
            <strong>{{ $transaksiPangkalan->nomor_transaksi }}</strong>
        </p>

        <span class="status">TRANSAKSI KELUAR</span>
    </div>

    {{-- INFORMASI TRANSAKSI --}}
    <div class="section-title">
        INFORMASI TRANSAKSI
    </div>

    <table class="detail-table">
        <tr>
            <td class="label">Nomor Transaksi</td>
            <td>
                <strong>{{ $transaksiPangkalan->nomor_transaksi }}</strong>
            </td>
        </tr>

        <tr>
            <td class="label">Tanggal Transaksi</td>
            <td>
                {{ $transaksiPangkalan->tanggal_transaksi
                    ? \Carbon\Carbon::parse($transaksiPangkalan->tanggal_transaksi)->format('d-m-Y')
                    : '-' }}
            </td>
        </tr>

        <tr>
            <td class="label">Jenis Transaksi</td>
            <td>Pangkalan Keluar</td>
        </tr>

        <tr>
            <td class="label">Nomor Surat Jalan</td>
            <td>
                {{ $transaksiPangkalan->nomor_surat_jalan ?: '-' }}
            </td>
        </tr>
    </table>

    {{-- INFORMASI PANGKALAN --}}
    <div class="section-title">
        INFORMASI PANGKALAN TUJUAN
    </div>

    <table class="detail-table">
        <tr>
            <td class="label">Nama Pangkalan</td>
            <td>
                {{ $transaksiPangkalan->pangkalan?->nama_pangkalan ?? '-' }}
            </td>
        </tr>

        <tr>
            <td class="label">Kode Pangkalan</td>
            <td>
                {{ $transaksiPangkalan->pangkalan?->kode_pangkalan ?? '-' }}
            </td>
        </tr>

        <tr>
            <td class="label">Pemilik</td>
            <td>
                {{ $transaksiPangkalan->pangkalan?->pemilik ?? '-' }}
            </td>
        </tr>

        <tr>
            <td class="label">Alamat</td>
            <td>
                {{ $transaksiPangkalan->pangkalan?->alamat ?? '-' }}
            </td>
        </tr>
    </table>

    {{-- INFORMASI SUPIR --}}
    <div class="section-title">
        INFORMASI PENGIRIMAN
    </div>

    <table class="detail-table">
        <tr>
            <td class="label">Nama Supir</td>
            <td>{{ $transaksiPangkalan->supir ?: '-' }}</td>
        </tr>

        <tr>
            <td class="label">Kontak Supir</td>
            <td>{{ $transaksiPangkalan->kontak ?: '-' }}</td>
        </tr>
    </table>

    {{-- JUMLAH --}}
    <div class="quantity-box">
        <div class="quantity-label">
            TOTAL LPG 3 KG YANG DISALURKAN
        </div>

        <div class="quantity-number">
            {{ number_format($transaksiPangkalan->jumlah, 0, ',', '.') }}
            TABUNG
        </div>
    </div>

    {{-- KETERANGAN --}}
    <div class="section-title">
        KETERANGAN
    </div>

    <table class="detail-table">
        <tr>
            <td>
                {{ $transaksiPangkalan->keterangan ?: 'Tidak ada keterangan.' }}
            </td>
        </tr>
    </table>

    {{-- DOKUMENTASI --}}
    <div class="section-title">
        DOKUMENTASI TRANSAKSI
    </div>

    <div class="documentation">

        @if(
            $transaksiPangkalan->dokumentasi &&
            file_exists(public_path('storage/' . $transaksiPangkalan->dokumentasi))
        )

            <img
                src="{{ public_path('storage/' . $transaksiPangkalan->dokumentasi) }}"
                alt="Dokumentasi Transaksi">

        @else

            <p class="documentation-note">
                Tidak ada dokumentasi transaksi.
            </p>

        @endif

    </div>

    {{-- TANDA TANGAN --}}
    <div class="signature">
        <div>
            <p>Petugas Administrasi</p>
            <div class="signature-space"></div>
            <strong>( ____________________ )</strong>
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        PT Gema Bumi Arta — Dokumen Transaksi Pangkalan Keluar
    </div>

</body>
</html>
