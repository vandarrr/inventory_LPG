
@extends('layouts.kai')

@section('title', 'Penuhi Permintaan')
@section('page_title', 'Penuhi Permintaan Pelanggan')

@section('content')
<div class="container-fluid">

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Permintaan belum dapat diproses:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-round mb-4">
        <div class="card-header">
            <h4 class="card-title mb-0">Informasi Permintaan</h4>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nomor Permintaan</small>
                    <div class="fw-bold">{{ $permintaan->nomor_permintaan }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Tanggal Permintaan</small>
                    <div class="fw-bold">
                        {{ $permintaan->tanggal_permintaan->format('d/m/Y') }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Pelanggan</small>
                    <div class="fw-bold">{{ $permintaan->nama_pelanggan }}</div>
                    <small class="text-muted">
                        {{ $permintaan->kontak_pelanggan ?? '-' }}
                    </small>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Produk</small>
                    <div class="fw-bold">{{ $produk->nama_produk }}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Jumlah Diminta</small>
                    <h4 class="fw-bold">
                        {{ number_format($permintaan->jumlah_diminta, 0, ',', '.') }}
                    </h4>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Sudah Terpenuhi</small>
                    <h4 class="fw-bold text-success">
                        {{ number_format($permintaan->jumlah_terpenuhi, 0, ',', '.') }}
                    </h4>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Sisa Permintaan</small>
                    <h4 class="fw-bold text-warning">
                        {{ number_format($permintaan->sisa_permintaan, 0, ',', '.') }}
                    </h4>
                </div>

            </div>
        </div>
    </div>

    <div class="card card-round mb-4">
        <div class="card-body">
            <small class="text-muted">Stok Produk Tersedia</small>

            <h2 class="fw-bold {{ $stokTersedia > 0 ? 'text-success' : 'text-danger' }}">
                {{ number_format($stokTersedia, 0, ',', '.') }}
                <small class="fs-6 text-muted">Tabung</small>
            </h2>

            @if($stokTersedia < $permintaan->sisa_permintaan)
                <div class="alert alert-warning mb-0">
                    Stok belum cukup untuk memenuhi seluruh sisa permintaan.
                    Kamu masih dapat memenuhi sebagian permintaan sesuai stok.
                </div>
            @endif
        </div>
    </div>

    <div class="card card-round">
        <div class="card-header">
            <h4 class="card-title mb-0">Form Pemenuhan Permintaan</h4>
        </div>

        <div class="card-body">

            <form id="formPemenuhan"
                  action="{{ route('non-subsidi.permintaan.fulfill', $permintaan->id) }}"
                  method="POST">

                @csrf

                <input type="hidden"
                       name="submission_token"
                       value="{{ old('submission_token', $submissionToken) }}">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Barang Keluar <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="tanggal_transaksi"
                               class="form-control @error('tanggal_transaksi') is-invalid @enderror"
                               value="{{ old('tanggal_transaksi', date('Y-m-d')) }}"
                               required>

                        @error('tanggal_transaksi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Jumlah Dipenuhi <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="jumlah_dipenuhi"
                               min="1"
                               max="{{ min($stokTersedia, $permintaan->sisa_permintaan) }}"
                               class="form-control @error('jumlah_dipenuhi') is-invalid @enderror"
                               value="{{ old('jumlah_dipenuhi') }}"
                               placeholder="Maksimal {{ min($stokTersedia, $permintaan->sisa_permintaan) }}"
                               required>

                        @error('jumlah_dipenuhi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Maksimal pemenuhan:
                            {{ number_format(min($stokTersedia, $permintaan->sisa_permintaan), 0, ',', '.') }}
                            tabung.
                        </small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nomor Referensi
                        </label>

                        <input type="text"
                               name="referensi"
                               class="form-control @error('referensi') is-invalid @enderror"
                               value="{{ old('referensi', $permintaan->nomor_permintaan) }}"
                               placeholder="Nomor nota atau surat jalan">

                        @error('referensi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">
                            Keterangan
                        </label>

                        <textarea name="keterangan"
                                  rows="3"
                                  class="form-control @error('keterangan') is-invalid @enderror"
                                  placeholder="Catatan pemenuhan permintaan">{{ old('keterangan') }}</textarea>

                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-1"></i>
                    Saat disimpan, sistem otomatis membuat transaksi Barang Keluar
                    menggunakan nama dan kontak pelanggan pada permintaan ini.
                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('non-subsidi.permintaan.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit"
                            id="btnProsesPemenuhan"
                            class="btn btn-success"
                            {{ $stokTersedia < 1 ? 'disabled' : '' }}>
                        <i class="fas fa-check me-1"></i>
                        Proses Pemenuhan
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formPemenuhan');
    const button = document.getElementById('btnProsesPemenuhan');

    if (!form || !button) {
        return;
    }

    let isSubmitting = false;

    form.addEventListener('submit', function (event) {
        if (isSubmitting) {
            event.preventDefault();
            return;
        }

        if (!form.checkValidity()) {
            return;
        }

        isSubmitting = true;

        button.disabled = true;
        button.innerHTML =
            '<span class="spinner-border spinner-border-sm me-1"></span> Memproses...';
    });
});
</script>
@endsection
