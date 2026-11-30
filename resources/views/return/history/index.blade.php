@extends('layouts.kai')

@section('title', 'History Return')
@section('page_title', 'History Return')

@section('content')
<div class="container-fluid history-return-page">

    <div class="page-header mb-4 d-flex justify-content-between align-items-center flex-wrap no-print">
        <div>
            <h3 class="fw-bold mb-1"></h3>
            <p class="text-muted mb-0">
                Riwayat seluruh transaksi Return Masuk dan Keluar.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="button"
                    class="btn btn-secondary"
                    onclick="window.print()">
                <i class="fas fa-print me-1"></i> Cetak
            </button>

            <a href="{{ route('return.history.export-excel', request()->query()) }}"
               class="btn btn-success">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </a>

            <a href="{{ route('return.history.export-pdf', request()->query()) }}"
               class="btn btn-danger">
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print"
             role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show no-print"
             role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="row mb-4 no-print">
        <div class="col-md-6 mb-3">
            <div class="card card-stats card-round h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Return Masuk</p>
                    <h3 class="fw-bold text-success mb-0">
                        {{ number_format($totalMasuk, 0, ',', '.') }}
                        <small class="fs-6">tabung</small>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card card-stats card-round h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Return Keluar</p>
                    <h3 class="fw-bold text-danger mb-0">
                        {{ number_format($totalKeluar, 0, ',', '.') }}
                        <small class="fs-6">tabung</small>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card mb-4 no-print">
        <div class="card-header">
            <h4 class="card-title">Filter Riwayat</h4>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('return.history.index') }}">
                <div class="row">

                    <div class="col-md-3 mb-3">
                        <label for="tanggal_awal" class="form-label">
                            Tanggal Awal
                        </label>
                        <input type="date"
                               id="tanggal_awal"
                               name="tanggal_awal"
                               class="form-control"
                               value="{{ request('tanggal_awal') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="tanggal_akhir" class="form-label">
                            Tanggal Akhir
                        </label>
                        <input type="date"
                               id="tanggal_akhir"
                               name="tanggal_akhir"
                               class="form-control"
                               value="{{ request('tanggal_akhir') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="jenis_transaksi" class="form-label">
                            Jenis Transaksi
                        </label>
                        <select name="jenis_transaksi"
                                id="jenis_transaksi"
                                class="form-select">
                            <option value="">Semua Jenis</option>
                            <option value="masuk"
                                @selected(request('jenis_transaksi') === 'masuk')>
                                Return Masuk
                            </option>
                            <option value="keluar"
                                @selected(request('jenis_transaksi') === 'keluar')>
                                Return Keluar
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="supir" class="form-label">
                            Nama Supir
                        </label>
                        <input type="text"
                               id="supir"
                               name="supir"
                               class="form-control"
                               value="{{ request('supir') }}"
                               placeholder="Cari nama supir">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="pangkalan_id" class="form-label">
                            Pangkalan Tujuan
                        </label>
                        <select name="pangkalan_id"
                                id="pangkalan_id"
                                class="form-select">
                            <option value="">Semua Pangkalan</option>

                            @foreach($pangkalan as $pangkalanItem)
                                <option value="{{ $pangkalanItem->id }}"
                                    @selected((string) request('pangkalan_id') === (string) $pangkalanItem->id)>
                                    {{ $pangkalanItem->nama_pangkalan }}
                                </option>
                            @endforeach
                        </select>

                        <small class="text-muted">
                            Return Masuk tidak memiliki pangkalan tujuan.
                        </small>
                    </div>

                    <div class="col-md-6 mb-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>
                            Terapkan Filter
                        </button>

                        <a href="{{ route('return.history.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Tabel riwayat di layar --}}
    <div class="card no-print">
        <div class="card-header">
            <h4 class="card-title">Daftar Riwayat Transaksi Return</h4>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor Transaksi</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Supir</th>
                            <th>Pangkalan Tujuan</th>
                            <th>Jumlah</th>
                            <th>Dokumentasi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transaksi as $item)
                            <tr>
                                <td>
                                    {{ $transaksi->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-bold">
                                    {{ $item->nomor_transaksi }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d-m-Y') }}
                                </td>

                                <td>
                                    @if($item->jenis_transaksi === 'masuk')
                                        <span class="badge bg-success">
                                            Return Masuk
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Return Keluar
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $item->supir }}</td>

                                <td>
                                    {{ $item->pangkalan?->nama_pangkalan ?? '-' }}
                                </td>

                                <td class="fw-bold">
                                    {{ number_format($item->jumlah, 0, ',', '.') }}
                                    tabung
                                </td>

                                <td>
                                    @if($item->dokumentasi)
                                        <a href="{{ asset('storage/' . $item->dokumentasi) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-image me-1"></i>
                                            Lihat Foto
                                        </a>
                                    @else
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">

                                        {{-- Tombol Detail --}}
                                        @if($item->jenis_transaksi === 'masuk')
                                            <a href="{{ route('return.transaksi-masuk.show', $item->id) }}"
                                               class="btn btn-sm btn-info text-white">
                                                <i class="fas fa-eye"></i>
                                                Detail
                                            </a>
                                        @else
                                            <a href="{{ route('return.transaksi-keluar.show', $item->id) }}"
                                               class="btn btn-sm btn-info text-white">
                                                <i class="fas fa-eye"></i>
                                                Detail
                                            </a>
                                        @endif

                                        {{-- Tombol Hapus untuk kedua jenis transaksi --}}
                                        <form
                                            action="{{ route('return.history.destroy', $item->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus {{ $item->jenis_transaksi === 'masuk' ? 'Return Masuk' : 'Return Keluar' }} {{ $item->nomor_transaksi }}? Data transaksi dan foto dokumentasinya juga akan dihapus.');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    Tidak ada transaksi yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $transaksi->links() }}
            </div>
        </div>
    </div>

    {{-- Laporan khusus cetak: mencakup seluruh hasil filter --}}
    <div id="print-report" class="print-report">

        <div class="report-heading">
            <h2>LAPORAN TRANSAKSI RETURN LPG</h2>
            <h3>PT Gema Bumi Arta</h3>
            <p>Dicetak pada {{ now()->format('d-m-Y H:i') }}</p>
        </div>

        <div class="report-filters">
            <strong>Filter laporan:</strong>
            Periode:
            {{ request('tanggal_awal') ? \Carbon\Carbon::parse(request('tanggal_awal'))->format('d-m-Y') : 'Awal' }}
            s.d.
            {{ request('tanggal_akhir') ? \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d-m-Y') : 'Akhir' }}
            |
            Jenis:
            {{ request('jenis_transaksi') ? (request('jenis_transaksi') === 'masuk' ? 'Return Masuk' : 'Return Keluar') : 'Semua Jenis' }}
            |
            Supir: {{ request('supir') ?: 'Semua Supir' }}
            |
            Pangkalan:
            {{ optional($pangkalan->firstWhere('id', request('pangkalan_id')))->nama_pangkalan ?? 'Semua Pangkalan' }}
        </div>

        <table class="report-summary">
            <tr>
                <th>Total Return Masuk</th>
                <td>{{ number_format($totalMasuk, 0, ',', '.') }} tabung</td>
                <th>Total Return Keluar</th>
                <td>{{ number_format($totalKeluar, 0, ',', '.') }} tabung</td>
            </tr>
        </table>

        <table class="report-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Pangkalan Tujuan</th>
                    <th>Supir</th>
                    <th>Kontak</th>
                    <th>Referensi</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                    <th>Dokumentasi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transaksiCetak as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nomor_transaksi }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d-m-Y') }}
                        </td>
                        <td>
                            {{ $item->jenis_transaksi === 'masuk' ? 'Return Masuk' : 'Return Keluar' }}
                        </td>
                        <td>{{ $item->pangkalan?->nama_pangkalan ?? '-' }}</td>
                        <td>{{ $item->supir }}</td>
                        <td>{{ $item->kontak }}</td>
                        <td>{{ $item->nomor_referensi ?? '-' }}</td>
                        <td>{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                        <td>
                            @if($item->dokumentasi)
                                {{ asset('storage/' . $item->dokumentasi) }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center">
                            Tidak ada transaksi sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <p class="report-footer">
            Dokumen laporan Return LPG — PT Gema Bumi Arta
        </p>
    </div>

</div>

<style>
    .print-report {
        display: none;
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 12mm 8mm;
        }

        body {
            background: #fff !important;
            color: #000 !important;
            font-family: Arial, sans-serif !important;
            font-size: 9px !important;
        }

        body * {
            visibility: hidden !important;
        }

        #print-report,
        #print-report * {
            visibility: visible !important;
        }

        #print-report {
            display: block !important;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            color: #000 !important;
        }

        .report-heading {
            text-align: center;
            margin-bottom: 15px;
        }

        .report-heading h2 {
            font-size: 17px;
            font-weight: bold;
            margin: 0 0 5px;
        }

        .report-heading h3 {
            font-size: 13px;
            margin: 0 0 5px;
        }

        .report-heading p {
            margin: 0;
        }

        .report-filters {
            margin-bottom: 10px;
            font-size: 9px;
        }

        .report-summary,
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .report-summary th,
        .report-summary td,
        .report-table th,
        .report-table td {
            border: 1px solid #555 !important;
            padding: 5px 4px !important;
            color: #000 !important;
            overflow-wrap: anywhere;
        }

        .report-summary th,
        .report-table thead th {
            background: #e8edf3 !important;
            font-weight: bold;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .report-table {
            table-layout: fixed;
            font-size: 8px;
        }

        .report-table th:nth-child(1) { width: 3%; }
        .report-table th:nth-child(2) { width: 10%; }
        .report-table th:nth-child(3) { width: 7%; }
        .report-table th:nth-child(4) { width: 8%; }
        .report-table th:nth-child(5) { width: 9%; }
        .report-table th:nth-child(6) { width: 8%; }
        .report-table th:nth-child(7) { width: 8%; }
        .report-table th:nth-child(8) { width: 8%; }
        .report-table th:nth-child(9) { width: 5%; }
        .report-table th:nth-child(10) { width: 16%; }
        .report-table th:nth-child(11) { width: 18%; }

        .report-table tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .report-footer {
            margin-top: 12px;
            text-align: right;
            font-size: 8px;
        }
    }
</style>
@endsection
