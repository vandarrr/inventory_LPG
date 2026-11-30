
@extends('layouts.kai')

@section('title', 'Edit Barang Keluar')
@section('page_title', 'Edit Barang Keluar')

@section('content')
<div class="container-fluid">

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-round mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nomor Transaksi</small>
                    <div class="fw-bold">{{ $transaksi->nomor_transaksi }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Sumber Transaksi</small>
                    <div>
                        @if($transaksi->permintaan)
                            <span class="badge bg-info">Pemenuhan Permintaan</span>
                        @else
                            <span class="badge bg-secondary">Manual / Belum Terhubung</span>
                        @endif
                    </div>
                </div>

                @if($transaksi->permintaan)
                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Nomor Permintaan</small>
                        <div class="fw-bold">
                            {{ $transaksi->permintaan->nomor_permintaan }}
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Jumlah Diminta</small>
                        <div class="fw-bold">
                            {{ number_format($transaksi->permintaan->jumlah_diminta, 0, ',', '.') }}
                            tabung
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Total Transaksi Pemenuhan Lain</small>
                        <div class="fw-bold">
                            {{ number_format(
                                $transaksi->permintaan->transaksis()
                                    ->where('jenis_transaksi', 'keluar')
                                    ->where('id', '!=', $transaksi->id)
                                    ->sum('jumlah'),
                                0,
                                ',',
                                '.'
                            ) }}
                            tabung
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Jumlah Maksimal Transaksi Ini</small>
                        <div class="fw-bold">
                            {{ number_format(
                                max(
                                    0,
                                    $transaksi->permintaan->jumlah_diminta -
                                    $transaksi->permintaan->transaksis()
                                        ->where('jenis_transaksi', 'keluar')
                                        ->where('id', '!=', $transaksi->id)
                                        ->sum('jumlah')
                                ),
                                0,
                                ',',
                                '.'
                            ) }}
                            tabung
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($transaksi->permintaan)
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-1"></i>
            Transaksi ini berasal dari pemenuhan permintaan pelanggan.
            Perubahan jumlah akan otomatis memperbarui jumlah terpenuhi
            dan status permintaan.
        </div>
    @endif

    @if($transaksi->permintaan && $jumlahTransaksiPermintaan > 1)
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-1"></i>
            Permintaan ini memiliki beberapa transaksi pemenuhan.
            Produk tidak dapat diganti agar seluruh transaksi tetap menggunakan
            produk yang sama.
        </div>
    @endif

    <div class="card card-round">
        <div class="card-header">
            <h4 class="card-title mb-0">Form Edit Barang Keluar</h4>
        </div>

        <div class="card-body">
            <form id="formEditBarangKeluar"
                  action="{{ route('non-subsidi.barang-keluar.update', $transaksi->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Produk LPG <span class="text-danger">*</span>
                        </label>

                        @if($transaksi->permintaan && $jumlahTransaksiPermintaan > 1)
                            <select class="form-select" disabled>
                                @foreach($produks as $produk)
                                    @if($produk->id == $transaksi->non_subsidi_produk_id)
                                        <option selected value="{{ $produk->id }}">
                                            {{ $produk->nama_produk }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>

                            <input type="hidden"
                                   name="non_subsidi_produk_id"
                                   value="{{ $transaksi->non_subsidi_produk_id }}">
                        @else
                            <select name="non_subsidi_produk_id"
                                    class="form-select @error('non_subsidi_produk_id') is-invalid @enderror"
                                    required>
                                @foreach($produks as $produk)
                                    <option value="{{ $produk->id }}"
                                        {{ old('non_subsidi_produk_id', $transaksi->non_subsidi_produk_id) == $produk->id ? 'selected' : '' }}>
                                        {{ $produk->nama_produk }}
                                        @if(!$produk->status)
                                            (Nonaktif)
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            @error('non_subsidi_produk_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nomor Transaksi
                        </label>
                        <input type="text"
                               class="form-control bg-light"
                               value="{{ $transaksi->nomor_transaksi }}"
                               readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Transaksi <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="tanggal_transaksi"
                               class="form-control @error('tanggal_transaksi') is-invalid @enderror"
                               value="{{ old('tanggal_transaksi', $transaksi->tanggal_transaksi->format('Y-m-d')) }}"
                               required>

                        @error('tanggal_transaksi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nama Pelanggan / Penerima <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="pihak_nama"
                               class="form-control @error('pihak_nama') is-invalid @enderror"
                               value="{{ old('pihak_nama', $transaksi->pihak_nama) }}"
                               required>

                        @error('pihak_nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Kontak Pelanggan / Penerima
                        </label>

                        <input type="text"
                               name="pihak_kontak"
                               class="form-control @error('pihak_kontak') is-invalid @enderror"
                               value="{{ old('pihak_kontak', $transaksi->pihak_kontak) }}">

                        @error('pihak_kontak')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nomor Referensi</label>

                        <input type="text"
                               name="referensi"
                               class="form-control @error('referensi') is-invalid @enderror"
                               value="{{ old('referensi', $transaksi->referensi) }}">

                        @error('referensi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Jumlah Tabung Keluar <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="jumlah"
                               min="1"
                               step="1"
                               class="form-control @error('jumlah') is-invalid @enderror"
                               value="{{ old('jumlah', $transaksi->jumlah) }}"
                               required>

                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if($transaksi->permintaan)
                            <small class="text-muted">
                                Jumlah akan disesuaikan dengan batas sisa permintaan
                                setelah memperhitungkan transaksi pemenuhan lainnya.
                            </small>
                        @endif
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>

                        <textarea name="keterangan"
                                  rows="3"
                                  class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $transaksi->keterangan) }}</textarea>

                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">
                            Dokumentasi Barang Keluar
                        </label>

                        @if($transaksi->dokumentasi)
                            @php
                                $urlDokumentasi = \Illuminate\Support\Facades\Storage::disk('public')->url($transaksi->dokumentasi);
                            @endphp

                            <div class="mb-3">
                                <p class="text-muted mb-2">Dokumentasi saat ini:</p>

                                <a href="{{ $urlDokumentasi }}"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    <img src="{{ $urlDokumentasi }}"
                                         alt="Dokumentasi lama"
                                         class="img-thumbnail"
                                         style="max-width:250px;max-height:200px;object-fit:contain;">
                                </a>
                            </div>
                        @else
                            <p class="text-muted">Belum ada dokumentasi.</p>
                        @endif

                        <input type="file"
                               name="dokumentasi"
                               id="dokumentasi"
                               accept=".jpg,.jpeg,.png,.webp"
                               class="form-control @error('dokumentasi') is-invalid @enderror">

                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti dokumentasi.
                            Format JPG, JPEG, PNG, WEBP. Maksimal 5 MB.
                        </small>

                        @error('dokumentasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="mt-3" id="previewContainer" style="display:none;">
                            <p class="fw-semibold mb-2">Pratinjau dokumentasi baru</p>
                            <img id="previewDokumentasi"
                                 src=""
                                 alt="Pratinjau dokumentasi baru"
                                 class="img-thumbnail"
                                 style="max-width:250px;max-height:200px;">
                        </div>
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('non-subsidi.barang-keluar.index') }}"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button type="submit"
                            id="btnUpdateBarangKeluar"
                            class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formEditBarangKeluar');
    const button = document.getElementById('btnUpdateBarangKeluar');
    const fileInput = document.getElementById('dokumentasi');
    const previewContainer = document.getElementById('previewContainer');
    const previewImage = document.getElementById('previewDokumentasi');

    let isSubmitting = false;

    fileInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            previewContainer.style.display = 'none';
            previewImage.src = '';
            return;
        }

        if (!file.type.startsWith('image/')) {
            previewContainer.style.display = 'none';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            previewImage.src = event.target.result;
            previewContainer.style.display = 'block';
        };

        reader.readAsDataURL(file);
    });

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
            '<span class="spinner-border spinner-border-sm me-1"></span> Memperbarui...';
    });
});
</script>
@endpush
