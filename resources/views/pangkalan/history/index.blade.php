
@extends('layouts.kai')

@section('title', 'History Pangkalan')
@section('page_title', 'History Pangkalan')

@section('content')

<div class="container-fluid pk-history-page">

    {{-- HEADER --}}
    <div class="pk-history-header no-print">

        <div>
            <div class="pk-breadcrumb">
                <span>Pangkalan</span>
                <i class="fas fa-chevron-right"></i>
                <span>History</span>
            </div>

            <h3 class="pk-page-title">
                History Transaksi Pangkalan
            </h3>

            <p class="pk-page-description">
                Riwayat seluruh transaksi Pangkalan Masuk dan Keluar.
            </p>
        </div>

        <div class="pk-header-actions">

            <button type="button"
                    class="pk-btn pk-btn-print"
                    onclick="window.print()">
                <i class="fas fa-print me-2"></i>
                Cetak
            </button>

            <a href="{{ route('pangkalan.history.export-excel', request()->query()) }}"
               class="pk-btn pk-btn-excel">
                <i class="fas fa-file-excel me-2"></i>
                Export Excel
            </a>

            <a href="{{ route('pangkalan.history.export-pdf', request()->query()) }}"
               class="pk-btn pk-btn-pdf">
                <i class="fas fa-file-pdf me-2"></i>
                Export PDF
            </a>

        </div>

    </div>


    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show no-print">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif


    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4 no-print">

        <div class="col-md-6 col-xl-4">
            <div class="pk-summary-card">

                <div class="pk-summary-icon icon-green">
                    <i class="fas fa-arrow-down"></i>
                </div>

                <div>
                    <span class="pk-summary-label">
                        Total Pangkalan Masuk
                    </span>

                    <h4 class="pk-summary-value text-success">
                        {{ number_format($totalMasuk, 0, ',', '.') }}
                    </h4>

                    <span class="pk-summary-unit">
                        Tabung LPG 3 Kg
                    </span>
                </div>

            </div>
        </div>


        <div class="col-md-6 col-xl-4">
            <div class="pk-summary-card">

                <div class="pk-summary-icon icon-red">
                    <i class="fas fa-arrow-up"></i>
                </div>

                <div>
                    <span class="pk-summary-label">
                        Total Pangkalan Keluar
                    </span>

                    <h4 class="pk-summary-value text-danger">
                        {{ number_format($totalKeluar, 0, ',', '.') }}
                    </h4>

                    <span class="pk-summary-unit">
                        Tabung LPG 3 Kg
                    </span>
                </div>

            </div>
        </div>


        <div class="col-md-6 col-xl-4">
            <div class="pk-summary-card">

                <div class="pk-summary-icon icon-blue">
                    <i class="fas fa-boxes-stacked"></i>
                </div>

                <div>
                    <span class="pk-summary-label">
                        Stok Pangkalan Saat Ini
                    </span>

                    <h4 class="pk-summary-value text-primary">
                        {{ number_format($stokPangkalan, 0, ',', '.') }}
                    </h4>

                    <span class="pk-summary-unit">
                        Tabung LPG 3 Kg
                    </span>
                </div>

            </div>
        </div>

    </div>


    {{-- FILTER --}}
    <div class="pk-card mb-4 no-print">

        <div class="pk-card-header">

            <div class="pk-card-heading-icon">
                <i class="fas fa-filter"></i>
            </div>

            <div>
                <h5>Filter Riwayat</h5>
                <p>Temukan transaksi berdasarkan kriteria tertentu.</p>
            </div>

        </div>


        <div class="pk-card-body">

            <form method="GET"
                  action="{{ route('pangkalan.history.index') }}">

                <div class="row g-3">

                    {{-- TANGGAL AWAL --}}
                    <div class="col-md-6 col-xl-3">

                        <label for="tanggal_awal" class="pk-form-label">
                            Tanggal Awal
                        </label>

                        <input type="date"
                               id="tanggal_awal"
                               name="tanggal_awal"
                               class="form-control pk-input"
                               value="{{ request('tanggal_awal') }}">

                    </div>


                    {{-- TANGGAL AKHIR --}}
                    <div class="col-md-6 col-xl-3">

                        <label for="tanggal_akhir" class="pk-form-label">
                            Tanggal Akhir
                        </label>

                        <input type="date"
                               id="tanggal_akhir"
                               name="tanggal_akhir"
                               class="form-control pk-input"
                               value="{{ request('tanggal_akhir') }}">

                    </div>


                    {{-- JENIS TRANSAKSI --}}
                    <div class="col-md-6 col-xl-3">

                        <label for="jenis_transaksi" class="pk-form-label">
                            Jenis Transaksi
                        </label>

                        <select name="jenis_transaksi"
                                id="jenis_transaksi"
                                class="form-select pk-input">

                            <option value="">Semua Jenis</option>

                            <option value="masuk"
                                @selected(request('jenis_transaksi') === 'masuk')>
                                Pangkalan Masuk
                            </option>

                            <option value="keluar"
                                @selected(request('jenis_transaksi') === 'keluar')>
                                Pangkalan Keluar
                            </option>

                        </select>

                    </div>


                    {{-- SUPIR --}}
                    <div class="col-md-6 col-xl-3">

                        <label for="supir" class="pk-form-label">
                            Nama Supir
                        </label>

                        <input type="text"
                               id="supir"
                               name="supir"
                               class="form-control pk-input"
                               value="{{ request('supir') }}"
                               placeholder="Cari nama supir">

                    </div>


                    {{-- PANGKALAN --}}
                    <div class="col-md-6">

                        <label for="pangkalan_id" class="pk-form-label">
                            Pangkalan Tujuan
                        </label>

                        <select name="pangkalan_id"
                                id="pangkalan_id"
                                class="form-select pk-input">

                            <option value="">Semua Pangkalan</option>

                            @foreach($pangkalans as $pangkalanItem)

                                <option value="{{ $pangkalanItem->id }}"
                                    @selected((string) request('pangkalan_id') === (string) $pangkalanItem->id)>

                                    {{ $pangkalanItem->nama_pangkalan }}
                                    ({{ $pangkalanItem->kode_pangkalan }})

                                </option>

                            @endforeach

                        </select>

                        <small class="pk-help">
                            Transaksi Pangkalan Masuk tidak memiliki pangkalan tujuan.
                        </small>

                    </div>


                    {{-- BUTTON FILTER --}}
                    <div class="col-md-6 d-flex align-items-end gap-2">

                        <button type="submit"
                                class="pk-btn pk-btn-primary">
                            <i class="fas fa-search me-2"></i>
                            Terapkan Filter
                        </button>

                        <a href="{{ route('pangkalan.history.index') }}"
                           class="pk-btn pk-btn-reset">
                            <i class="fas fa-sync-alt me-1"></i>
                            Reset
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- TABEL HISTORY --}}
    <div class="pk-card no-print">

        <div class="pk-card-header pk-table-header">

            <div>
                <div class="d-flex align-items-center gap-2">
                    <div class="pk-card-heading-icon">
                        <i class="fas fa-history"></i>
                    </div>

                    <div>
                        <h5>Daftar Riwayat Transaksi</h5>
                        <p>
                            Seluruh aktivitas Pangkalan Masuk dan Keluar.
                        </p>
                    </div>
                </div>
            </div>

            <span class="pk-total-badge">
                {{ number_format($transaksi->total()) }} Data
            </span>

        </div>


        <div class="table-responsive">

            <table class="table pk-table align-middle mb-0">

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
                                <span class="pk-row-number">
                                    {{ $transaksi->firstItem() + $loop->index }}
                                </span>
                            </td>


                            <td>
                                <div class="pk-transaction-number">
                                    {{ $item->nomor_transaksi }}
                                </div>
                            </td>


                            <td>
                                <span class="pk-date">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y') }}
                                </span>
                            </td>


                            <td>
                                @if($item->jenis_transaksi === 'masuk')

                                    <span class="pk-type-badge type-masuk">
                                        <i class="fas fa-arrow-down me-1"></i>
                                        Pangkalan Masuk
                                    </span>

                                @else

                                    <span class="pk-type-badge type-keluar">
                                        <i class="fas fa-arrow-up me-1"></i>
                                        Pangkalan Keluar
                                    </span>

                                @endif
                            </td>


                            <td>
                                <span class="pk-driver">
                                    {{ $item->supir ?: '-' }}
                                </span>
                            </td>


                            <td>
                                @if($item->pangkalan)

                                    <div class="pk-pangkalan-name">
                                        {{ $item->pangkalan->nama_pangkalan }}
                                    </div>

                                    <small class="pk-pangkalan-code">
                                        {{ $item->pangkalan->kode_pangkalan }}
                                    </small>

                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>


                            <td>
                                <strong class="pk-quantity">
                                    {{ number_format($item->jumlah, 0, ',', '.') }}
                                    <small>tabung</small>
                                </strong>
                            </td>


                            <td>
                                @if($item->dokumentasi)

                                    <a href="{{ asset('storage/' . $item->dokumentasi) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="pk-photo-link">

                                        <i class="fas fa-image me-1"></i>
                                        Lihat Foto

                                    </a>

                                @else

                                    <span class="text-muted">
                                        Tidak ada
                                    </span>

                                @endif
                            </td>


                            <td>
                                <div class="pk-action-group">

                                    {{-- DETAIL MASUK --}}
                                    @if($item->jenis_transaksi === 'masuk')

                                        <a href="{{ route('pangkalan.transaksi-masuk.show', $item->id) }}"
                                           class="pk-action-btn action-detail"
                                           title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                    @else

                                        {{-- DETAIL KELUAR --}}
                                        <a href="{{ route('pangkalan.transaksi-keluar.show', $item->id) }}"
                                           class="pk-action-btn action-detail"
                                           title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                    @endif


                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('pangkalan.history.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus transaksi {{ $item->nomor_transaksi }}? Data dan dokumentasi transaksi juga akan dihapus.');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="pk-action-btn action-delete"
                                                title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9">

                                <div class="pk-empty-state">
                                    <i class="fas fa-folder-open"></i>

                                    <h6>Tidak Ada Transaksi</h6>

                                    <p>
                                        Tidak ditemukan transaksi yang sesuai dengan filter.
                                    </p>
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        <div class="pk-table-footer">

            <div class="pk-pagination-info">

                Menampilkan
                <strong>{{ $transaksi->firstItem() ?? 0 }}</strong>
                sampai
                <strong>{{ $transaksi->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ $transaksi->total() }}</strong>
                transaksi

            </div>

            @if($transaksi->hasPages())
                <div>
                    {{ $transaksi->links() }}
                </div>
            @endif

        </div>

    </div>


    {{-- LAPORAN CETAK --}}
    <div id="print-report" class="print-report">

        <div class="report-heading">
            <h2>LAPORAN TRANSAKSI PANGKALAN</h2>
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
            {{ request('jenis_transaksi') ? (request('jenis_transaksi') === 'masuk' ? 'Pangkalan Masuk' : 'Pangkalan Keluar') : 'Semua Jenis' }}

            |

            Supir: {{ request('supir') ?: 'Semua Supir' }}

            |

            Pangkalan:
            {{ optional($pangkalans->firstWhere('id', request('pangkalan_id')))->nama_pangkalan ?? 'Semua Pangkalan' }}

        </div>


        <table class="report-summary">
            <tr>
                <th>Total Pangkalan Masuk</th>
                <td>{{ number_format($totalMasuk, 0, ',', '.') }} tabung</td>

                <th>Total Pangkalan Keluar</th>
                <td>{{ number_format($totalKeluar, 0, ',', '.') }} tabung</td>
            </tr>
        </table>


        <table class="report-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Transaksi</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Pangkalan Tujuan</th>
                    <th>Supir</th>
                    <th>Kontak</th>
                    <th>No. Surat Jalan</th>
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
                            {{ $item->jenis_transaksi === 'masuk' ? 'Pangkalan Masuk' : 'Pangkalan Keluar' }}
                        </td>

                        <td>
                            {{ $item->pangkalan?->nama_pangkalan ?? '-' }}
                        </td>

                        <td>{{ $item->supir ?: '-' }}</td>

                        <td>{{ $item->kontak ?: '-' }}</td>

                        <td>{{ $item->nomor_surat_jalan ?: '-' }}</td>

                        <td>
                            {{ number_format($item->jumlah, 0, ',', '.') }}
                        </td>

                        <td>{{ $item->keterangan ?: '-' }}</td>

                        <td>
                            {{ $item->dokumentasi
                                ? asset('storage/' . $item->dokumentasi)
                                : '-' }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="11">
                            Tidak ada transaksi sesuai filter.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>


        <p class="report-footer">
            Dokumen laporan transaksi Pangkalan — PT Gema Bumi Arta
        </p>

    </div>

</div>


{{-- STYLE --}}
<style>

    .pk-history-page {
        padding-bottom: 30px;
    }

    .pk-history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 23px;
    }

    .pk-breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 9px;
        color: #929baa;
        font-size: 12px;
    }

    .pk-breadcrumb i {
        font-size: 9px;
    }

    .pk-page-title {
        color: #202938;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .pk-page-description {
        color: #929baa;
        font-size: 13px;
        margin: 0;
    }

    .pk-header-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .pk-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 14px;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: .2s ease;
        cursor: pointer;
    }

    .pk-btn:hover {
        transform: translateY(-1px);
    }

    .pk-btn-print {
        background: #edf0ff;
        color: #615bd6;
    }

    .pk-btn-excel {
        background: #eaf8f0;
        color: #299b62;
    }

    .pk-btn-pdf {
        background: #fff0f0;
        color: #df4c4c;
    }

    .pk-btn-primary {
        background: #2463eb;
        color: #fff;
    }

    .pk-btn-primary:hover {
        background: #174fc9;
        color: #fff;
    }

    .pk-btn-reset {
        background: #f0f2f6;
        color: #697386;
    }

    .pk-btn-reset:hover {
        background: #e5e8ee;
        color: #455166;
    }

    .pk-summary-card {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px;
        min-height: 115px;
        height: 100%;
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(25,42,70,.035);
    }

    .pk-summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 49px;
        height: 49px;
        flex-shrink: 0;
        border-radius: 11px;
        font-size: 19px;
    }

    .icon-green {
        background: #eaf8f0;
        color: #299b62;
    }

    .icon-red {
        background: #fff0f0;
        color: #df4c4c;
    }

    .icon-blue {
        background: #edf3ff;
        color: #2463eb;
    }

    .pk-summary-label {
        display: block;
        color: #929baa;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .pk-summary-value {
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .pk-summary-unit {
        color: #a0a8b5;
        font-size: 10px;
    }

    .pk-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(25,42,70,.035);
    }

    .pk-card-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 19px 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .pk-card-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 41px;
        height: 41px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #edf3ff;
        color: #2463eb;
        font-size: 16px;
    }

    .pk-card-header h5 {
        color: #263449;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .pk-card-header p {
        color: #929baa;
        font-size: 11px;
        margin: 0;
    }

    .pk-card-body {
        padding: 22px;
    }

    .pk-form-label {
        display: block;
        color: #455166;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .pk-input {
        min-height: 42px;
        border: 1px solid #e2e7ef;
        border-radius: 8px;
        font-size: 12px;
        box-shadow: none !important;
    }

    .pk-input:focus {
        border-color: #8eafff;
        box-shadow: 0 0 0 3px rgba(36,99,235,.08) !important;
    }

    .pk-help {
        display: block;
        margin-top: 7px;
        color: #929baa;
        font-size: 10px;
    }

    .pk-table-header {
        justify-content: space-between;
    }

    .pk-total-badge {
        padding: 7px 11px;
        border-radius: 7px;
        background: #f1f5ff;
        color: #2463eb;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .pk-table {
        min-width: 1100px;
    }

    .pk-table thead th {
        background: #f8f9fc;
        color: #697386;
        padding: 15px 12px;
        border-bottom: 1px solid #e9edf3;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .4px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .pk-table tbody td {
        padding: 15px 12px;
        color: #566174;
        border-bottom: 1px solid #f0f2f6;
        font-size: 11px;
    }

    .pk-table tbody tr:hover {
        background: #fafbfe;
    }

    .pk-row-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 27px;
        height: 27px;
        border-radius: 7px;
        background: #f1f4f9;
        color: #697386;
        font-weight: 600;
    }

    .pk-transaction-number {
        color: #263449;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .pk-date {
        white-space: nowrap;
    }

    .pk-type-badge {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .type-masuk {
        background: #eaf8f0;
        color: #299b62;
    }

    .type-keluar {
        background: #fff0f0;
        color: #df4c4c;
    }

    .pk-driver {
        font-weight: 500;
        white-space: nowrap;
    }

    .pk-pangkalan-name {
        color: #354258;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .pk-pangkalan-code {
        color: #929baa;
        font-size: 10px;
    }

    .pk-quantity {
        color: #354258;
        white-space: nowrap;
    }

    .pk-quantity small {
        color: #929baa;
        font-size: 10px;
        font-weight: 400;
    }

    .pk-photo-link {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 6px;
        background: #edf3ff;
        color: #2463eb;
        font-size: 10px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .pk-photo-link:hover {
        background: #dce8ff;
        color: #174fc9;
    }

    .pk-action-group {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
    }

    .pk-action-group form {
        margin: 0;
    }

    .pk-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 31px;
        height: 31px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        text-decoration: none;
        font-size: 11px;
    }

    .action-detail {
        background: #edf3ff;
        color: #2463eb;
    }

    .action-delete {
        background: #fff0f0;
        color: #df4c4c;
    }

    .pk-action-btn:hover {
        filter: brightness(.95);
    }

    .pk-table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        padding: 15px 22px;
    }

    .pk-pagination-info {
        color: #929baa;
        font-size: 11px;
    }

    .pk-pagination-info strong {
        color: #455166;
    }

    .pk-table-footer .pagination {
        margin: 0;
    }

    .pk-empty-state {
        padding: 45px 15px;
        text-align: center;
    }

    .pk-empty-state i {
        color: #aeb7c5;
        font-size: 32px;
        margin-bottom: 12px;
    }

    .pk-empty-state h6 {
        color: #354258;
        font-weight: 700;
    }

    .pk-empty-state p {
        color: #929baa;
        font-size: 11px;
        margin: 0;
    }

    .print-report {
        display: none;
    }

    @media(max-width: 767px) {
        .pk-page-title {
            font-size: 19px;
        }

        .pk-header-actions {
            width: 100%;
        }

        .pk-header-actions .pk-btn {
            flex: 1;
        }

        .pk-card-body {
            padding: 16px;
        }

        .pk-table-header {
            padding: 15px;
        }

        .pk-table-footer {
            padding: 15px;
        }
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
