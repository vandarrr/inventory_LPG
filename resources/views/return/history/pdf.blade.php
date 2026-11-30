
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Return LPG</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px 24px 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8px;
            color: #202020;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }

        .header h1 {
            font-size: 17px;
            margin: 0 0 5px;
        }

        .header h2 {
            font-size: 12px;
            margin: 0 0 5px;
        }

        .header p {
            font-size: 8px;
            margin: 0;
            color: #555;
        }

        .filter-info {
            margin: 10px 0;
            line-height: 1.7;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0;
        }

        .summary td {
            width: 50%;
            border: 1px solid #cbd0d6;
            padding: 8px;
        }

        .summary .masuk {
            background: #edf7ef;
        }

        .summary .keluar {
            background: #fff0f0;
        }

        .summary .label {
            font-size: 8px;
            color: #555;
        }

        .summary .number {
            font-size: 13px;
            font-weight: bold;
            margin-top: 4px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #b9bec5;
            padding: 5px 4px;
            vertical-align: top;
            word-wrap: break-word;
        }

        .report-table thead th {
            background: #e8edf3;
            text-align: center;
            font-weight: bold;
        }

        .report-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .footer {
            position: fixed;
            bottom: -20px;
            left: 0;
            right: 0;
            text-align: right;
            font-size: 7px;
            color: #666;
        }

        .nowrap {
            white-space: nowrap;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>LAPORAN TRANSAKSI RETURN LPG</h1>
        <h2>PT Gema Bumi Arta</h2>
        <p>Dokumen laporan administrasi Return Masuk dan Return Keluar</p>
        <p>Dicetak pada {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <div class="filter-info">
        <strong>Periode:</strong>
        {{ !empty($filters['tanggal_awal']) ? \Carbon\Carbon::parse($filters['tanggal_awal'])->format('d-m-Y') : 'Awal' }}
        s.d.
        {{ !empty($filters['tanggal_akhir']) ? \Carbon\Carbon::parse($filters['tanggal_akhir'])->format('d-m-Y') : 'Akhir' }}
        <br>

        <strong>Jenis:</strong>
        {{ !empty($filters['jenis_transaksi']) ? ($filters['jenis_transaksi'] === 'masuk' ? 'Return Masuk' : 'Return Keluar') : 'Semua Jenis' }}
        &nbsp; | &nbsp;

        <strong>Supir:</strong>
        {{ $filters['supir'] ?? '' ?: 'Semua Supir' }}
    </div>

    <table class="summary">
        <tr>
            <td class="masuk">
                <div class="label">TOTAL RETURN MASUK</div>
                <div class="number">
                    {{ number_format($totalMasuk, 0, ',', '.') }} tabung
                </div>
            </td>
            <td class="keluar">
                <div class="label">TOTAL RETURN KELUAR</div>
                <div class="number">
                    {{ number_format($totalKeluar, 0, ',', '.') }} tabung
                </div>
            </td>
        </tr>
    </table>

    <table class="report-table">
        <thead>
            <tr>
                <th style="width:3%">No.</th>
                <th style="width:10%">No. Transaksi</th>
                <th style="width:7%">Tanggal</th>
                <th style="width:8%">Jenis</th>
                <th style="width:9%">Pangkalan</th>
                <th style="width:8%">Supir</th>
                <th style="width:8%">Kontak</th>
                <th style="width:8%">Referensi</th>
                <th style="width:5%">Jumlah</th>
                <th style="width:16%">Keterangan</th>
                <th style="width:18%">Dokumentasi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transaksi as $item)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $item->nomor_transaksi }}</td>
                    <td class="center">
                        {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d-m-Y') }}
                    </td>
                    <td>
                        {{ $item->jenis_transaksi === 'masuk' ? 'Return Masuk' : 'Return Keluar' }}
                    </td>
                    <td>{{ $item->pangkalan?->nama_pangkalan ?? '-' }}</td>
                    <td>{{ $item->supir }}</td>
                    <td>{{ $item->kontak }}</td>
                    <td>{{ $item->nomor_referensi ?? '-' }}</td>
                    <td class="right">
                        {{ number_format($item->jumlah, 0, ',', '.') }}
                    </td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>
                        @if($item->dokumentasi)
                            {{ url('storage/' . $item->dokumentasi) }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="center">
                        Tidak ada transaksi yang sesuai dengan filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        PT Gema Bumi Arta — Laporan Return LPG
    </div>

</body>
</html>
