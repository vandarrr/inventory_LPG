
@extends('layouts.kai')

@section('title', 'Transaksi Masuk Pangkalan')
@section('page_title', 'Transaksi Masuk Pangkalan')

@section('content')

<div class="container-fluid px-0">

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Transaksi gagal diproses.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="row mb-4">
        <div class="col-md-6 col-xl-4">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-success bubble-shadow-small">
                                <i class="fas fa-box-open"></i>
                            </div>
                        </div>

                        <div class="col col-stats ms-3">
                            <div class="numbers">
                                <p class="card-category">Transaksi di Halaman Ini</p>
                                <h4 class="card-title">{{ $transaksi->count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-primary bubble-shadow-small">
                                <i class="fas fa-truck-loading"></i>
                            </div>
                        </div>

                        <div class="col col-stats ms-3">
                            <div class="numbers">
                                <p class="card-category">Jumlah Tabung di Halaman Ini</p>
                                <h4 class="card-title">
                                    {{ number_format((int) $transaksi->sum('jumlah'), 0, ',', '.') }}
                                </h4>
                                <small class="text-muted">
                                    Total pada halaman aktif, bukan seluruh riwayat.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel transaksi --}}
    <div class="card">
        <div class="card-header">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <h4 class="card-title mb-1">Daftar Transaksi Masuk</h4>
                    <p class="text-muted mb-0">
                        Data penerimaan LPG untuk stok Pangkalan.
                    </p>
                </div>

                <a href="{{ route('pangkalan.transaksi-masuk.create') }}"
                   class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Tambah Transaksi Masuk
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="min-width: 100px;">Tanggal</th>
                            <th style="min-width: 175px;">No. Transaksi</th>
                            <th style="min-width: 150px;">Supir</th>
                            <th style="min-width: 130px;">Kontak</th>
                            <th style="min-width: 160px;">No. Surat Jalan</th>
                            <th class="text-end" style="min-width: 120px;">Jumlah</th>
                            <th class="text-center" style="min-width: 120px;">Dokumentasi</th>
                            <th class="text-center" style="min-width: 190px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transaksi as $item)
                            <tr>
                                <td>
                                    {{ $item->tanggal_transaksi
                                        ? \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $item->nomor_transaksi }}
                                    </span>

                                    @if ($item->keterangan)
                                        <div class="small text-muted mt-1"
                                             title="{{ $item->keterangan }}">
                                            {{ \Illuminate\Support\Str::limit($item->keterangan, 45) }}
                                        </div>
                                    @endif
                                </td>

                                <td>{{ $item->supir ?: '-' }}</td>

                                <td>{{ $item->kontak ?: '-' }}</td>

                                <td>{{ $item->nomor_surat_jalan ?: '-' }}</td>

                                <td class="text-end">
                                    <span class="badge badge-success">
                                        +{{ number_format((int) $item->jumlah, 0, ',', '.') }}
                                        tabung
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if ($item->dokumentasi)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->dokumentasi) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-image me-1"></i>
                                            Lihat Foto
                                        </a>
                                    @else
                                        <span class="text-muted small">Tidak ada</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center flex-wrap gap-1">

                                        <a href="{{ route('pangkalan.transaksi-masuk.show', $item) }}"
                                           class="btn btn-sm btn-info"
                                           title="Detail transaksi">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('pangkalan.transaksi-masuk.edit', $item) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit transaksi">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('pangkalan.transaksi-masuk.destroy', $item) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus transaksi {{ $item->nomor_transaksi }}? Stok akan diperiksa sebelum penghapusan.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus transaksi">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <h5>Belum Ada Transaksi Masuk</h5>
                                    <p class="text-muted mb-3">
                                        Belum ada data penerimaan LPG yang tercatat.
                                    </p>

                                    <a href="{{ route('pangkalan.transaksi-masuk.create') }}"
                                       class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i>
                                        Tambah Transaksi Pertama
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($transaksi->hasPages())
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-3">
                    <div class="text-muted small">
                        Menampilkan {{ $transaksi->firstItem() ?? 0 }}
                        sampai {{ $transaksi->lastItem() ?? 0 }}
                        dari {{ $transaksi->total() }} transaksi
                    </div>

                    <div>
                        {{ $transaksi->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
