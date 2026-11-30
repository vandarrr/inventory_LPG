
@extends('layouts.kai')

@section('title', 'Barang Keluar Non-Subsidi')
@section('page_title', 'Barang Keluar Non-Subsidi')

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
            <h4 class="fw-bold mb-1">Transaksi Barang Keluar</h4>
            <p class="text-muted mb-0">
                Riwayat pengeluaran LPG Non-Subsidi kepada pelanggan.
            </p>
        </div>

        <a href="{{ route('non-subsidi.barang-keluar.create') }}"
           class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Tambah Barang Keluar
        </a>
    </div>

    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Transaksi</p>
                    <h3 class="fw-bold">
                        {{ number_format($totalTransaksi, 0, ',', '.') }}
                    </h3>
                    <i class="fas fa-file-invoice text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Tabung Keluar</p>
                    <h3 class="fw-bold">
                        {{ number_format($totalTabung, 0, ',', '.') }}
                    </h3>
                    <i class="fas fa-truck text-warning"></i>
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
                  action="{{ route('non-subsidi.barang-keluar.index') }}">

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
                               placeholder="Nomor, pelanggan, referensi">
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-1"></i>
                            Terapkan
                        </button>

                        <a href="{{ route('non-subsidi.barang-keluar.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Riwayat --}}
    <div class="card card-round">
        <div class="card-header">
            <h4 class="card-title mb-0">Riwayat Barang Keluar</h4>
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
                            <th>Penerima</th>
                            <th>Sumber</th>
                            <th>Referensi</th>
                            <th class="text-end">Jumlah</th>
                            <th>Dokumentasi</th>
                            <th class="text-center">Aksi</th>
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

                                <td>
                                    @if($transaksi->non_subsidi_permintaan_id)
                                        <span class="badge bg-info">
                                            Pemenuhan Permintaan
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            {{ $transaksi->permintaan->nomor_permintaan ?? 'Permintaan terkait' }}
                                        </small>
                                    @else
                                        <span class="badge bg-secondary">
                                            Manual / Belum Terhubung
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $transaksi->referensi ?? '-' }}</td>

                                <td class="text-end fw-bold text-danger">
                                    -{{ number_format($transaksi->jumlah, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    @if($transaksi->dokumentasi)
                                        @php
                                            $urlDokumentasi = \Illuminate\Support\Facades\Storage::disk('public')->url($transaksi->dokumentasi);
                                        @endphp

                                        <a href="{{ $urlDokumentasi }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           title="Lihat dokumentasi">
                                            <img src="{{ $urlDokumentasi }}"
                                                 alt="Dokumentasi transaksi"
                                                 loading="lazy"
                                                 class="img-thumbnail"
                                                 style="width:65px;height:65px;object-fit:cover;">
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('non-subsidi.barang-keluar.edit', $transaksi->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit transaksi">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    Belum ada transaksi barang keluar.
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
