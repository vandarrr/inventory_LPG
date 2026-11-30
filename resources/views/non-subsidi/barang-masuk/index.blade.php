
@extends('layouts.kai')

@section('title', 'Barang Masuk Non-Subsidi')
@section('page_title', 'Barang Masuk Non-Subsidi')

@section('content')
<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Transaksi Barang Masuk</h4>
            <p class="text-muted mb-0">
                Riwayat penerimaan LPG Non-Subsidi dari supplier.
            </p>
        </div>

        <a href="{{ route('non-subsidi.barang-masuk.create') }}"
           class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Tambah Barang Masuk
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Transaksi</p>
                    <h3 class="fw-bold">{{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
                    <i class="fas fa-file-invoice text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Tabung Masuk</p>
                    <h3 class="fw-bold">{{ number_format($totalTabung, 0, ',', '.') }}</h3>
                    <i class="fas fa-boxes text-success"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card card-round mb-4">
        <div class="card-header">
            <h4 class="card-title mb-0">Filter Transaksi</h4>
        </div>

        <div class="card-body">
            <form method="GET"
                  action="{{ route('non-subsidi.barang-masuk.index') }}">

                <div class="row align-items-end">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date"
                               name="tanggal_mulai"
                               class="form-control"
                               value="{{ request('tanggal_mulai') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date"
                               name="tanggal_akhir"
                               class="form-control"
                               value="{{ request('tanggal_akhir') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Produk</label>
                        <select name="produk_id" class="form-select">
                            <option value="">Semua Produk</option>
                            @foreach($produks as $produk)
                                <option value="{{ $produk->id }}"
                                    {{ request('produk_id') == $produk->id ? 'selected' : '' }}>
                                    {{ $produk->nama_produk }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Pencarian</label>
                        <input type="text"
                               name="keyword"
                               class="form-control"
                               value="{{ request('keyword') }}"
                               placeholder="Nomor, supplier, referensi">
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-1"></i>
                            Terapkan
                        </button>

                        <a href="{{ route('non-subsidi.barang-masuk.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card card-round">
        <div class="card-header">
            <h4 class="card-title mb-0">Riwayat Barang Masuk</h4>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nomor Transaksi</th>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Supplier</th>
                            <th>Referensi</th>
                            <th class="text-end">Jumlah</th>
                            <th>Dokumentasi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transaksis as $index => $transaksi)
                            <tr>
                                <td>{{ $transaksis->firstItem() + $index }}</td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $transaksi->nomor_transaksi }}
                                    </span>
                                </td>

                                <td>
                                    {{ $transaksi->tanggal_transaksi->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $transaksi->produk->nama_produk ?? '-' }}
                                </td>

                                <td>
                                    {{ $transaksi->pihak_nama }}
                                    @if($transaksi->pihak_kontak)
                                        <br>
                                        <small class="text-muted">
                                            {{ $transaksi->pihak_kontak }}
                                        </small>
                                    @endif
                                </td>

                                <td>{{ $transaksi->referensi ?? '-' }}</td>

                                <td class="text-end fw-bold text-success">
                                    +{{ number_format($transaksi->jumlah, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    @if($transaksi->dokumentasi)
                                        <a href="{{ asset('storage/' . $transaksi->dokumentasi) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-image me-1"></i>
                                            Lihat
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada transaksi barang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $transaksis->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
