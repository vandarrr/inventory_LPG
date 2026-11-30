
@extends('layouts.kai')

@section('page_title', '')

@section('content')
<div class="container-fluid">

    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 no-print">
        <div>
            <h4 class="mb-1 fw-bold">Detail Return Masuk</h4>
            <p class="text-muted mb-0">
                {{ $transaksiReturn->nomor_transaksi }}
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">

            {{-- EDIT --}}
            <a href="{{ route('return.transaksi-masuk.edit', $transaksiReturn->id) }}"
                class="btn btn-warning">
                <i class="fas fa-edit me-1"></i> Edit
            </a>

            {{-- CETAK --}}
            <button type="button"
                onclick="window.print()"
                class="btn btn-secondary">
                <i class="fas fa-print me-1"></i> Cetak
            </button>

            {{-- PDF --}}
            <a href="{{ route('return.transaksi-masuk.pdf', $transaksiReturn->id) }}"
                class="btn btn-danger">
                <i class="fas fa-file-pdf me-1"></i> Unduh PDF
            </a>

            {{-- KEMBALI --}}
            <a href="{{ route('return.transaksi-masuk.index') }}"
                class="btn btn-primary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    {{-- HEADER KHUSUS CETAK --}}
    <div class="print-only print-company-header">
        <div class="print-company-name">PT Gema Bumi Arta</div>
        <div class="print-company-subtitle">Inventory System · Depok</div>

        <div class="print-document-title">
            DETAIL TRANSAKSI RETURN MASUK
        </div>

        <div class="print-document-number">
            Nomor: {{ $transaksiReturn->nomor_transaksi }}
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print"
            role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show no-print"
            role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
            </button>
        </div>
    @endif

    {{-- DETAIL RETURN --}}
    <div class="card detail-return">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Informasi Return</h5>
            <span class="badge bg-success">RETURN MASUK</span>
        </div>

        <div class="card-body">
            <div class="row">

                {{-- NOMOR TRANSAKSI --}}
                <div class="col-md-6 mb-4">
                    <label class="text-muted small">Nomor Transaksi</label>
                    <div class="fw-bold">
                        {{ $transaksiReturn->nomor_transaksi }}
                    </div>
                </div>

                {{-- TANGGAL --}}
                <div class="col-md-6 mb-4">
                    <label class="text-muted small">Tanggal Transaksi</label>
                    <div class="fw-bold">
                        {{ $transaksiReturn->tanggal_transaksi
                            ? \Carbon\Carbon::parse($transaksiReturn->tanggal_transaksi)->format('d/m/Y')
                            : '—' }}
                    </div>
                </div>

                {{-- SUMBER --}}
                <div class="col-md-6 mb-4">
                    <label class="text-muted small">Sumber</label>
                    <div class="fw-bold">Supir</div>
                </div>

                {{-- SUPIR --}}
                <div class="col-md-6 mb-4">
                    <label class="text-muted small">Nama Supir</label>
                    <div class="fw-bold">
                        {{ $transaksiReturn->supir ?: '—' }}
                    </div>
                </div>

                {{-- KONTAK --}}
                <div class="col-md-6 mb-4">
                    <label class="text-muted small">Kontak</label>
                    <div class="fw-bold">
                        {{ $transaksiReturn->kontak ?: '—' }}
                    </div>
                </div>

                {{-- REFERENSI --}}
                <div class="col-md-6 mb-4">
                    <label class="text-muted small">Nomor Referensi</label>
                    <div class="fw-bold">
                        {{ $transaksiReturn->nomor_referensi ?: '—' }}
                    </div>
                </div>

                {{-- JUMLAH --}}
                <div class="col-md-6 mb-4">
                    <label class="text-muted small">Jumlah LPG 3 Kg</label>
                    <div>
                        <span class="badge bg-success fs-6">
                            {{ number_format($transaksiReturn->jumlah, 0, ',', '.') }}
                            Tabung
                        </span>
                    </div>
                </div>

                {{-- KETERANGAN --}}
                <div class="col-md-12 mb-4">
                    <label class="text-muted small">Keterangan</label>
                    <div class="border rounded p-3 bg-light">
                        {{ $transaksiReturn->keterangan ?: '—' }}
                    </div>
                </div>

                {{-- DOKUMENTASI --}}
                <div class="col-md-12">
                    <label class="text-muted small d-block mb-2">
                        Dokumentasi
                    </label>

                    @if ($transaksiReturn->dokumentasi)
                        <a href="{{ asset('storage/' . $transaksiReturn->dokumentasi) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="d-inline-block">

                            <img
                                src="{{ asset('storage/' . $transaksiReturn->dokumentasi) }}"
                                alt="Dokumentasi Return Masuk"
                                class="img-fluid rounded border dokumentasi-return"
                                style="max-width: 500px;">
                        </a>
                    @else
                        <div class="alert alert-light border mb-0 no-print">
                            <i class="fas fa-image me-2"></i>
                            Tidak ada dokumentasi.
                        </div>

                        <div class="print-only">
                            Tidak ada dokumentasi.
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>

    {{-- TANDA TANGAN KHUSUS CETAK --}}
    <div class="print-only print-signatures">

        <div class="print-signature">
            <p>Diserahkan oleh,</p>
            <div class="print-signature-space"></div>
            <strong>{{ $transaksiReturn->supir ?: 'Nama Supir' }}</strong>
        </div>

        <div class="print-signature">
            <p>Diterima oleh,</p>
            <div class="print-signature-space"></div>
            <strong>Nama Penerima</strong>
        </div>

    </div>

</div>

<style>
.print-only {
    display: none;
}

@media print {
    @page {
        size: A4 portrait;
        margin: 10mm;
    }

    html,
    body {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
        color: #263238 !important;
        font-family: Arial, sans-serif !important;
        font-size: 9px !important;
        line-height: 1.35 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .sidebar,
    .navbar,
    .main-header,
    .main-sidebar,
    .sidebar-wrapper,
    .main-panel > .main-header,
    footer,
    .no-print,
    .btn,
    .page-header,
    .breadcrumb,
    .main-footer {
        display: none !important;
    }

    .wrapper,
    .main-panel,
    .page-inner,
    .content,
    .content-wrapper,
    .container-fluid,
    .container {
        width: 100% !important;
        max-width: 100% !important;
        min-height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        float: none !important;
        transform: none !important;
        box-shadow: none !important;
    }

    .print-only {
        display: block !important;
    }

    .print-company-header {
        border-bottom: 2px solid #b91c1c;
        padding-bottom: 8px;
        margin-bottom: 12px;
    }

    .print-company-name {
        font-size: 17px;
        font-weight: bold;
        color: #202a35;
    }

    .print-company-subtitle {
        font-size: 9px;
        color: #667085;
        margin-top: 2px;
    }

    .print-document-title {
        font-size: 13px;
        font-weight: bold;
        margin-top: 10px;
    }

    .print-document-number {
        font-size: 9px;
        margin-top: 3px;
    }

    .card,
    .detail-return {
        width: 100% !important;
        margin: 0 !important;
        border: 1px solid #d8dee6 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        background: #fff !important;
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }

    .card-header {
        padding: 8px 10px !important;
        background: #f3f5f7 !important;
        color: #202a35 !important;
        border-bottom: 1px solid #d8dee6 !important;
    }

    .card-body {
        padding: 10px !important;
    }

    .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }

    .mb-4 {
        margin-bottom: 10px !important;
    }

    .badge {
        border: 1px solid #bbb !important;
        background: #f3f5f7 !important;
        color: #202a35 !important;
        font-size: 8px !important;
    }

    .bg-light {
        background: #fff !important;
    }

    .dokumentasi-return {
        max-width: 220px !important;
        max-height: 100px !important;
        width: auto !important;
        height: auto !important;
        object-fit: contain !important;
    }

    .print-signatures {
        display: flex !important;
        width: 100% !important;
        gap: 20px;
        margin-top: 14px !important;
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }

    .print-signature {
        width: 50%;
        text-align: center;
        font-size: 9px;
    }

    .print-signature-space {
        height: 35px !important;
    }

    .print-signature strong {
        display: block;
        border-top: 1px solid #87919d;
        padding-top: 4px;
    }

    a {
        color: #263238 !important;
        text-decoration: none !important;
    }
}
</style>
@endsection
