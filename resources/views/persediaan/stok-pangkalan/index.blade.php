
@extends('layouts.kai')

@section('title', 'Stok Pangkalan')
@section('page_title', 'Stok Pangkalan')

@section('content')

<div class="container-fluid stock-page">

    {{-- HEADER --}}
    <div class="stock-header mb-4">

        <div>
            <span class="stock-breadcrumb">
                Persediaan / Stok Pangkalan
            </span>

            <h3 class="stock-title">
                Stok Pangkalan
            </h3>

            <p class="stock-description">
                Monitoring persediaan LPG 3 Kg untuk distribusi Pangkalan.
            </p>
        </div>

        <div class="stock-product-label">
            <i class="fas fa-box me-2"></i>
            LPG 3 Kg
        </div>

    </div>


    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        {{-- STOK TERSEDIA --}}
        <div class="col-md-4">

            <div class="stock-card stock-card-primary">

                <div class="stock-card-content">

                    <span class="stock-label">
                        Stok Pangkalan Tersedia
                    </span>

                    <h2>
                        {{ number_format($stokTersedia, 0, ',', '.') }}
                    </h2>

                    <span class="stock-unit">
                        Tabung LPG 3 Kg
                    </span>

                </div>

                <div class="stock-icon">
                    <i class="fas fa-boxes-stacked"></i>
                </div>

            </div>

        </div>


        {{-- TOTAL MASUK --}}
        <div class="col-md-4">

            <div class="stock-card">

                <div class="stock-card-content">

                    <span class="stock-label">
                        Total Pangkalan Masuk
                    </span>

                    <h2 class="text-success">
                        {{ number_format($totalMasuk, 0, ',', '.') }}
                    </h2>

                    <span class="stock-unit">
                        Akumulasi seluruh transaksi masuk
                    </span>

                </div>

                <div class="stock-icon icon-green">
                    <i class="fas fa-arrow-down"></i>
                </div>

            </div>

        </div>


        {{-- TOTAL KELUAR --}}
        <div class="col-md-4">

            <div class="stock-card">

                <div class="stock-card-content">

                    <span class="stock-label">
                        Total Pangkalan Keluar
                    </span>

                    <h2 class="text-danger">
                        {{ number_format($totalKeluar, 0, ',', '.') }}
                    </h2>

                    <span class="stock-unit">
                        Akumulasi seluruh transaksi keluar
                    </span>

                </div>

                <div class="stock-icon icon-red">
                    <i class="fas fa-arrow-up"></i>
                </div>

            </div>

        </div>

    </div>


    {{-- INFORMASI STOK --}}
    <div class="stock-information mb-4">

        <div class="stock-information-icon">
            <i class="fas fa-info-circle"></i>
        </div>

        <div>
            <strong>Informasi Perhitungan Stok</strong>

            <p class="mb-0">
                Stok tersedia dihitung dari total Pangkalan Masuk
                dikurangi total Pangkalan Keluar.
                Perhitungan ini terpisah dari persediaan Return.
            </p>
        </div>

    </div>


    {{-- RIWAYAT PERGERAKAN --}}
    <div class="stock-table-card">

        <div class="stock-table-header">

            <div>
                <h5>
                    <i class="fas fa-history me-2"></i>
                    Pergerakan Stok Terakhir
                </h5>

                <p>
                    Sepuluh transaksi Pangkalan terbaru.
                </p>
            </div>

            <a href="{{ route('pangkalan.history.index') }}"
               class="btn btn-outline-primary btn-sm">

                Lihat History
                <i class="fas fa-arrow-right ms-1"></i>

            </a>

        </div>


        <div class="table-responsive">

            <table class="table stock-table align-middle mb-0">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Transaksi</th>
                        <th>Tanggal</th>
                        <th>Jenis Transaksi</th>
                        <th>Pangkalan</th>
                        <th>Supir</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transaksiTerakhir as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-bold">
                                {{ $item->nomor_transaksi }}
                            </td>

                            <td>
                                {{ $item->tanggal_transaksi?->format('d/m/Y') }}
                            </td>

                            <td>

                                @if($item->jenis_transaksi === 'masuk')

                                    <span class="stock-badge badge-masuk">
                                        <i class="fas fa-arrow-down me-1"></i>
                                        Masuk
                                    </span>

                                @else

                                    <span class="stock-badge badge-keluar">
                                        <i class="fas fa-arrow-up me-1"></i>
                                        Keluar
                                    </span>

                                @endif

                            </td>

                            <td>
                                {{ $item->pangkalan?->nama_pangkalan ?? '—' }}
                            </td>

                            <td>
                                {{ $item->supir ?: '—' }}
                            </td>

                            <td class="fw-bold">
                                {{ number_format($item->jumlah, 0, ',', '.') }}
                                tabung
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">

                                <i class="fas fa-box-open fa-2x text-muted mb-3"></i>

                                <p class="text-muted mb-0">
                                    Belum ada transaksi Pangkalan.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<style>

    .stock-page {
        padding-bottom: 30px;
    }

    .stock-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .stock-breadcrumb {
        display: block;
        font-size: 11px;
        color: #929baa;
        margin-bottom: 8px;
    }

    .stock-title {
        font-size: 23px;
        font-weight: 700;
        color: #263449;
        margin-bottom: 5px;
    }

    .stock-description {
        font-size: 12px;
        color: #929baa;
        margin-bottom: 0;
    }

    .stock-product-label {
        padding: 10px 15px;
        border-radius: 8px;
        background: #edf3ff;
        color: #2463eb;
        font-size: 12px;
        font-weight: 700;
    }

    .stock-card {
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
        min-height: 145px;
        padding: 23px;
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(25,42,70,.035);
        overflow: hidden;
    }

    .stock-card-primary {
        border-left: 4px solid #2463eb;
    }

    .stock-label {
        display: block;
        color: #929baa;
        font-size: 12px;
        margin-bottom: 10px;
    }

    .stock-card h2 {
        color: #263449;
        font-size: 29px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .stock-unit {
        color: #a0a8b5;
        font-size: 10px;
    }

    .stock-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 49px;
        height: 49px;
        border-radius: 12px;
        background: #edf3ff;
        color: #2463eb;
        font-size: 20px;
        flex-shrink: 0;
    }

    .icon-green {
        background: #eaf8f0;
        color: #299b62;
    }

    .icon-red {
        background: #fff0f0;
        color: #df4c4c;
    }

    .stock-information {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 17px 20px;
        background: #edf3ff;
        border: 1px solid #dce8ff;
        border-radius: 10px;
        color: #365b9b;
    }

    .stock-information-icon {
        font-size: 18px;
        padding-top: 2px;
    }

    .stock-information strong {
        font-size: 12px;
    }

    .stock-information p {
        font-size: 11px;
        margin-top: 5px;
        line-height: 1.6;
    }

    .stock-table-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(25,42,70,.035);
        overflow: hidden;
    }

    .stock-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 20px;
        border-bottom: 1px solid #edf0f5;
    }

    .stock-table-header h5 {
        color: #263449;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stock-table-header p {
        color: #929baa;
        font-size: 11px;
        margin: 0;
    }

    .stock-table {
        min-width: 850px;
    }

    .stock-table thead th {
        background: #f8f9fc;
        color: #697386;
        padding: 14px;
        font-size: 10px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .stock-table tbody td {
        padding: 14px;
        font-size: 11px;
        color: #566174;
        border-bottom: 1px solid #f0f2f6;
    }

    .stock-badge {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 600;
    }

    .badge-masuk {
        color: #299b62;
        background: #eaf8f0;
    }

    .badge-keluar {
        color: #df4c4c;
        background: #fff0f0;
    }

    @media(max-width: 576px) {
        .stock-title {
            font-size: 20px;
        }

        .stock-card {
            min-height: 125px;
        }
    }

</style>

@endsection
