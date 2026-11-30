
@extends('layouts.kai')

@section('title', 'Detail Pangkalan Keluar')
@section('page_title', 'Detail Pangkalan Keluar')

@section('content_wrapper_class', 'container-fluid detail-content-wrapper')
@section('content_inner_class', 'detail-content-inner')
@section('hide_page_header', true)

@section('content')

<div class="pk-detail-page">

    {{-- HEADER --}}
    <div class="pk-detail-header">
        <div>
            <div class="pk-breadcrumb">
                <span>Pangkalan</span>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ route('pangkalan.transaksi-keluar.index') }}">
                    Transaksi Keluar
                </a>
                <i class="fas fa-chevron-right"></i>
                <span>Detail</span>
            </div>

            <h3 class="pk-page-title">Detail Transaksi Pangkalan Keluar</h3>

            <p class="pk-page-description">
                Informasi lengkap transaksi distribusi LPG 3 Kg ke pangkalan.
            </p>
        </div>

        <div class="pk-header-actions no-print">

            <a href="{{ route('pangkalan.transaksi-keluar.edit', $transaksiPangkalan->id) }}"
               class="pk-btn pk-btn-edit">
                <i class="fas fa-pen"></i>
                Edit
            </a>

            @if(Route::has('pangkalan.transaksi-keluar.pdf'))
                <a href="{{ route('pangkalan.transaksi-keluar.pdf', $transaksiPangkalan->id) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="pk-btn pk-btn-pdf">
                    <i class="fas fa-file-pdf"></i>
                    PDF
                </a>
            @endif

            <button type="button"
                    onclick="window.print()"
                    class="pk-btn pk-btn-print">
                <i class="fas fa-print"></i>
                Print
            </button>

            <a href="{{ route('pangkalan.transaksi-keluar.index') }}"
               class="pk-btn pk-btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>

        </div>
    </div>

    {{-- IDENTITAS TRANSAKSI --}}
    <div class="pk-identity-card">

        <div class="pk-identity-left">

            <div class="pk-identity-icon">
                <i class="fas fa-truck-loading"></i>
            </div>

            <div>
                <span class="pk-identity-label">Nomor Transaksi</span>

                <h5 class="pk-identity-number">
                    {{ $transaksiPangkalan->nomor_transaksi }}
                </h5>

                <span class="pk-identity-date">
                    <i class="far fa-calendar-alt me-1"></i>
                    {{ $transaksiPangkalan->tanggal_transaksi
                        ? \Carbon\Carbon::parse($transaksiPangkalan->tanggal_transaksi)->translatedFormat('d F Y')
                        : '-' }}
                </span>
            </div>

        </div>

        <div class="pk-status">
            <span class="pk-status-dot"></span>
            TRANSAKSI KELUAR
        </div>

    </div>

    {{-- INFORMASI UTAMA --}}
    <div class="row g-3 mb-3">

        {{-- INFORMASI TRANSAKSI --}}
        <div class="col-lg-6">
            <div class="pk-info-card h-100">

                <div class="pk-card-heading">
                    <div class="pk-card-icon icon-blue">
                        <i class="fas fa-file-invoice"></i>
                    </div>

                    <div>
                        <h5>Informasi Transaksi</h5>
                        <p>Data utama pengeluaran stok Pangkalan</p>
                    </div>
                </div>

                <div class="pk-info-list">

                    <div class="pk-info-item">
                        <span>Nomor Transaksi</span>
                        <strong>{{ $transaksiPangkalan->nomor_transaksi ?: '-' }}</strong>
                    </div>

                    <div class="pk-info-item">
                        <span>Tanggal Transaksi</span>
                        <strong>
                            {{ $transaksiPangkalan->tanggal_transaksi
                                ? \Carbon\Carbon::parse($transaksiPangkalan->tanggal_transaksi)->format('d/m/Y')
                                : '-' }}
                        </strong>
                    </div>

                    <div class="pk-info-item">
                        <span>Jenis Transaksi</span>
                        <strong>
                            <span class="pk-small-status">Keluar</span>
                        </strong>
                    </div>

                </div>
            </div>
        </div>

        {{-- INFORMASI PANGKALAN --}}
        <div class="col-lg-6">
            <div class="pk-info-card h-100">

                <div class="pk-card-heading">
                    <div class="pk-card-icon icon-purple">
                        <i class="fas fa-store"></i>
                    </div>

                    <div>
                        <h5>Pangkalan Tujuan</h5>
                        <p>Informasi penerima distribusi LPG</p>
                    </div>
                </div>

                <div class="pk-info-list">

                    <div class="pk-info-item">
                        <span>Nama Pangkalan</span>
                        <strong>
                            {{ $transaksiPangkalan->pangkalan?->nama_pangkalan ?? 'Data tidak tersedia' }}
                        </strong>
                    </div>

                    <div class="pk-info-item">
                        <span>Kode Pangkalan</span>
                        <strong>
                            {{ $transaksiPangkalan->pangkalan?->kode_pangkalan ?? '-' }}
                        </strong>
                    </div>

                    <div class="pk-info-item">
                        <span>Pemilik</span>
                        <strong>
                            {{ $transaksiPangkalan->pangkalan?->pemilik ?? '-' }}
                        </strong>
                    </div>

                </div>
            </div>
        </div>

        {{-- INFORMASI PENGIRIMAN --}}
        <div class="col-lg-6">
            <div class="pk-info-card h-100">

                <div class="pk-card-heading">
                    <div class="pk-card-icon icon-orange">
                        <i class="fas fa-truck"></i>
                    </div>

                    <div>
                        <h5>Informasi Pengiriman</h5>
                        <p>Data pengemudi dan surat jalan</p>
                    </div>
                </div>

                <div class="pk-info-list">

                    <div class="pk-info-item">
                        <span>Nama Supir</span>
                        <strong>{{ $transaksiPangkalan->supir ?: '-' }}</strong>
                    </div>

                    <div class="pk-info-item">
                        <span>Kontak</span>
                        <strong>{{ $transaksiPangkalan->kontak ?: '-' }}</strong>
                    </div>

                    <div class="pk-info-item">
                        <span>Nomor Surat Jalan</span>
                        <strong>
                            {{ $transaksiPangkalan->nomor_surat_jalan ?: '-' }}
                        </strong>
                    </div>

                </div>
            </div>
        </div>

        {{-- JUMLAH LPG --}}
        <div class="col-lg-6">
            <div class="pk-stock-card h-100">

                <div class="pk-stock-heading">
                    <div class="pk-card-icon icon-red">
                        <i class="fas fa-boxes-stacked"></i>
                    </div>

                    <div>
                        <h5>Jumlah LPG Keluar</h5>
                        <p>Total tabung yang didistribusikan ke pangkalan</p>
                    </div>
                </div>

                <div class="pk-stock-content">

                    <div class="pk-stock-number">
                        {{ number_format($transaksiPangkalan->jumlah ?? 0, 0, ',', '.') }}
                    </div>

                    <div class="pk-stock-unit">
                        TABUNG LPG 3 KG
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- KETERANGAN --}}
    <div class="pk-info-card mb-3">

        <div class="pk-card-heading">
            <div class="pk-card-icon icon-gray">
                <i class="fas fa-align-left"></i>
            </div>

            <div>
                <h5>Keterangan Transaksi</h5>
                <p>Catatan tambahan transaksi Pangkalan Keluar</p>
            </div>
        </div>

        <div class="pk-description">
            {{ $transaksiPangkalan->keterangan ?: 'Tidak ada keterangan untuk transaksi ini.' }}
        </div>

    </div>

    {{-- DOKUMENTASI --}}
    <div class="pk-info-card">

        <div class="pk-card-heading">
            <div class="pk-card-icon icon-green">
                <i class="fas fa-camera"></i>
            </div>

            <div>
                <h5>Dokumentasi Transaksi</h5>
                <p>Bukti foto transaksi distribusi LPG ke pangkalan</p>
            </div>
        </div>

        @if($transaksiPangkalan->dokumentasi)

            <div class="pk-documentation">

                <a href="{{ asset('storage/' . $transaksiPangkalan->dokumentasi) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="no-print">

                    <img
                        src="{{ asset('storage/' . $transaksiPangkalan->dokumentasi) }}"
                        alt="Dokumentasi Transaksi Pangkalan Keluar"
                        class="pk-document-image"
                    >

                </a>

                <img
                    src="{{ asset('storage/' . $transaksiPangkalan->dokumentasi) }}"
                    alt="Dokumentasi Transaksi Pangkalan Keluar"
                    class="pk-document-image pk-print-image"
                >

                <div class="pk-document-caption no-print">
                    <i class="fas fa-search-plus me-1"></i>
                    Klik gambar untuk melihat ukuran penuh.
                </div>

            </div>

        @else

            <div class="pk-no-document">
                <i class="far fa-image"></i>
                <span>Belum ada dokumentasi transaksi.</span>
            </div>

        @endif

    </div>

    {{-- TANDA TANGAN CETAK --}}
    <div class="pk-print-signatures">

        <div class="pk-print-signature">
            <p>Diserahkan oleh (Supir),</p>
            <div class="pk-signature-space"></div>
            <strong>{{ $transaksiPangkalan->supir ?: 'Nama Supir' }}</strong>
        </div>

        <div class="pk-print-signature">
            <p>Diterima oleh (Pangkalan),</p>
            <div class="pk-signature-space"></div>
            <strong>
                {{ $transaksiPangkalan->pangkalan?->nama_pangkalan ?? 'Nama Penerima' }}
            </strong>
        </div>

    </div>

</div>

<style>
/* =========================================
   HALAMAN UTAMA
========================================= */

.pk-detail-page {
    display: block;
    width: 100%;
    max-width: none;
    min-width: 0;
    margin: 0;
    padding: 28px 30px 40px;
    box-sizing: border-box;
    color: #34445c;
}

/* =========================================
   HEADER
========================================= */

.pk-detail-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 22px;
}

.pk-breadcrumb {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
    margin-bottom: 9px;
    color: #929baa;
    font-size: 12px;
}

.pk-breadcrumb a {
    color: #2463eb;
    text-decoration: none;
}

.pk-breadcrumb a:hover {
    color: #174fc9;
}

.pk-breadcrumb i {
    font-size: 9px;
}

.pk-page-title {
    color: #202938;
    font-size: 23px;
    font-weight: 700;
    line-height: 1.4;
    margin: 5px 0 7px;
}

.pk-page-description {
    color: #929baa;
    font-size: 13px;
    line-height: 1.6;
    margin: 0;
}

/* =========================================
   TOMBOL AKSI
========================================= */

.pk-header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.pk-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 14px;
    border-radius: 8px;
    border: none;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: .2s ease;
    cursor: pointer;
}

.pk-btn:hover {
    transform: translateY(-2px);
}

.pk-btn-edit {
    background: #fff2dc;
    color: #d88b16;
}

.pk-btn-edit:hover {
    color: #b8750d;
    background: #ffe9c2;
}

.pk-btn-pdf {
    background: #fff0f0;
    color: #df4c4c;
}

.pk-btn-pdf:hover {
    color: #c93636;
    background: #ffe2e2;
}

.pk-btn-print {
    background: #edf0ff;
    color: #615bd6;
}

.pk-btn-print:hover {
    color: #4c45bd;
    background: #e0e5ff;
}

.pk-btn-back {
    background: #2463eb;
    color: #fff;
}

.pk-btn-back:hover {
    color: #fff;
    background: #174fc9;
}

/* =========================================
   IDENTITAS TRANSAKSI
========================================= */

.pk-identity-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 17px;
    box-shadow: 0 3px 15px rgba(25,42,70,.035);
}

.pk-identity-left {
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
}

.pk-identity-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 52px;
    height: 52px;
    border-radius: 12px;
    background: #edf3ff;
    color: #2463eb;
    font-size: 21px;
}

.pk-identity-label {
    color: #929baa;
    font-size: 11px;
}

.pk-identity-number {
    color: #263449;
    font-size: 16px;
    font-weight: 700;
    margin: 4px 0;
    overflow-wrap: anywhere;
}

.pk-identity-date {
    color: #8993a4;
    font-size: 11px;
}

.pk-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    border-radius: 7px;
    background: #edf3ff;
    color: #2463eb;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .4px;
}

.pk-status-dot {
    width: 7px;
    height: 7px;
    background: #2463eb;
    border-radius: 50%;
}

/* =========================================
   KARTU INFORMASI
========================================= */

.pk-info-card,
.pk-stock-card {
    height: 100%;
    min-width: 0;
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 12px;
    padding: 21px;
    box-shadow: 0 3px 15px rgba(25,42,70,.035);
}

.pk-card-heading,
.pk-stock-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 17px;
    border-bottom: 1px solid #f0f2f6;
    margin-bottom: 8px;
}

.pk-card-heading h5,
.pk-stock-heading h5 {
    color: #263449;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 4px;
}

.pk-card-heading p,
.pk-stock-heading p {
    color: #929baa;
    font-size: 11px;
    line-height: 1.5;
    margin: 0;
}

.pk-card-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 42px;
    height: 42px;
    border-radius: 10px;
    font-size: 17px;
}

.icon-blue {
    background: #edf3ff;
    color: #2463eb;
}

.icon-purple {
    background: #f2edff;
    color: #8561d5;
}

.icon-orange {
    background: #fff5e5;
    color: #e99a24;
}

.icon-red {
    background: #edf3ff;
    color: #2463eb;
}

.icon-gray {
    background: #f1f4f9;
    color: #697386;
}

.icon-green {
    background: #eaf8f0;
    color: #299b62;
}

/* =========================================
   DETAIL INFORMASI
========================================= */

.pk-info-list {
    padding-top: 5px;
}

.pk-info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 12px 0;
    border-bottom: 1px solid #f4f5f8;
}

.pk-info-item:last-child {
    border-bottom: none;
}

.pk-info-item span {
    color: #929baa;
    font-size: 12px;
}

.pk-info-item strong {
    color: #354258;
    font-size: 12px;
    font-weight: 600;
    text-align: right;
    overflow-wrap: anywhere;
}

.pk-small-status {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 5px;
    background: #edf3ff;
    color: #2463eb;
    font-size: 10px;
}

/* =========================================
   JUMLAH LPG
========================================= */

.pk-stock-card {
    background: linear-gradient(135deg, #fff, #f8faff);
}

.pk-stock-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 105px;
    padding: 18px 0 10px;
    text-align: center;
}

.pk-stock-number {
    color: #2463eb;
    font-size: 42px;
    line-height: 1.2;
    font-weight: 800;
}

.pk-stock-unit {
    margin-top: 7px;
    color: #929baa;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
}

/* =========================================
   KETERANGAN
========================================= */

.pk-description {
    padding: 15px;
    border-radius: 8px;
    background: #f8f9fc;
    border: 1px solid #edf0f5;
    color: #566174;
    font-size: 12px;
    line-height: 1.7;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

/* =========================================
   DOKUMENTASI
========================================= */

.pk-documentation {
    padding-top: 10px;
}

.pk-document-image {
    display: block;
    width: auto;
    max-width: 100%;
    max-height: 420px;
    object-fit: contain;
    border-radius: 9px;
    border: 1px solid #edf0f5;
    transition: .2s ease;
}

.pk-document-image:hover {
    opacity: .92;
}

.pk-document-caption {
    color: #929baa;
    font-size: 11px;
    margin-top: 10px;
}

.pk-no-document {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 10px;
    min-height: 150px;
    border: 1px dashed #dce1e9;
    border-radius: 9px;
    background: #fafbfc;
    color: #929baa;
    font-size: 12px;
}

.pk-no-document i {
    font-size: 30px;
    color: #b7bfcb;
}

/* =========================================
   TANDA TANGAN CETAK
========================================= */

.pk-print-signatures {
    display: none;
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 991px) {
    .pk-detail-page {
        padding: 22px 20px 30px;
    }
}

@media (max-width: 767px) {
    .pk-detail-page {
        width: 100%;
        max-width: none;
        padding: 20px 14px 30px;
    }

    .pk-detail-header {
        align-items: flex-start;
    }

    .pk-page-title {
        font-size: 19px;
    }

    .pk-header-actions {
        width: 100%;
    }

    .pk-header-actions .pk-btn {
        flex: 1;
    }

    .pk-info-item {
        align-items: flex-start;
    }

    .pk-info-item strong {
        max-width: 60%;
    }

    .pk-stock-number {
        font-size: 36px;
    }

    .pk-identity-card {
        align-items: flex-start;
    }
}

/* =========================================
   PRINT A4
========================================= */

.pk-print-image {
    display: none;
}

@media print {

    @page {
        size: A4 portrait;
        margin: 12mm;
    }

    html,
    body {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
        color: #263238 !important;
        font-family: Arial, sans-serif !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .sidebar,
    .navbar,
    .main-header,
    .footer,
    .no-print {
        display: none !important;
    }

    .wrapper,
    .main-panel,
    .detail-content-wrapper,
    .detail-content-inner {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        transform: none !important;
        box-shadow: none !important;
        overflow: visible !important;
    }

    .pk-detail-page {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .pk-identity-card,
    .pk-info-card,
    .pk-stock-card {
        box-shadow: none !important;
        break-inside: avoid;
        page-break-inside: avoid;
    }

    .pk-info-card,
    .pk-stock-card,
    .pk-identity-card {
        border: 1px solid #d8dee6 !important;
    }

    .pk-document-image:not(.pk-print-image) {
        display: none !important;
    }

    .pk-print-image {
        display: block !important;
        max-height: 200px !important;
    }

    .pk-print-signatures {
        display: flex !important;
        gap: 25px;
        width: 100%;
        margin-top: 35px;
        break-inside: avoid;
    }

    .pk-print-signature {
        width: 50%;
        text-align: center;
        font-size: 11px;
    }

    .pk-signature-space {
        height: 55px;
    }

    .pk-print-signature strong {
        display: block;
        border-top: 1px solid #87919d;
        padding-top: 5px;
    }
}
</style>

@endsection
