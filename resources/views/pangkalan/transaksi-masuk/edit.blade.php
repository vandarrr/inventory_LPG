
@extends('layouts.kai')

@section('title', 'Edit Transaksi Masuk')
@section('page_title', 'Edit Transaksi Masuk Pangkalan')

@section('content')

<div class="container-fluid px-0">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Edit Transaksi Masuk</h4>
            <p class="text-muted mb-0">
                Nomor Transaksi:
                <strong>{{ $transaksiPangkalan->nomor_transaksi }}</strong>
            </p>
        </div>

        <a href="{{ route('pangkalan.transaksi-masuk.show', $transaksiPangkalan) }}"
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali ke Detail
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pangkalan.transaksi-masuk.update', $transaksiPangkalan) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Informasi Transaksi</h4>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label for="tanggal_transaksi" class="form-label">
                                    Tanggal Transaksi <span class="text-danger">*</span>
                                </label>

                                <input type="date"
                                       name="tanggal_transaksi"
                                       id="tanggal_transaksi"
                                       value="{{ old('tanggal_transaksi', $transaksiPangkalan->tanggal_transaksi ? \Carbon\Carbon::parse($transaksiPangkalan->tanggal_transaksi)->format('Y-m-d') : '') }}"
                                       class="form-control @error('tanggal_transaksi') is-invalid @enderror"
                                       required>

                                @error('tanggal_transaksi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="jumlah" class="form-label">
                                    Jumlah LPG 3 Kg (Tabung) <span class="text-danger">*</span>
                                </label>

                                <input type="number"
                                       name="jumlah"
                                       id="jumlah"
                                       min="1"
                                       step="1"
                                       value="{{ old('jumlah', $transaksiPangkalan->jumlah) }}"
                                       class="form-control @error('jumlah') is-invalid @enderror"
                                       required>

                                @error('jumlah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="text-muted">
                                    Perubahan jumlah akan memengaruhi perhitungan stok.
                                </small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="supir" class="form-label">
                                    Nama Supir <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="supir"
                                       id="supir"
                                       maxlength="100"
                                       value="{{ old('supir', $transaksiPangkalan->supir) }}"
                                       class="form-control @error('supir') is-invalid @enderror"
                                       required>

                                @error('supir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="kontak" class="form-label">
                                    Kontak Supir <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="kontak"
                                       id="kontak"
                                       maxlength="30"
                                       value="{{ old('kontak', $transaksiPangkalan->kontak) }}"
                                       class="form-control @error('kontak') is-invalid @enderror"
                                       required>

                                @error('kontak')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label for="nomor_surat_jalan" class="form-label">
                                    Nomor Surat Jalan
                                </label>

                                <input type="text"
                                       name="nomor_surat_jalan"
                                       id="nomor_surat_jalan"
                                       maxlength="100"
                                       value="{{ old('nomor_surat_jalan', $transaksiPangkalan->nomor_surat_jalan) }}"
                                       class="form-control @error('nomor_surat_jalan') is-invalid @enderror">

                                @error('nomor_surat_jalan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label for="keterangan" class="form-label">
                                    Keterangan
                                </label>

                                <textarea name="keterangan"
                                          id="keterangan"
                                          rows="4"
                                          class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $transaksiPangkalan->keterangan) }}</textarea>

                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Dokumentasi Foto</h4>
                    </div>

                    <div class="card-body">

                        @if ($transaksiPangkalan->dokumentasi)
                            <p class="small text-muted">Foto saat ini:</p>

                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaksiPangkalan->dokumentasi) }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaksiPangkalan->dokumentasi) }}"
                                    alt="Dokumentasi transaksi saat ini"
                                    class="img-fluid rounded border mb-3"
                                    style="width:100%; max-height:260px; object-fit:contain;">
                            </a>
                        @else
                            <div class="text-center text-muted py-3">
                                <i class="fas fa-image fa-3x mb-2"></i>
                                <p>Belum ada dokumentasi.</p>
                            </div>
                        @endif

                        <label for="dokumentasi" class="form-label">
                            Ganti Foto (Opsional)
                        </label>

                        <input type="file"
                               name="dokumentasi"
                               id="dokumentasi"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                               class="form-control @error('dokumentasi') is-invalid @enderror">

                        @error('dokumentasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted d-block mt-2">
                            JPG, JPEG, PNG atau WEBP. Maksimal 5 MB.
                            Kosongkan jika ingin mempertahankan foto saat ini.
                        </small>

                        <div id="preview-container" class="d-none mt-3">
                            <p class="small fw-semibold">Preview foto baru:</p>
                            <img id="preview-image"
                                 src="#"
                                 alt="Preview foto baru"
                                 class="img-fluid rounded border"
                                 style="max-height:250px; width:100%; object-fit:contain;">
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="card">
            <div class="card-body d-flex flex-column flex-sm-row justify-content-end gap-2">
                <a href="{{ route('pangkalan.transaksi-masuk.show', $transaksiPangkalan) }}"
                   class="btn btn-outline-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary" id="btn-simpan">
                    <i class="fas fa-save me-1"></i>
                    Simpan Perubahan
                </button>
            </div>
        </div>

    </form>
</div>

@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('dokumentasi');
    const container = document.getElementById('preview-container');
    const image = document.getElementById('preview-image');
    const form = input.closest('form');
    const button = document.getElementById('btn-simpan');
    let previewUrl = null;

    input.addEventListener('change', function () {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        const file = this.files && this.files[0];

        if (!file) {
            container.classList.add('d-none');
            image.removeAttribute('src');
            return;
        }

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            this.value = '';
            container.classList.add('d-none');
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran foto maksimal 5 MB.');
            this.value = '';
            container.classList.add('d-none');
            return;
        }

        previewUrl = URL.createObjectURL(file);
        image.src = previewUrl;
        container.classList.remove('d-none');
    });

    form.addEventListener('submit', function () {
        button.disabled = true;
        button.innerHTML =
            '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';
    });
});
</script>
@endpush
