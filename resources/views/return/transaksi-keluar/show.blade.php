
@extends('layouts.kai')

@section('title', 'Detail Return Keluar')
@section('page_title', 'Detail Return Keluar')

@section('content_wrapper_class', 'container-fluid detail-content-wrapper')
@section('content_inner_class', 'detail-content-inner')
@section('hide_page_header', true)


{{-- =====================================================
    KONTEN DETAIL RETURN KELUAR
===================================================== --}}

@section('content')

<div class="rt-detail-page">

    {{-- HEADER HALAMAN --}}
    <div class="rt-detail-header">

        <div class="rt-header-info">

            <div class="rt-breadcrumb">
                <span>Return</span>
                <i class="fas fa-chevron-right"></i>

                <a href="{{ route('return.transaksi-keluar.index') }}">
                    Transaksi Keluar
                </a>

                <i class="fas fa-chevron-right"></i>
                <span>Detail</span>
            </div>

            <h3 class="rt-page-title">
                Detail Transaksi Return Keluar
            </h3>

            <p class="rt-page-description">
                Informasi lengkap transaksi pengeluaran stok LPG Return.
            </p>

        </div>

        {{-- TOMBOL AKSI --}}
        <div class="rt-header-actions no-print">

            <a
                href="{{ route('return.transaksi-keluar.edit', $transaksiReturn->id) }}"
                class="rt-btn rt-btn-edit"
            >
                <i class="fas fa-pen"></i>
                <span>Edit</span>
            </a>

            @if(Route::has('return.transaksi-keluar.pdf'))

                <a
                    href="{{ route('return.transaksi-keluar.pdf', $transaksiReturn->id) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="rt-btn rt-btn-pdf"
                >
                    <i class="fas fa-file-pdf"></i>
                    <span>PDF</span>
                </a>

            @endif

            <button
                type="button"
                onclick="window.print()"
                class="rt-btn rt-btn-print"
            >
                <i class="fas fa-print"></i>
                <span>Print</span>
            </button>

            <a
                href="{{ route('return.transaksi-keluar.index') }}"
                class="rt-btn rt-btn-back"
            >
                <i class="fas fa-arrow-left"></i>
                <span>Kembali</span>
            </a>

        </div>

    </div>


    {{-- IDENTITAS TRANSAKSI --}}
    <div class="rt-identity-card">

        <div class="rt-identity-left">

            <div class="rt-identity-icon">
                <i class="fas fa-undo-alt"></i>
            </div>

            <div class="rt-identity-information">

                <span class="rt-identity-label">
                    Nomor Transaksi
                </span>

                <h5 class="rt-identity-number">
                    {{ $transaksiReturn->nomor_transaksi }}
                </h5>

                <span class="rt-identity-date">
                    <i class="far fa-calendar-alt"></i>

                    {{ $transaksiReturn->tanggal_transaksi
                        ? \Carbon\Carbon::parse($transaksiReturn->tanggal_transaksi)->translatedFormat('d F Y')
                        : '-' }}
                </span>

            </div>

        </div>

        <div class="rt-status">
            <span class="rt-status-dot"></span>
            RETURN KELUAR
        </div>

    </div>


    {{-- INFORMASI UTAMA --}}
    <div class="row g-3 rt-information-grid">

        {{-- INFORMASI TRANSAKSI --}}
        <div class="col-lg-6">

            <div class="rt-info-card">

                <div class="rt-card-heading">

                    <div class="rt-card-icon icon-blue">
                        <i class="fas fa-file-invoice"></i>
                    </div>

                    <div>
                        <h5>Informasi Transaksi</h5>
                        <p>Data utama pengeluaran stok Return</p>
                    </div>

                </div>

                <div class="rt-info-list">

                    <div class="rt-info-item">
                        <span>Nomor Transaksi</span>

                        <strong>
                            {{ $transaksiReturn->nomor_transaksi ?: '-' }}
                        </strong>
                    </div>

                    <div class="rt-info-item">
                        <span>Tanggal Transaksi</span>

                        <strong>
                            {{ $transaksiReturn->tanggal_transaksi
                                ? \Carbon\Carbon::parse($transaksiReturn->tanggal_transaksi)->format('d/m/Y')
                                : '-' }}
                        </strong>
                    </div>

                    <div class="rt-info-item">
                        <span>Jenis Transaksi</span>

                        <strong>
                            <span class="rt-small-status">
                                Return Keluar
                            </span>
                        </strong>
                    </div>

                </div>

            </div>

        </div>


        {{-- INFORMASI PANGKALAN --}}
        <div class="col-lg-6">

            <div class="rt-info-card">

                <div class="rt-card-heading">

                    <div class="rt-card-icon icon-purple">
                        <i class="fas fa-store"></i>
                    </div>

                    <div>
                        <h5>Pangkalan Tujuan</h5>
                        <p>Informasi penerima distribusi LPG</p>
                    </div>

                </div>

                <div class="rt-info-list">

                    <div class="rt-info-item">
                        <span>Nama Pangkalan</span>

                        <strong>
                            {{ $transaksiReturn->pangkalan?->nama_pangkalan ?? 'Data tidak tersedia' }}
                        </strong>
                    </div>

                    <div class="rt-info-item">
                        <span>Kode Pangkalan</span>

                        <strong>
                            {{ $transaksiReturn->pangkalan?->kode_pangkalan ?? '-' }}
                        </strong>
                    </div>

                    <div class="rt-info-item">
                        <span>Pemilik</span>

                        <strong>
                            {{ $transaksiReturn->pangkalan?->pemilik ?? '-' }}
                        </strong>
                    </div>

                </div>

            </div>

        </div>


        {{-- INFORMASI PENGIRIMAN --}}
        <div class="col-lg-6">

            <div class="rt-info-card">

                <div class="rt-card-heading">

                    <div class="rt-card-icon icon-orange">
                        <i class="fas fa-truck"></i>
                    </div>

                    <div>
                        <h5>Informasi Pengiriman</h5>
                        <p>Data pengemudi dan referensi transaksi</p>
                    </div>

                </div>

                <div class="rt-info-list">

                    <div class="rt-info-item">
                        <span>Nama Supir</span>

                        <strong>
                            {{ $transaksiReturn->supir ?: '-' }}
                        </strong>
                    </div>

                    <div class="rt-info-item">
                        <span>Kontak</span>

                        <strong>
                            {{ $transaksiReturn->kontak ?: '-' }}
                        </strong>
                    </div>

                    <div class="rt-info-item">
                        <span>Nomor Referensi</span>

                        <strong>
                            {{ $transaksiReturn->nomor_referensi ?: '-' }}
                        </strong>
                    </div>

                </div>

            </div>

        </div>


        {{-- JUMLAH LPG --}}
        <div class="col-lg-6">

            <div class="rt-stock-card">

                <div class="rt-card-heading">

                    <div class="rt-card-icon icon-red">
                        <i class="fas fa-boxes-stacked"></i>
                    </div>

                    <div>
                        <h5>Jumlah LPG Keluar</h5>
                        <p>Total tabung yang dikeluarkan dari stok Return</p>
                    </div>

                </div>

                <div class="rt-stock-content">

                    <div class="rt-stock-number">
                        {{ number_format($transaksiReturn->jumlah ?? 0, 0, ',', '.') }}
                    </div>

                    <div class="rt-stock-unit">
                        TABUNG LPG 3 KG
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- KETERANGAN TRANSAKSI --}}
    <div class="rt-info-card rt-section-card">

        <div class="rt-card-heading">

            <div class="rt-card-icon icon-gray">
                <i class="fas fa-align-left"></i>
            </div>

            <div>
                <h5>Keterangan Transaksi</h5>
                <p>Catatan tambahan transaksi Return Keluar</p>
            </div>

        </div>

        <div class="rt-description">
            {{ $transaksiReturn->keterangan ?: 'Tidak ada keterangan untuk transaksi ini.' }}
        </div>

    </div>


    {{-- DOKUMENTASI --}}
    <div class="rt-info-card rt-section-card">

        <div class="rt-card-heading">

            <div class="rt-card-icon icon-green">
                <i class="fas fa-camera"></i>
            </div>

            <div>
                <h5>Dokumentasi Transaksi</h5>
                <p>Bukti foto transaksi pengeluaran LPG Return</p>
            </div>

        </div>

        @if($transaksiReturn->dokumentasi)

            <div class="rt-documentation">

                {{-- GAMBAR UNTUK TAMPILAN WEB --}}
                <a
                    href="{{ asset('storage/' . $transaksiReturn->dokumentasi) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="rt-document-link no-print"
                    title="Lihat dokumentasi ukuran penuh"
                >

                    <img
                        src="{{ asset('storage/' . $transaksiReturn->dokumentasi) }}"
                        alt="Dokumentasi Return Keluar"
                        class="rt-document-image"
                    >

                </a>

                {{-- GAMBAR KHUSUS CETAK --}}
                <img
                    src="{{ asset('storage/' . $transaksiReturn->dokumentasi) }}"
                    alt="Dokumentasi Return Keluar"
                    class="rt-document-image rt-print-image"
                >

                <div class="rt-document-caption no-print">
                    <i class="fas fa-search-plus"></i>
                    Klik gambar untuk melihat ukuran penuh.
                </div>

            </div>

        @else

            <div class="rt-no-document">

                <div class="rt-no-document-icon">
                    <i class="far fa-image"></i>
                </div>

                <strong>Belum ada dokumentasi</strong>

                <span>
                    Tidak ada foto dokumentasi untuk transaksi ini.
                </span>

            </div>

        @endif

    </div>


    {{-- TANDA TANGAN CETAK --}}
    <div class="rt-print-signatures">

        <div class="rt-print-signature">

            <p>Diserahkan oleh (Supir),</p>

            <div class="rt-signature-space"></div>

            <strong>
                {{ $transaksiReturn->supir ?: 'Nama Supir' }}
            </strong>

        </div>

        <div class="rt-print-signature">

            <p>Diterima oleh (Pangkalan),</p>

            <div class="rt-signature-space"></div>

            <strong>
                {{ $transaksiReturn->pangkalan?->nama_pangkalan ?? 'Nama Penerima' }}
            </strong>

        </div>

    </div>

</div>

@endsection


{{-- =====================================================
    CSS KHUSUS HALAMAN DETAIL RETURN KELUAR
===================================================== --}}

@push('styles')

<style>

/* =====================================================
   HALAMAN UTAMA
===================================================== */

.rt-detail-page {
    display: block;
    width: 100%;
    max-width: none;
    min-width: 0;

    margin: 0;
    padding: 28px 30px 40px;

    box-sizing: border-box;
    color: #34445c;
}

.rt-detail-page *,
.rt-detail-page *::before,
.rt-detail-page *::after {
    box-sizing: border-box;
}


/* =====================================================
   HEADER
===================================================== */

.rt-detail-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 23px;
}

.rt-header-info {
    min-width: 0;
}

.rt-breadcrumb {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
    margin-bottom: 10px;
    color: #929baa;
    font-size: 12px;
}

.rt-breadcrumb a {
    color: #2463eb;
    text-decoration: none;
}

.rt-breadcrumb a:hover {
    color: #174fc9;
    text-decoration: underline;
}

.rt-breadcrumb i {
    font-size: 9px;
    color: #b4bdca;
}

.rt-page-title {
    color: #202c40;
    font-size: 23px;
    line-height: 1.4;
    font-weight: 700;
    margin: 0 0 6px;
    letter-spacing: -.3px;
}

.rt-page-description {
    color: #929baa;
    font-size: 12px;
    line-height: 1.6;
    margin: 0;
}


/* =====================================================
   TOMBOL AKSI
===================================================== */

.rt-header-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
    flex-wrap: wrap;
}

.rt-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 38px;
    padding: 9px 14px;
    border: 1px solid transparent;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none !important;
    white-space: nowrap;
    cursor: pointer;
    transition: all .2s ease;
}

.rt-btn:hover {
    transform: translateY(-2px);
}

.rt-btn-edit {
    background: #fff5e5;
    color: #d88b16;
}

.rt-btn-edit:hover {
    background: #ffedcf;
    color: #b8750b;
}

.rt-btn-pdf {
    background: #fff0f0;
    color: #df4c4c;
}

.rt-btn-pdf:hover {
    background: #ffe2e2;
    color: #c73535;
}

.rt-btn-print {
    background: #edf0ff;
    color: #615bd6;
}

.rt-btn-print:hover {
    background: #e1e5ff;
    color: #4943bb;
}

.rt-btn-back {
    background: #2463eb;
    color: #fff;
}

.rt-btn-back:hover {
    background: #174fc9;
    color: #fff;
}


/* =====================================================
   IDENTITAS TRANSAKSI
===================================================== */

.rt-identity-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px;

    padding: 22px 24px;
    margin-bottom: 18px;

    background: #fff;
    border: 1px solid #e9edf4;
    border-radius: 12px;

    box-shadow: 0 3px 15px rgba(25, 42, 70, .035);
}

.rt-identity-left {
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
}

.rt-identity-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;

    width: 52px;
    height: 52px;

    border-radius: 12px;
    background: #fff0f0;
    color: #df4c4c;

    font-size: 21px;
}

.rt-identity-information {
    min-width: 0;
}

.rt-identity-label {
    display: block;
    color: #929baa;
    font-size: 11px;
    margin-bottom: 4px;
}

.rt-identity-number {
    color: #263449;
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 6px;
    overflow-wrap: anywhere;
}

.rt-identity-date {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #8993a4;
    font-size: 11px;
}

.rt-status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 13px;

    border-radius: 7px;
    background: #fff0f0;
    color: #d94a4a;

    font-size: 10px;
    font-weight: 700;
    letter-spacing: .4px;
    white-space: nowrap;
}

.rt-status-dot {
    width: 7px;
    height: 7px;
    background: #df4c4c;
    border-radius: 50%;
}


/* =====================================================
   GRID INFORMASI
===================================================== */

.rt-information-grid {
    margin-bottom: 5px;
}

.rt-information-grid > div {
    min-width: 0;
}


/* =====================================================
   KARTU INFORMASI
===================================================== */

.rt-info-card,
.rt-stock-card {
    height: 100%;
    min-width: 0;

    padding: 22px;

    background: #fff;
    border: 1px solid #e9edf4;
    border-radius: 12px;

    box-shadow: 0 3px 15px rgba(25, 42, 70, .035);

    transition: box-shadow .2s ease;
}

.rt-info-card:hover,
.rt-stock-card:hover {
    box-shadow: 0 6px 20px rgba(25, 42, 70, .065);
}

.rt-card-heading {
    display: flex;
    align-items: center;
    gap: 12px;

    min-height: 53px;
    padding-bottom: 15px;
    margin-bottom: 7px;

    border-bottom: 1px solid #f0f2f6;
}

.rt-card-heading h5 {
    color: #263449;
    font-size: 14px;
    line-height: 1.4;
    font-weight: 700;
    margin: 0 0 4px;
}

.rt-card-heading p {
    color: #929baa;
    font-size: 11px;
    line-height: 1.5;
    margin: 0;
}

.rt-card-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;

    width: 42px;
    height: 42px;

    border-radius: 10px;
    font-size: 16px;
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
    background: #fff0f0;
    color: #df4c4c;
}

.icon-gray {
    background: #f1f4f9;
    color: #697386;
}

.icon-green {
    background: #eaf8f0;
    color: #299b62;
}


/* =====================================================
   DAFTAR INFORMASI
===================================================== */

.rt-info-list {
    padding-top: 3px;
}

.rt-info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;

    min-height: 43px;
    padding: 11px 0;

    border-bottom: 1px solid #f1f3f7;
}

.rt-info-item:last-child {
    border-bottom: none;
}

.rt-info-item > span {
    flex: 0 0 40%;
    color: #929baa;
    font-size: 12px;
}

.rt-info-item > strong {
    flex: 1;
    min-width: 0;

    color: #354258;
    font-size: 12px;
    font-weight: 600;
    text-align: right;

    overflow-wrap: anywhere;
    word-break: break-word;
}

.rt-small-status {
    display: inline-block;
    padding: 5px 9px;

    border-radius: 5px;
    background: #fff0f0;
    color: #d94a4a;

    font-size: 10px;
    font-weight: 600;
}


/* =====================================================
   JUMLAH LPG
===================================================== */

.rt-stock-card {
    background: linear-gradient(
        135deg,
        #ffffff 0%,
        #fffafa 100%
    );
}

.rt-stock-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    min-height: 125px;
    padding: 15px 0 5px;
    text-align: center;
}

.rt-stock-number {
    color: #d94a4a;
    font-size: 44px;
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -1px;
}

.rt-stock-unit {
    margin-top: 8px;
    color: #929baa;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.1px;
}


/* =====================================================
   KETERANGAN
===================================================== */

.rt-section-card {
    margin-top: 16px;
}

.rt-description {
    min-height: 60px;
    padding: 16px;

    border: 1px solid #edf0f5;
    border-radius: 9px;

    background: #f8f9fc;
    color: #566174;

    font-size: 12px;
    line-height: 1.8;

    white-space: pre-line;
    overflow-wrap: anywhere;
}


/* =====================================================
   DOKUMENTASI
===================================================== */

.rt-documentation {
    padding-top: 10px;
}

.rt-document-link {
    display: inline-block;
    max-width: 100%;
    border-radius: 10px;
}

.rt-document-image {
    display: block;

    width: auto;
    max-width: 100%;
    max-height: 380px;

    object-fit: contain;

    border: 1px solid #e6eaf0;
    border-radius: 10px;

    background: #f8f9fc;

    transition: opacity .2s ease;
}

.rt-document-link:hover .rt-document-image {
    opacity: .9;
}

.rt-document-caption {
    display: flex;
    align-items: center;
    gap: 5px;

    margin-top: 11px;

    color: #929baa;
    font-size: 11px;
}

.rt-no-document {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 8px;

    min-height: 170px;
    padding: 20px;

    border: 1px dashed #dce1e9;
    border-radius: 9px;

    background: #fafbfc;
    color: #929baa;
    text-align: center;
}

.rt-no-document-icon {
    color: #b7bfcb;
    font-size: 30px;
}

.rt-no-document strong {
    color: #596579;
    font-size: 12px;
}

.rt-no-document span {
    font-size: 11px;
}


/* =====================================================
   TANDA TANGAN CETAK
===================================================== */

.rt-print-signatures {
    display: none;
}

.rt-print-signature {
    width: 50%;
    text-align: center;
    font-size: 11px;
}

.rt-signature-space {
    height: 60px;
}


/* =====================================================
   RESPONSIVE TABLET
===================================================== */

@media (max-width: 991px) {

    .rt-detail-page {
        padding: 22px 20px 35px;
    }

    .rt-detail-header {
        gap: 15px;
    }

    .rt-header-actions {
        justify-content: flex-start;
    }

}


/* =====================================================
   RESPONSIVE MOBILE
===================================================== */

@media (max-width: 767px) {

    .rt-detail-page {
        padding: 18px 13px 28px;
    }

    .rt-detail-header {
        flex-direction: column;
        align-items: stretch;
    }

    .rt-page-title {
        font-size: 19px;
    }

    .rt-header-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        width: 100%;
    }

    .rt-btn {
        width: 100%;
    }

    .rt-identity-card {
        align-items: flex-start;
        padding: 17px;
    }

    .rt-identity-number {
        font-size: 14px;
    }

    .rt-info-card,
    .rt-stock-card {
        padding: 17px;
    }

    .rt-info-item {
        align-items: flex-start;
        gap: 10px;
    }

    .rt-info-item > span {
        flex-basis: 40%;
    }

    .rt-info-item > strong {
        max-width: 60%;
    }

    .rt-stock-number {
        font-size: 38px;
    }

    .rt-document-image {
        max-height: 300px;
    }

}


/* =====================================================
   PRINT A4
===================================================== */

.rt-print-image {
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

    .rt-detail-page {
        width: 100% !important;
        max-width: 100% !important;

        margin: 0 !important;
        padding: 0 !important;
    }

    .rt-detail-header {
        margin-bottom: 15px !important;
    }

    .rt-identity-card,
    .rt-info-card,
    .rt-stock-card {
        box-shadow: none !important;
        border: 1px solid #d8dee6 !important;

        break-inside: avoid;
        page-break-inside: avoid;
    }

    .rt-section-card {
        margin-top: 12px !important;
    }

    .rt-information-grid {
        row-gap: 10px !important;
    }

    .rt-document-image:not(.rt-print-image) {
        display: none !important;
    }

    .rt-print-image {
        display: block !important;
        max-width: 100% !important;
        max-height: 200px !important;
    }

    .rt-print-signatures {
        display: flex !important;
        gap: 25px;

        width: 100%;
        margin-top: 35px;

        break-inside: avoid;
        page-break-inside: avoid;
    }

    .rt-print-signature p {
        margin-bottom: 0;
    }

    .rt-signature-space {
        height: 55px;
    }

    .rt-print-signature strong {
        display: block;
        padding-top: 5px;
        border-top: 1px solid #87919d;
    }

}

</style>

@endpush
