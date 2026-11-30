
@extends('layouts.kai')

@section('page_title', '')

@section('content')

<div class="container-fluid">

    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>
        </div>
    @endif

    {{-- NOTIFIKASI GAGAL --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="mb-1 fw-bold">Return Masuk</h4>
            <p class="text-muted mb-0">
                Pencatatan LPG 3 Kg yang masuk ke Stok Return
            </p>
        </div>

        <a href="{{ route('return.transaksi-masuk.create') }}"
           class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Tambah Return Masuk
        </a>
    </div>

    {{-- INFORMASI --}}
    <div class="alert alert-info" role="alert">
        <i class="fas fa-info-circle me-2"></i>
        Return Masuk merupakan LPG tambahan di luar stok Pangkalan.
        Transaksi ini akan menambah <strong>Stok Return</strong>.
    </div>

    {{-- DAFTAR TRANSAKSI --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-clipboard-list me-2 text-primary"></i>
                Daftar Return Masuk
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th width="60" class="text-center">No</th>
                            <th>Nomor Transaksi</th>
                            <th>Tanggal</th>
                            <th>Supir</th>
                            <th>Kontak</th>
                            <th>No. Referensi</th>
                            <th class="text-center">Jumlah</th>
                            <th width="160" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transaksi as $index => $item)
                            <tr>
                                <td class="text-center">
                                    {{ $transaksi->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $item->nomor_transaksi }}
                                    </span>
                                </td>

                                <td>
                                    {{ $item->tanggal_transaksi
                                        ? \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y')
                                        : '—' }}
                                </td>

                                <td>{{ $item->supir ?: '—' }}</td>

                                <td>{{ $item->kontak ?: '—' }}</td>

                                <td>{{ $item->nomor_referensi ?: '—' }}</td>

                                <td class="text-center">
                                    <span class="badge bg-success">
                                        {{ number_format($item->jumlah, 0, ',', '.') }}
                                        tabung
                                    </span>
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center gap-1">

                                        {{-- DETAIL --}}
                                        <a href="{{ route('return.transaksi-masuk.show', $item) }}"
                                           class="btn btn-sm btn-info text-white"
                                           title="Lihat Detail"
                                           aria-label="Lihat detail transaksi">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        {{-- EDIT --}}
                                        <a href="{{ route('return.transaksi-masuk.edit', $item) }}"
                                           class="btn btn-sm btn-warning text-dark"
                                           title="Edit Transaksi"
                                           aria-label="Edit transaksi">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        {{-- HAPUS --}}
                                        <form action="{{ route('return.transaksi-masuk.destroy', $item) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus transaksi Return Masuk {{ $item->nomor_transaksi }}?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus Transaksi"
                                                    aria-label="Hapus transaksi">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-undo fa-2x mb-3"></i>
                                        <p class="mb-1 fw-semibold">
                                            Belum ada transaksi Return Masuk
                                        </p>
                                        <small>
                                            Klik tombol Tambah Return Masuk untuk mencatat transaksi baru.
                                        </small>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            @if($transaksi->hasPages())
                <div class="d-flex justify-content-end mt-4">
                    {{ $transaksi->links() }}
                </div>
            @endif

        </div>
    </div>

</div>

@endsection
