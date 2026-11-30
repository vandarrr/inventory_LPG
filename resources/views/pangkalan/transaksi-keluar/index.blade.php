
@extends('layouts.kai')

@section('page_title', 'Transaksi Pangkalan Keluar')

@section('content')

<div class="container-fluid pk-out-page">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show pk-alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show pk-alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER HALAMAN --}}
    <div class="pk-page-header">
        <div>
            <div class="pk-breadcrumb">
                <span>Pangkalan</span>
                <i class="fas fa-chevron-right"></i>
                <span>Transaksi Keluar</span>
            </div>

            <h3 class="pk-page-title">
                
            </h3>

            <p class="pk-page-description">
                Kelola pencatatan distribusi LPG 3 Kg dari stok Pangkalan.
            </p>
        </div>

        <a href="{{ route('pangkalan.transaksi-keluar.create') }}"
           class="btn pk-btn-primary">
            <i class="fas fa-plus me-2"></i>
            Transaksi Keluar
        </a>
    </div>

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-4">
            <div class="pk-summary-card">
                <div class="pk-summary-icon icon-blue">
                    <i class="fas fa-file-invoice"></i>
                </div>

                <div>
                    <p class="pk-summary-label">Total Transaksi</p>
                    <h4 class="pk-summary-value">
                        {{ number_format($transaksi->total()) }}
                    </h4>
                    <span class="pk-summary-note">
                        Seluruh transaksi keluar
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="pk-summary-card">
                <div class="pk-summary-icon icon-orange">
                    <i class="fas fa-boxes-stacked"></i>
                </div>

                <div>
                    <p class="pk-summary-label">Halaman Saat Ini</p>
                    <h4 class="pk-summary-value">
                        {{ $transaksi->currentPage() }}
                        <small>/ {{ $transaksi->lastPage() }}</small>
                    </h4>
                    <span class="pk-summary-note">
                        Data transaksi yang ditampilkan
                    </span>
                </div>
            </div>
        </div>

    </div>

    {{-- DAFTAR TRANSAKSI --}}
    <div class="pk-table-card">

        <div class="pk-table-header">
            <div>
                <h5 class="pk-table-title">
                    <i class="fas fa-list-ul me-2"></i>
                    Daftar Transaksi
                </h5>

                <p class="pk-table-subtitle">
                    Riwayat pengeluaran LPG menuju pangkalan.
                </p>
            </div>

            <div class="pk-total-badge">
                <i class="fas fa-database me-1"></i>
                {{ number_format($transaksi->total()) }} Data
            </div>
        </div>

        <div class="table-responsive">
            <table class="table pk-table align-middle mb-0">

                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th>Nomor Transaksi</th>
                        <th>Tanggal</th>
                        <th>Pangkalan Tujuan</th>
                        <th>Supir</th>
                        <th>Kontak</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-center" width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transaksi as $index => $item)

                        <tr>

                            <td>
                                <span class="pk-row-number">
                                    {{ $transaksi->firstItem() + $index }}
                                </span>
                            </td>

                            <td>
                                <div class="pk-transaction-number">
                                    {{ $item->nomor_transaksi }}
                                </div>
                                <small class="text-muted">
                                    Transaksi keluar
                                </small>
                            </td>

                            <td>
                                <div class="pk-date">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    {{ $item->tanggal_transaksi?->format('d/m/Y') ?? '-' }}
                                </div>
                            </td>

                            <td>
                                @if($item->pangkalan)
                                    <div class="pk-pangkalan-name">
                                        {{ $item->pangkalan->nama_pangkalan }}
                                    </div>

                                    <span class="pk-pangkalan-code">
                                        {{ $item->pangkalan->kode_pangkalan }}
                                    </span>
                                @else
                                    <span class="text-muted">Data pangkalan tidak tersedia</span>
                                @endif
                            </td>

                            <td>
                                <div class="pk-driver">
                                    <i class="fas fa-user-circle me-1"></i>
                                    {{ $item->supir ?: '-' }}
                                </div>
                            </td>

                            <td>
                                {{ $item->kontak ?: '-' }}
                            </td>

                            <td class="text-center">
                                <span class="pk-quantity">
                                    {{ number_format($item->jumlah) }}
                                    <small>tabung</small>
                                </span>
                            </td>

                            <td>
                                <div class="pk-action-group">

                                    {{-- DETAIL --}}
                                    <a href="{{ route('pangkalan.transaksi-keluar.show', $item) }}"
                                       class="pk-action-btn action-detail"
                                       title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('pangkalan.transaksi-keluar.edit', $item) }}"
                                       class="pk-action-btn action-edit"
                                       title="Edit Transaksi">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    {{-- HAPUS --}}
                                    <form action="{{ route('pangkalan.transaksi-keluar.destroy', $item) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="pk-action-btn action-delete"
                                                title="Hapus Transaksi">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="pk-empty-state">
                                    <div class="pk-empty-icon">
                                        <i class="fas fa-box-open"></i>
                                    </div>

                                    <h6>Belum Ada Transaksi</h6>

                                    <p>
                                        Belum ada pencatatan transaksi Pangkalan Keluar.
                                    </p>

                                    <a href="{{ route('pangkalan.transaksi-keluar.create') }}"
                                       class="btn pk-btn-primary btn-sm">
                                        <i class="fas fa-plus me-1"></i>
                                        Tambah Transaksi
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- FOOTER TABEL --}}
        @if($transaksi->total() > 0)
            <div class="pk-table-footer">

                <div class="pk-pagination-info">
                    Menampilkan
                    <strong>{{ $transaksi->firstItem() }}</strong>
                    sampai
                    <strong>{{ $transaksi->lastItem() }}</strong>
                    dari
                    <strong>{{ $transaksi->total() }}</strong>
                    transaksi
                </div>

                @if($transaksi->hasPages())
                    <div class="pk-pagination">
                        {{ $transaksi->links() }}
                    </div>
                @endif

            </div>
        @endif

    </div>

</div>

{{-- STYLE KHUSUS HALAMAN --}}
<style>
    .pk-out-page {
        padding-bottom: 25px;
    }

    .pk-alert {
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
    }

    .pk-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .pk-breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 9px;
        color: #8a94a6;
        font-size: 12px;
    }

    .pk-breadcrumb i {
        font-size: 9px;
    }

    .pk-page-title {
        color: #202938;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .pk-page-description {
        color: #8993a4;
        font-size: 13px;
        margin: 0;
    }

    .pk-btn-primary {
        background: #2463eb;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 11px 17px;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 3px 8px rgba(36,99,235,.16);
        transition: .2s ease;
    }

    .pk-btn-primary:hover {
        background: #174fc9;
        color: #fff;
        transform: translateY(-1px);
    }

    .pk-summary-card {
        display: flex;
        align-items: center;
        gap: 17px;
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        padding: 20px;
        min-height: 115px;
        box-shadow: 0 3px 15px rgba(25,42,70,.035);
    }

    .pk-summary-icon {
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 21px;
    }

    .icon-blue {
        color: #2463eb;
        background: #edf3ff;
    }

    .icon-orange {
        color: #e99a24;
        background: #fff5e5;
    }

    .pk-summary-label {
        color: #8993a4;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .pk-summary-value {
        color: #202938;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .pk-summary-value small {
        color: #8993a4;
        font-size: 13px;
        font-weight: 500;
    }

    .pk-summary-note {
        color: #a0a8b5;
        font-size: 11px;
    }

    .pk-table-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(25,42,70,.035);
    }

    .pk-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 20px 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .pk-table-title {
        color: #202938;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .pk-table-title i {
        color: #2463eb;
    }

    .pk-table-subtitle {
        color: #929baa;
        font-size: 12px;
        margin: 0;
    }

    .pk-total-badge {
        background: #f1f5ff;
        color: #2463eb;
        border-radius: 7px;
        padding: 7px 11px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .pk-table {
        min-width: 950px;
    }

    .pk-table thead th {
        background: #f8f9fc;
        color: #697386;
        border-bottom: 1px solid #e9edf3;
        border-top: none;
        padding: 15px 13px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .45px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .pk-table tbody td {
        padding: 17px 13px;
        color: #566174;
        font-size: 12px;
        border-bottom: 1px solid #f0f2f6;
    }

    .pk-table tbody tr:last-child td {
        border-bottom: none;
    }

    .pk-table tbody tr:hover {
        background: #fafbfe;
    }

    .pk-row-number {
        display: inline-flex;
        width: 27px;
        height: 27px;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: #f1f4f9;
        color: #697386;
        font-size: 11px;
        font-weight: 600;
    }

    .pk-transaction-number {
        color: #263449;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .pk-pangkalan-name {
        color: #263449;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .pk-pangkalan-code {
        display: inline-block;
        padding: 3px 7px;
        border-radius: 5px;
        background: #f1f4f9;
        color: #7d8798;
        font-size: 10px;
    }

    .pk-date {
        white-space: nowrap;
        color: #566174;
    }

    .pk-date i {
        color: #9ba5b4;
    }

    .pk-driver {
        color: #455166;
        white-space: nowrap;
    }

    .pk-driver i {
        color: #9ba5b4;
    }

    .pk-quantity {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 7px;
        background: #fff0f0;
        color: #d94a4a;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .pk-quantity small {
        font-size: 10px;
        font-weight: 500;
    }

    .pk-action-group {
        display: flex;
        align-items: center;
        justify-content: center;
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
        text-decoration: none;
        font-size: 11px;
        transition: .2s ease;
        cursor: pointer;
    }

    .pk-action-btn:hover {
        transform: translateY(-2px);
        filter: brightness(.95);
    }

    .action-detail {
        background: #eaf2ff;
        color: #2463eb;
    }

    .action-edit {
        background: #fff4e5;
        color: #e99a24;
    }

    .action-delete {
        background: #fff0f0;
        color: #df4c4c;
    }

    .pk-table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 22px;
        border-top: 1px solid #edf0f5;
        flex-wrap: wrap;
    }

    .pk-pagination-info {
        color: #929baa;
        font-size: 11px;
    }

    .pk-pagination-info strong {
        color: #455166;
    }

    .pk-pagination .pagination {
        margin: 0;
    }

    .pk-empty-state {
        padding: 45px 15px;
        text-align: center;
    }

    .pk-empty-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #f1f4f9;
        color: #9ba5b4;
        font-size: 24px;
    }

    .pk-empty-state h6 {
        color: #263449;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .pk-empty-state p {
        color: #929baa;
        font-size: 12px;
        margin-bottom: 17px;
    }

    @media (max-width: 767px) {
        .pk-page-header {
            align-items: flex-start;
        }

        .pk-page-title {
            font-size: 19px;
        }

        .pk-page-header .pk-btn-primary {
            width: 100%;
            text-align: center;
        }

        .pk-table-header {
            padding: 16px;
        }

        .pk-table-footer {
            padding: 15px;
        }
    }
</style>

@endsection
