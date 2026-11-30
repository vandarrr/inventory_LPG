
@extends('layouts.kai')

@section('title', 'Tambah Transaksi Masuk')
@section('page_title', 'Tambah Transaksi Masuk Pangkalan')

@section('content')

<div class="container-fluid px-0">

    {{-- Informasi halaman --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Form Transaksi Masuk</h4>
            <p class="text-muted mb-0">
                Catat penerimaan LPG dari Pertamina ke stok Pangkalan.
            </p>
        </div>

        <a href="{{ route('pangkalan.transaksi-masuk.index') }}"
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Pesan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="fw-semibold mb-2">
                <i class="fas fa-exclamation-circle me-1"></i>
                Periksa kembali data berikut:
            </div>

            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('pangkalan.transaksi-masuk.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="row">

            {{-- Form utama --}}
            <div class="col-lg-8">

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-1">
                            <i class="fas fa-clipboard-list me-2 text-primary"></i>
                            Informasi Transaksi
                        </h4>
                        <p class="text-muted small mb-0">
                            Lengkapi data penerimaan LPG dengan benar.
                        </p>
                    </div>

                    <div class="card-body">

                        <div class="row">

                            {{-- Tanggal --}}
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_transaksi" class="form-label fw-semibold">
                                    Tanggal Transaksi <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="date"
                                    name="tanggal_transaksi"
                                    id="tanggal_transaksi"
                                    value="{{ old('tanggal_transaksi', now()->format('Y-m-d')) }}"
                                    class="form-control @error('tanggal_transaksi') is-invalid @enderror"
                                    required
                                >

                                @error('tanggal_transaksi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Jumlah --}}
                            <div class="col-md-6 mb-3">
                                <label for="jumlah" class="form-label fw-semibold">
                                    Jumlah LPG 3 Kg (Tabung) <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="jumlah"
                                    id="jumlah"
                                    value="{{ old('jumlah') }}"
                                    min="1"
                                    step="1"
                                    placeholder="Contoh: 2800"
                                    class="form-control @error('jumlah') is-invalid @enderror"
                                    required
                                >

                                @error('jumlah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="text-muted">
                                    Masukkan jumlah tabung yang benar-benar diterima.
                                </small>
                            </div>

                            <div class="col-12">
                                <hr class="my-3">
                                <h5 class="fw-semibold mb-3">Informasi Supir</h5>
                            </div>

                            {{-- Supir --}}
                            <div class="col-md-6 mb-3">
                                <label for="supir" class="form-label fw-semibold">
                                    Nama Supir <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="supir"
                                    id="supir"
                                    value="{{ old('supir') }}"
                                    maxlength="100"
                                    placeholder="Masukkan nama supir"
                                    class="form-control @error('supir') is-invalid @enderror"
                                    required
                                >

                                @error('supir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Kontak --}}
                            <div class="col-md-6 mb-3">
                                <label for="kontak" class="form-label fw-semibold">
                                    Kontak Supir <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="kontak"
                                    id="kontak"
                                    value="{{ old('kontak') }}"
                                    maxlength="30"
                                    placeholder="Contoh: 08xxxxxxxxxx"
                                    class="form-control @error('kontak') is-invalid @enderror"
                                    required
                                >

                                @error('kontak')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Surat jalan --}}
                            <div class="col-12 mb-3">
                                <label for="nomor_surat_jalan" class="form-label fw-semibold">
                                    Nomor Surat Jalan
                                </label>

                                <input
                                    type="text"
                                    name="nomor_surat_jalan"
                                    id="nomor_surat_jalan"
                                    value="{{ old('nomor_surat_jalan') }}"
                                    maxlength="100"
                                    placeholder="Masukkan nomor surat jalan jika tersedia"
                                    class="form-control @error('nomor_surat_jalan') is-invalid @enderror"
                                >

                                @error('nomor_surat_jalan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Keterangan --}}
                            <div class="col-12 mb-3">
                                <label for="keterangan" class="form-label fw-semibold">
                                    Keterangan
                                </label>

                                <textarea
                                    name="keterangan"
                                    id="keterangan"
                                    rows="4"
                                    placeholder="Tambahkan catatan penerimaan LPG jika diperlukan..."
                                    class="form-control @error('keterangan') is-invalid @enderror"
                                >{{ old('keterangan') }}</textarea>

                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            {{-- Dokumentasi dan informasi --}}
            <div class="col-lg-4">

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-1">
                            <i class="fas fa-camera me-2 text-primary"></i>
                            Dokumentasi
                        </h4>
                        <p class="text-muted small mb-0">
                            Foto bukti penerimaan LPG.
                        </p>
                    </div>

                    <div class="card-body">

                        <label for="dokumentasi" class="form-label fw-semibold">
                            Upload Foto
                        </label>

                        <input
                            type="file"
                            name="dokumentasi"
                            id="dokumentasi"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="form-control @error('dokumentasi') is-invalid @enderror"
                        >

                        @error('dokumentasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted d-block mt-2">
                            Format JPG, JPEG, PNG atau WEBP. Maksimal 5 MB.
                        </small>

                        <div id="preview-container" class="mt-3 d-none">
                            <p class="small fw-semibold mb-2">Preview Foto</p>
                            <img
                                id="preview-image"
                                src="#"
                                alt="Preview dokumentasi transaksi"
                                class="img-fluid rounded border"
                                style="max-height: 250px; width: 100%; object-fit: contain;"
                            >

                            <button type="button"
                                    id="hapus-preview"
                                    class="btn btn-sm btn-outline-danger mt-2">
                                <i class="fas fa-times me-1"></i>
                                Hapus Foto
                            </button>
                        </div>

                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h5 class="fw-semibold mb-3">
                            <i class="fas fa-info-circle text-primary me-1"></i>
                            Informasi
                        </h5>

                        <ul class="text-muted small ps-3 mb-0">
                            <li class="mb-2">
                                Transaksi ini menambah stok Pangkalan.
                            </li>
                            <li class="mb-2">
                                Jumlah wajib berupa bilangan bulat minimal satu tabung.
                            </li>
                            <li class="mb-2">
                                Nama supir dan kontak harus diisi.
                            </li>
                            <li>
                                Dokumentasi foto bersifat opsional.
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>

        {{-- Tombol aksi --}}
        <div class="card">
            <div class="card-body d-flex flex-column flex-sm-row justify-content-end gap-2">

                <a href="{{ route('pangkalan.transaksi-masuk.index') }}"
                   class="btn btn-outline-secondary">
                    <i class="fas fa-times me-1"></i>
                    Batal
                </a>

                <button type="submit" class="btn btn-primary" id="btn-simpan">
                    <i class="fas fa-save me-1"></i>
                    Simpan Transaksi
                </button>

            </div>
        </div>

    </form>
</div>

@endsection

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputFoto = document.getElementById('dokumentasi');
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('preview-image');
        const tombolHapus = document.getElementById('hapus-preview');
        const form = inputFoto.closest('form');
        const tombolSimpan = document.getElementById('btn-simpan');

        let urlPreview = null;

        inputFoto.addEventListener('change', function () {
            const file = this.files && this.files[0];

            if (urlPreview) {
                URL.revokeObjectURL(urlPreview);
                urlPreview = null;
            }

            if (!file) {
                previewContainer.classList.add('d-none');
                previewImage.removeAttribute('src');
                return;
            }

            const tipeDiizinkan = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!tipeDiizinkan.includes(file.type)) {
                alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                this.value = '';
                previewContainer.classList.add('d-none');
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran foto maksimal 5 MB.');
                this.value = '';
                previewContainer.classList.add('d-none');
                return;
            }

            urlPreview = URL.createObjectURL(file);
            previewImage.src = urlPreview;
            previewContainer.classList.remove('d-none');
        });

        tombolHapus.addEventListener('click', function () {
            inputFoto.value = '';
            previewContainer.classList.add('d-none');
            previewImage.removeAttribute('src');

            if (urlPreview) {
                URL.revokeObjectURL(urlPreview);
                urlPreview = null;
            }
        });

        form.addEventListener('submit', function () {
            tombolSimpan.disabled = true;
            tombolSimpan.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...';
        });
    });
</script>
@endpush
