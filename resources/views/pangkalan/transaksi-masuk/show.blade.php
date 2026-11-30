 @extends('layouts.kai')

@section('title', 'Detail Transaksi Masuk')
@section('page_title', 'Detail Transaksi Masuk Pangkalan')

@section('content')

<div class="container-fluid px-0">

    {{-- Header halaman --}}
    <div class="d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Transaksi Masuk</h4>
            <p class="text-muted mb-0">
                Nomor Transaksi:
                <strong>{{ $transaksiPangkalan->nomor_transaksi }}</strong>
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('pangkalan.transaksi-masuk.index') }}"
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Kembali
            </a>

            <a href="{{ route('pangkalan.transaksi-masuk.edit', $transaksiPangkalan) }}"
               class="btn btn-warning">
                <i class="fas fa-edit me-1"></i>
                Edit
            </a>

            <a href="{{ route('pangkalan.transaksi-masuk.pdf', $transaksiPangkalan) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="btn btn-primary">
                <i class="fas fa-file-pdf me-1"></i>
                Cetak PDF
            </a>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4 align-items-start">

        {{-- Kolom kiri: informasi transaksi --}}
        <div class="col-12 col-xl-8">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-header bg-white py-3">
                    <h4 class="card-title mb-1">
                        <i class="fas fa-clipboard-list text-primary me-2"></i>
                        Informasi Transaksi
                    </h4>
                    <p class="text-muted small mb-0">
                        Rincian penerimaan LPG yang tercatat dalam sistem.
                    </p>
                </div>

                <div class="card-body p-4">

                    <div class="row g-4">

                        <div class="col-12 col-md-6">
                            <div class="text-muted small mb-1">Nomor Transaksi</div>
                            <div class="fw-semibold text-break">
                                {{ $transaksiPangkalan->nomor_transaksi ?: '-' }}
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="text-muted small mb-1">Tanggal Transaksi</div>
                            <div class="fw-semibold">
                                {{ $transaksiPangkalan->tanggal_transaksi
                                    ? \Carbon\Carbon::parse($transaksiPangkalan->tanggal_transaksi)->translatedFormat('d F Y')
                                    : '-' }}
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="text-muted small mb-1">Jenis Transaksi</div>
                            <span class="badge badge-success">
                                <i class="fas fa-arrow-down me-1"></i>
                                Pangkalan Masuk
                            </span>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="text-muted small mb-1">Produk</div>
                            <div class="fw-semibold">LPG 3 Kg</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="text-muted small mb-1">Nama Supir</div>
                            <div class="fw-semibold">
                                {{ $transaksiPangkalan->supir ?: '-' }}
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="text-muted small mb-1">Kontak Supir</div>
                            <div class="fw-semibold">
                                {{ $transaksiPangkalan->kontak ?: '-' }}
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="text-muted small mb-1">Nomor Surat Jalan</div>
                            <div class="fw-semibold">
                                {{ $transaksiPangkalan->nomor_surat_jalan ?: '-' }}
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="text-muted small mb-1">Jumlah LPG Diterima</div>
                            <div class="fs-3 fw-bold text-success">
                                +{{ number_format((int) $transaksiPangkalan->jumlah, 0, ',', '.') }}
                                <span class="fs-6 fw-normal">tabung</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="my-0">
                            <div class="text-muted small mb-2">Keterangan</div>
                            <div class="p-3 rounded bg-light"
                                 style="white-space: pre-line; overflow-wrap: anywhere;">
                                {{ $transaksiPangkalan->keterangan ?: 'Tidak ada keterangan.' }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Ringkasan jumlah --}}
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-light text-success d-flex align-items-center justify-content-center"
                             style="width: 55px; height: 55px; flex-shrink: 0;">
                            <i class="fas fa-truck-loading fa-lg"></i>
                        </div>

                        <div>
                            <p class="text-muted small mb-1">
                                LPG Masuk pada Transaksi Ini
                            </p>
                            <h3 class="fw-bold mb-0">
                                {{ number_format((int) $transaksiPangkalan->jumlah, 0, ',', '.') }}
                                <small class="fs-6 fw-normal text-muted">tabung</small>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Kolom kanan: dokumentasi --}}
        <div class="col-12 col-xl-4">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white py-3">
                    <h4 class="card-title mb-1">
                        <i class="fas fa-camera text-primary me-2"></i>
                        Dokumentasi Foto
                    </h4>
                    <p class="text-muted small mb-0">
                        Foto bukti penerimaan LPG.
                    </p>
                </div>

                <div class="card-body p-3">

                    @if ($transaksiPangkalan->dokumentasi)
                        @php
                            $fotoUrl = asset('storage/' . $transaksiPangkalan->dokumentasi);
                        @endphp

                        <a href="{{ $fotoUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="d-block text-center"
                           title="Klik untuk membuka foto ukuran penuh">

                            <img
                                src="{{ $fotoUrl }}"
                                alt="Dokumentasi Transaksi Masuk"
                                class="img-fluid rounded border"
                                style="width: 100%; max-height: 360px; object-fit: contain; background: #f8f9fa;"
                                onerror="this.style.display='none'; document.getElementById('foto-error').style.display='block';"
                            >
                        </a>

                        <div id="foto-error" class="alert alert-warning mt-3 mb-0"
                             style="display: none;">
                            Foto tidak dapat ditampilkan.
                            <a href="{{ $fotoUrl }}" target="_blank"
                               rel="noopener noreferrer">
                                Buka foto
                            </a>
                        </div>

                        <p class="text-muted small text-center mt-3 mb-0">
                            <i class="fas fa-search-plus me-1"></i>
                            Klik foto untuk melihat ukuran penuh.
                        </p>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-image fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">
                                Belum ada dokumentasi foto.
                            </p>
                        </div>
                    @endif

                </div>
            </div>

        </div>

    </div>

</div>

@endsection