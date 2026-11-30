
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Pangkalan</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px 25px 30px 25px;
        }

        body {
            font-family: Arial, sans-serif;
            color: #222;
            font-size: 9px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .header h2 {
            font-size: 17px;
            margin: 0 0 5px;
        }

        .header h3 {
            font-size: 13px;
            margin: 0 0 5px;
        }

        .header p {
            font-size: 9px;
            margin: 0;
            color: #555;
        }

        .filter-info {
            margin-bottom: 12px;
            line-height: 1.7;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .summary th,
        .summary td {
            border: 1px solid #777;
            padding: 8px;
            text-align: center;
        }

        .summary th {
            background: #e9edf5;
        }

        .summary .masuk {
            color: #16834b;
            font-weight: bold;
        }

        .summary .keluar {
            color: #cf3535;
            font-weight: bold;
        }

        .summary .stok {
            color: #245ec7;
            font-weight: bold;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #777;
            padding: 6px 5px;
            vertical-align: top;
            overflow-wrap: break-word;
        }

        .report-table th {
            background: #e9edf5;
            text-align: center;
            font-size: 8px;
        }

        .report-table td {
            font-size: 8px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .badge-masuk {
            color: #16834b;
            font-weight: bold;
        }

        .badge-keluar {
            color: #cf3535;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 20px;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 8px;
            color: #555;
        }

        .signature {
            width: 220px;
            margin-left: auto;
            margin-top: 35px;
            text-align: center;
        }

        .signature-space {
            height: 55px;
        }

        .signature-line {
            border-top: 1px solid #333;
            padding-top: 5px;
        }

        .nowrap {
            white-space: nowrap;
        }

        tr {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">
        <h2>LAPORAN TRANSAKSI STOK PANGKALAN</h2>
        <h3>PT Gema Bumi Arta</h3>
        <p>
            Dicetak pada:
            {{ now()->format('d-m-Y H:i:s') }}
        </p>
    </div>


    {{-- INFORMASI FILTER --}}
    <div class="filter-info">

        <strong>Filter Laporan:</strong><br>

        Periode:
        {{ request('tanggal_awal') ? \Carbon\Carbon::parse(request('tanggal_awal'))->format('d-m-Y') : 'Awal' }}

        s.d.

        {{ request('tanggal_akhir') ? \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d-m-Y') : 'Akhir' }}

        <br>

        Jenis Transaksi:
        {{ request('jenis_transaksi')
            ? (request('jenis_transaksi') === 'masuk' ? 'Pangkalan Masuk' : 'Pangkalan Keluar')
            : 'Semua Jenis' }}

        <br>

        Nama Supir:
        {{ request('supir') ?: 'Semua Supir' }}

        <br>

        Pangkalan:
        {{ request('pangkalan_id')
            ? ($transaksi->firstWhere('pangkalan_id', request('pangkalan_id'))?->pangkalan?->nama_pangkalan ?? 'Tidak ditemukan')
            : 'Semua Pangkalan' }}

    </div>


    {{-- RINGKASAN --}}
    <table class="summary">

        <thead>
            <tr>
                <th>Total Pangkalan Masuk</th>
                <th>Total Pangkalan Keluar</th>
                <th>Stok Pangkalan Saat Ini</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td class="masuk">
                    {{ number_format($stokMasuk, 0, ',', '.') }}
                    Tabung
                </td>

                <td class="keluar">
                    {{ number_format($stokKeluar, 0, ',', '.') }}
                    Tabung
                </td>

                <td class="stok">
                    {{ number_format($stokPangkalan, 0, ',', '.') }}
                    Tabung
                </td>
            </tr>
        </tbody>

    </table>


    {{-- DETAIL TRANSAKSI --}}
    <table class="report-table">

        <thead>
            <tr>
                <th style="width: 3%;">No.</th>
                <th style="width: 11%;">Nomor Transaksi</th>
                <th style="width: 7%;">Tanggal</th>
                <th style="width: 9%;">Jenis</th>
                <th style="width: 11%;">Pangkalan Tujuan</th>
                <th style="width: 8%;">Supir</th>
                <th style="width: 9%;">Kontak</th>
                <th style="width: 10%;">No. Surat Jalan</th>
                <th style="width: 6%;">Jumlah</th>
                <th style="width: 15%;">Keterangan</th>
                <th style="width: 11%;">Dokumentasi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($transaksi as $item)

                <tr>

                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item->nomor_transaksi }}
                    </td>

                    <td class="text-center nowrap">
                        {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d-m-Y') }}
                    </td>

                    <td class="text-center">

                        @if($item->jenis_transaksi === 'masuk')
                            <span class="badge-masuk">
                                Pangkalan Masuk
                            </span>
                        @else
                            <span class="badge-keluar">
                                Pangkalan Keluar
                            </span>
                        @endif

                    </td>

                    <td>
                        {{ $item->pangkalan?->nama_pangkalan ?? '-' }}

                        @if($item->pangkalan?->kode_pangkalan)
                            <br>
                            <small>
                                {{ $item->pangkalan->kode_pangkalan }}
                            </small>
                        @endif
                    </td>

                    <td>
                        {{ $item->supir ?: '-' }}
                    </td>

                    <td>
                        {{ $item->kontak ?: '-' }}
                    </td>

                    <td>
                        {{ $item->nomor_surat_jalan ?: '-' }}
                    </td>

                    <td class="text-right">
                        {{ number_format($item->jumlah, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ $item->keterangan ?: '-' }}
                    </td>

                    <td>

                        @if($item->dokumentasi)

                            @php
                                $pathFoto = storage_path(
                                    'app/public/' . $item->dokumentasi
                                );
                            @endphp

                            @if(file_exists($pathFoto))
                                <img
                                    src="{{ $pathFoto }}"
                                    style="width: 65px; max-height: 55px; object-fit: contain;">
                            @else
                                File tidak ditemukan
                            @endif

                        @else
                            -
                        @endif

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="11" class="empty">
                        Tidak ada transaksi yang sesuai dengan filter.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


    {{-- TANDA TANGAN --}}
    <div class="signature">

        <p>
            Depok, {{ now()->format('d F Y') }}
            <br>
            Mengetahui,
        </p>

        <div class="signature-space"></div>

        <div class="signature-line">
            <strong>Administrator</strong>
        </div>

    </div>


    <div class="footer">
        Dokumen Laporan Transaksi Pangkalan LPG
        — PT Gema Bumi Arta
    </div>

</body>
</html>
