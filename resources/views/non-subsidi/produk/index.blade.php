
@extends('layouts.kai')

@section('title', 'Produk LPG Non-Subsidi')
@section('page_title', 'Produk LPG Non-Subsidi')

@section('content')
<div class="container-fluid">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Produk</h4>
            <p class="text-muted mb-0">
                Kelola produk LPG Non-Subsidi.
            </p>
        </div>

        <a href="{{ route('non-subsidi.produk.create') }}"
           class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Tambah Produk
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Jenis Produk</p>
                    <h3 class="fw-bold">{{ $produks->total() }}</h3>
                    <i class="fas fa-boxes text-primary"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Produk --}}
    <div class="card card-round">
        <div class="card-header">
            <h4 class="card-title mb-0">
                Daftar Produk LPG Non-Subsidi
            </h4>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="55">No</th>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Ukuran</th>
                            <th class="text-center">Lead Time</th>
                            <th class="text-end">Total Masuk</th>
                            <th class="text-end">Total Keluar</th>
                            <th class="text-end">Stok</th>
                            <th>Status</th>
                            <th width="145" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($produks as $index => $produk)

                            @php
                                $masuk = (int) ($produk->total_masuk ?? 0);
                                $keluar = (int) ($produk->total_keluar ?? 0);
                                $stok = $masuk - $keluar;
                            @endphp

                            <tr>
                                <td>
                                    {{ $produks->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $produk->kode_produk }}
                                    </span>
                                </td>

                                <td>
                                    {{ $produk->nama_produk }}
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $produk->ukuran_kg }} Kg
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-primary">
                                        {{ $produk->lead_time_hari }} Hari
                                    </span>
                                </td>

                                <td class="text-end">
                                    {{ number_format($masuk, 0, ',', '.') }}
                                </td>

                                <td class="text-end">
                                    {{ number_format($keluar, 0, ',', '.') }}
                                </td>

                                <td class="text-end fw-bold">
                                    {{ number_format($stok, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($produk->status)
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('non-subsidi.produk.edit', $produk->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('non-subsidi.produk.destroy', $produk->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="10"
                                    class="text-center text-muted py-4">
                                    Belum ada data produk.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $produks->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
