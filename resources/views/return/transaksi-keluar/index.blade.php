
@extends('layouts.kai')

@section('title', 'Return Keluar')
@section('page_title', 'Return Keluar')

@section('content')

<div class="container-fluid return-page">

    {{-- HEADER --}}
    <div class="return-page-header">
        <div>
            <div class="return-breadcrumb">
                <i class="fas fa-exchange-alt"></i>
                <span>Return</span>
                <i class="fas fa-chevron-right"></i>
                <span>Transaksi Keluar</span>
            </div>

            <h3></h3>
            <p>Kelola penyaluran LPG Return ke pangkalan dengan mudah.</p>
        </div>

        <a href="{{ route('return.transaksi-keluar.create') }}"
           class="btn btn-add-return">
            <i class="fas fa-plus"></i>
            <span>Tambah Return Keluar</span>
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show return-alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show return-alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show return-alert">
            <strong><i class="fas fa-exclamation-triangle me-2"></i>Terjadi kesalahan:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="row return-summary">

        {{-- STOK RETURN --}}
        <div class="col-md-6 col-xl-4 mb-3">
            <div class="return-summary-card">
                <div class="summary-icon stock-icon">
                    <i class="fas fa-boxes"></i>
                </div>

                <div class="summary-content">
                    <span class="summary-label">Stok Return Tersedia</span>

                    <div class="summary-value">
                        {{ number_format($stokReturn ?? 0, 0, ',', '.') }}
                        <small>tabung</small>
                    </div>

                    <span class="summary-description">
                        Persediaan LPG Return saat ini
                    </span>
                </div>
            </div>
        </div>

        {{-- JUMLAH TRANSAKSI --}}
        <div class="col-md-6 col-xl-4 mb-3">
            <div class="return-summary-card">
                <div class="summary-icon transaction-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>

                <div class="summary-content">
                    <span class="summary-label">Total Transaksi Keluar</span>

                    <div class="summary-value">
                        {{ number_format($transaksi->total(), 0, ',', '.') }}
                        <small>transaksi</small>
                    </div>

                    <span class="summary-description">
                        Seluruh transaksi penyaluran Return
                    </span>
                </div>
            </div>
        </div>

        {{-- INFORMASI PRODUK --}}
        <div class="col-md-12 col-xl-4 mb-3">
            <div class="return-summary-card product-summary">
                <div class="summary-icon product-icon">
                    <i class="fas fa-fire"></i>
                </div>

                <div class="summary-content">
                    <span class="summary-label">Jenis Produk</span>

                    <div class="summary-value">
                        LPG 3 Kg
                    </div>

                    <span class="summary-description">
                        Penyaluran stok tambahan di luar stok Pangkalan
                    </span>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="return-table-card">

        <div class="return-table-header">
            <div>
                <h5>
                    <i class="fas fa-list-ul"></i>
                    Daftar Transaksi Return Keluar
                </h5>

                <p>Informasi lengkap penyaluran LPG Return ke pangkalan.</p>
            </div>

            <div class="table-total">
                <span class="total-dot"></span>
                {{ $transaksi->total() }} transaksi
            </div>
        </div>

        <div class="return-table-toolbar">
            <div class="table-information">
                <i class="fas fa-info-circle"></i>
                Data transaksi penyaluran Return
            </div>
        </div>

        <div class="table-responsive">
            <table class="table return-table">

                <thead>
                    <tr>
                        <th class="text-center" style="width: 60px;">No.</th>
                        <th>Nomor Transaksi</th>
                        <th>Tanggal</th>
                        <th>Pangkalan Tujuan</th>
                        <th>Supir</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-center">Dokumentasi</th>
                        <th class="text-center" style="min-width: 190px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksi as $item)

                        <tr>
                            {{-- NOMOR --}}
                            <td class="text-center text-muted">
                                {{ $transaksi->firstItem() + $loop->index }}
                            </td>

                            {{-- NOMOR TRANSAKSI --}}
                            <td>
                                <div class="transaction-number">
                                    <i class="fas fa-receipt"></i>
                                    {{ $item->nomor_transaksi }}
                                </div>
                            </td>

                            {{-- TANGGAL --}}
                            <td>
                                <div class="date-information">
                                    <i class="far fa-calendar-alt"></i>

                                    {{ $item->tanggal_transaksi
                                        ? \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y')
                                        : '—' }}
                                </div>
                            </td>

                            {{-- PANGKALAN --}}
                            <td>
                                @if($item->pangkalan)
                                    <div class="destination-information">
                                        <div class="destination-icon">
                                            <i class="fas fa-store"></i>
                                        </div>

                                        <span>
                                            {{ $item->pangkalan->nama_pangkalan }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-muted">
                                        Pangkalan tidak ditemukan
                                    </span>
                                @endif
                            </td>

                            {{-- SUPIR --}}
                            <td>
                                <div class="driver-information">
                                    <i class="fas fa-user-circle"></i>
                                    {{ $item->supir ?: '—' }}
                                </div>
                            </td>

                            {{-- JUMLAH --}}
                            <td class="text-center">
                                <span class="quantity-badge">
                                    {{ number_format($item->jumlah, 0, ',', '.') }}
                                    <small>tabung</small>
                                </span>
                            </td>

                            {{-- DOKUMENTASI --}}
                            <td class="text-center">
                                @if($item->dokumentasi)
                                    <a href="{{ asset('storage/' . $item->dokumentasi) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn-documentation">
                                        <i class="fas fa-image"></i>
                                        Lihat Foto
                                    </a>
                                @else
                                    <span class="no-documentation">
                                        <i class="fas fa-image"></i>
                                        Tidak ada
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="return-action-buttons">

                                    {{-- DETAIL --}}
                                    <a href="{{ route('return.transaksi-keluar.show', $item->id) }}"
                                       class="action-btn action-detail"
                                       title="Lihat detail">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('return.transaksi-keluar.edit', $item->id) }}"
                                       class="action-btn action-edit"
                                       title="Edit transaksi">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('return.transaksi-keluar.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus transaksi Return Keluar {{ $item->nomor_transaksi }}? Data transaksi dan foto dokumentasinya juga akan dihapus.');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-btn action-delete"
                                                title="Hapus transaksi">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="return-empty-state">
                                    <div class="empty-icon">
                                        <i class="fas fa-inbox"></i>
                                    </div>

                                    <h5>Belum Ada Transaksi</h5>

                                    <p>
                                        Belum ada data Return Keluar yang tercatat.
                                    </p>

                                    <a href="{{ route('return.transaksi-keluar.create') }}"
                                       class="btn btn-add-return">
                                        <i class="fas fa-plus"></i>
                                        Tambah Return Keluar
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if($transaksi->hasPages())
            <div class="return-pagination">

                <div class="pagination-information">
                    Menampilkan
                    <strong>{{ $transaksi->firstItem() ?? 0 }}</strong>
                    -
                    <strong>{{ $transaksi->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ $transaksi->total() }}</strong>
                    transaksi
                </div>

                <div>
                    {{ $transaksi->links() }}
                </div>

            </div>
        @endif

    </div>

</div>

<style>
    /* =====================================
       GENERAL
    ===================================== */

    .return-page {
        padding-bottom: 25px;
        color: #263248;
    }

    .return-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .return-breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #8a94a6;
        font-size: 12px;
        margin-bottom: 10px;
    }

    .return-breadcrumb i:first-child {
        color: #e65b63;
    }

    .return-breadcrumb i.fa-chevron-right {
        font-size: 9px;
    }

    .return-page-header h3 {
        font-size: 25px;
        font-weight: 700;
        color: #202b3c;
        margin: 0 0 7px;
    }

    .return-page-header p {
        color: #8a94a6;
        font-size: 13px;
        margin: 0;
    }

    .btn-add-return {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        background: #e95762;
        color: #fff !important;
        border: 1px solid #e95762;
        border-radius: 8px;
        padding: 11px 17px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all .2s ease;
        box-shadow: 0 4px 10px rgba(233, 87, 98, .15);
    }

    .btn-add-return:hover {
        background: #d94350;
        border-color: #d94350;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(233, 87, 98, .22);
    }

    .return-alert {
        border-radius: 9px;
        margin-bottom: 20px;
    }

    /* =====================================
       SUMMARY CARDS
    ===================================== */

    .return-summary {
        margin-bottom: 12px;
    }

    .return-summary-card {
        display: flex;
        align-items: center;
        gap: 17px;
        min-height: 125px;
        height: 100%;
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        padding: 22px;
        box-shadow: 0 3px 15px rgba(30, 45, 70, .035);
        transition: all .2s ease;
    }

    .return-summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 20px rgba(30, 45, 70, .07);
    }

    .summary-icon {
        width: 53px;
        height: 53px;
        min-width: 53px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 21px;
    }

    .stock-icon {
        background: #fff0f0;
        color: #e95762;
    }

    .transaction-icon {
        background: #edf4ff;
        color: #3983e6;
    }

    .product-icon {
        background: #fff5e7;
        color: #e9a23b;
    }

    .summary-content {
        min-width: 0;
    }

    .summary-label {
        display: block;
        font-size: 12px;
        color: #8490a3;
        font-weight: 500;
        margin-bottom: 6px;
    }

    .summary-value {
        font-size: 25px;
        font-weight: 700;
        color: #263248;
        line-height: 1.3;
    }

    .summary-value small {
        font-size: 12px;
        font-weight: 500;
        color: #8993a5;
    }

    .summary-description {
        display: block;
        font-size: 11px;
        color: #9aa3b2;
        margin-top: 5px;
        line-height: 1.5;
    }

    /* =====================================
       TABLE CARD
    ===================================== */

    .return-table-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(30, 45, 70, .035);
        margin-top: 10px;
    }

    .return-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 21px 24px;
        border-bottom: 1px solid #edf0f5;
    }

    .return-table-header h5 {
        font-size: 16px;
        font-weight: 700;
        color: #263248;
        margin: 0 0 6px;
    }

    .return-table-header h5 i {
        color: #e95762;
        margin-right: 8px;
    }

    .return-table-header p {
        color: #929bad;
        font-size: 12px;
        margin: 0;
    }

    .table-total {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff1f1;
        color: #d94c57;
        border-radius: 20px;
        padding: 7px 13px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .total-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #e95762;
    }

    .return-table-toolbar {
        padding: 13px 24px;
        background: #fbfcfe;
        border-bottom: 1px solid #edf0f5;
    }

    .table-information {
        font-size: 11px;
        color: #8993a5;
    }

    .table-information i {
        margin-right: 5px;
        color: #3983e6;
    }

    /* =====================================
       TABLE
    ===================================== */

    .return-table {
        width: 100%;
        min-width: 1050px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .return-table thead th {
        background: #f7f8fb;
        color: #788397;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 15px 14px;
        border: none;
        border-bottom: 1px solid #edf0f5;
        white-space: nowrap;
        vertical-align: middle;
    }

    .return-table tbody td {
        padding: 15px 14px;
        color: #455166;
        font-size: 12px;
        border-bottom: 1px solid #f0f2f6;
        vertical-align: middle;
    }

    .return-table tbody tr:last-child td {
        border-bottom: none;
    }

    .return-table tbody tr {
        transition: background .15s ease;
    }

    .return-table tbody tr:hover {
        background: #fafbfe;
    }

    .transaction-number {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #34445c;
        font-weight: 600;
        white-space: nowrap;
    }

    .transaction-number i {
        color: #a0aabc;
        font-size: 13px;
    }

    .date-information {
        display: flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
    }

    .date-information i {
        color: #9aa5b5;
    }

    .destination-information {
        display: flex;
        align-items: center;
        gap: 9px;
        font-weight: 600;
        color: #34445c;
    }

    .destination-icon {
        width: 30px;
        height: 30px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 8px;
        background: #eef4ff;
        color: #4a83d8;
        font-size: 12px;
    }

    .driver-information {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .driver-information i {
        color: #9ba6b6;
        font-size: 15px;
    }

    .quantity-badge {
        display: inline-block;
        background: #fff0f0;
        color: #dc515b;
        border-radius: 6px;
        padding: 6px 9px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .quantity-badge small {
        font-size: 10px;
        font-weight: 500;
    }

    /* =====================================
       DOCUMENTATION
    ===================================== */

    .btn-documentation {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border: 1px solid #d9e6fb;
        background: #f4f8ff;
        color: #397bd0 !important;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none !important;
        white-space: nowrap;
        transition: all .2s ease;
    }

    .btn-documentation:hover {
        background: #e7f0ff;
        border-color: #a9c8f2;
    }

    .no-documentation {
        color: #a3aab6;
        font-size: 11px;
        white-space: nowrap;
    }

    /* =====================================
       ACTION BUTTONS
    ===================================== */

    .return-action-buttons {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
    }

    .return-action-buttons form {
        margin: 0;
    }

    .action-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 32px;
        height: 32px;
        border-radius: 7px;
        border: none;
        text-decoration: none !important;
        cursor: pointer;
        transition: all .2s ease;
        font-size: 12px;
    }

    .action-detail {
        color: #3685d9 !important;
        background: #edf5ff;
    }

    .action-detail:hover {
        background: #3685d9;
        color: #fff !important;
    }

    .action-edit {
        color: #d99527 !important;
        background: #fff6e8;
    }

    .action-edit:hover {
        background: #e5a02e;
        color: #fff !important;
    }

    .action-delete {
        color: #df555f;
        background: #fff0f0;
    }

    .action-delete:hover {
        background: #df555f;
        color: #fff;
    }

    /* =====================================
       EMPTY STATE
    ===================================== */

    .return-empty-state {
        padding: 55px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        border-radius: 50%;
        background: #f1f4f9;
        color: #9aa6b7;
        font-size: 25px;
    }

    .return-empty-state h5 {
        color: #34445c;
        font-size: 16px;
        font-weight: 700;
    }

    .return-empty-state p {
        color: #9aa3b2;
        font-size: 12px;
        margin-bottom: 20px;
    }

    /* =====================================
       PAGINATION
    ===================================== */

    .return-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 17px 24px;
        border-top: 1px solid #edf0f5;
    }

    .pagination-information {
        color: #8a94a6;
        font-size: 11px;
    }

    .pagination-information strong {
        color: #445168;
    }

    .return-pagination nav p {
        margin-bottom: 0;
    }

    .return-pagination .pagination {
        margin-bottom: 0;
    }

    /* =====================================
       RESPONSIVE
    ===================================== */

    @media (max-width: 768px) {

        .return-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .return-page-header h3 {
            font-size: 21px;
        }

        .btn-add-return {
            width: 100%;
        }

        .return-summary-card {
            min-height: 110px;
            padding: 17px;
        }

        .return-table-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 18px;
        }

        .return-table-toolbar {
            padding: 12px 18px;
        }

        .return-pagination {
            padding: 16px 18px;
        }

        .return-pagination > div:last-child {
            width: 100%;
            overflow-x: auto;
        }
    }
</style>

@endsection
