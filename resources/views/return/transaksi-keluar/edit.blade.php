
@extends('layouts.kai')

@section('title', 'Edit Return Keluar')
@section('page_title', 'Edit Return Keluar')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="page-header mb-4">
        <h3 class="fw-bold mb-2">Edit Return Keluar</h3>
        <p class="text-muted mb-0">
            Perbarui informasi penyaluran LPG Return ke pangkalan.
        </p>
    </div>

    {{-- INFORMASI TRANSAKSI --}}
    <div class="card card-round mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3 mb-md-0">
                    <small class="text-muted d-block">Nomor Transaksi</small>
                    <h5 class="fw-bold mb-0">
                        {{ $transaksiReturn->nomor_transaksi }}
                    </h5>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Jenis Transaksi</small>
                    <span class="badge bg-danger mt-1">
                        Return Keluar
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show"
             role="alert">
            <strong>
                <i class="fas fa-exclamation-circle me-1"></i>
                Perubahan belum dapat disimpan.
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>
        </div>
    @endif

    {{-- FORM EDIT --}}
    <div class="card card-round">

        <div class="card-header">
            <h4 class="card-title mb-0">
                <i class="fas fa-edit me-2"></i>
                Form Edit Transaksi
            </h4>
        </div>

        <div class="card-body">

            <form
                action="{{ route('return.transaksi-keluar.update', $transaksiReturn->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- TANGGAL --}}
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_transaksi" class="form-label">
                            Tanggal Transaksi
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            id="tanggal_transaksi"
                            name="tanggal_transaksi"
                            class="form-control @error('tanggal_transaksi') is-invalid @enderror"
                            value="{{ old('tanggal_transaksi', $transaksiReturn->tanggal_transaksi ? \Carbon\Carbon::parse($transaksiReturn->tanggal_transaksi)->format('Y-m-d') : '') }}"
                            required>

                        @error('tanggal_transaksi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PANGKALAN TUJUAN --}}
                    <div class="col-md-6 mb-3">
                        <label for="pangkalan_id" class="form-label">
                            Pangkalan Tujuan
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            id="pangkalan_id"
                            name="pangkalan_id"
                            class="form-select @error('pangkalan_id') is-invalid @enderror"
                            required>

                            <option value="">-- Pilih Pangkalan --</option>

                            @foreach($pangkalan as $itemPangkalan)
                                <option
                                    value="{{ $itemPangkalan->id }}"
                                    {{ (string) old('pangkalan_id', $transaksiReturn->pangkalan_id) === (string) $itemPangkalan->id ? 'selected' : '' }}>

                                    {{ $itemPangkalan->nama_pangkalan }}
                                </option>
                            @endforeach

                        </select>

                        @error('pangkalan_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- NAMA SUPIR --}}
                    <div class="col-md-6 mb-3">
                        <label for="supir" class="form-label">
                            Nama Supir
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            id="supir"
                            name="supir"
                            class="form-control @error('supir') is-invalid @enderror"
                            value="{{ old('supir', $transaksiReturn->supir) }}"
                            placeholder="Masukkan nama supir"
                            maxlength="100"
                            required>

                        @error('supir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- KONTAK --}}
                    <div class="col-md-6 mb-3">
                        <label for="kontak" class="form-label">
                            Kontak Supir
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            id="kontak"
                            name="kontak"
                            class="form-control @error('kontak') is-invalid @enderror"
                            value="{{ old('kontak', $transaksiReturn->kontak) }}"
                            placeholder="Masukkan nomor kontak"
                            maxlength="30"
                            required>

                        @error('kontak')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- NOMOR REFERENSI --}}
                    <div class="col-md-6 mb-3">
                        <label for="nomor_referensi" class="form-label">
                            Nomor Referensi
                        </label>

                        <input
                            type="text"
                            id="nomor_referensi"
                            name="nomor_referensi"
                            class="form-control @error('nomor_referensi') is-invalid @enderror"
                            value="{{ old('nomor_referensi', $transaksiReturn->nomor_referensi) }}"
                            placeholder="Masukkan nomor referensi">

                        @error('nomor_referensi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- JUMLAH LPG --}}
                    <div class="col-md-6 mb-3">
                        <label for="jumlah" class="form-label">
                            Jumlah LPG 3 Kg (Tabung)
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="number"
                            id="jumlah"
                            name="jumlah"
                            class="form-control @error('jumlah') is-invalid @enderror"
                            value="{{ old('jumlah', $transaksiReturn->jumlah) }}"
                            min="1"
                            step="1"
                            required>

                        <small class="text-muted">
                            Jumlah akhir akan divalidasi berdasarkan stok
                            Return yang tersedia saat disimpan.
                        </small>

                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- KETERANGAN --}}
                    <div class="col-12 mb-3">
                        <label for="keterangan" class="form-label">
                            Keterangan
                        </label>

                        <textarea
                            id="keterangan"
                            name="keterangan"
                            rows="4"
                            class="form-control @error('keterangan') is-invalid @enderror"
                            placeholder="Masukkan keterangan transaksi">{{ old('keterangan', $transaksiReturn->keterangan) }}</textarea>

                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- DOKUMENTASI LAMA --}}
                    <div class="col-12 mb-3">
                        <label class="form-label d-block">
                            Dokumentasi Saat Ini
                        </label>

                        @if($transaksiReturn->dokumentasi)
                            <a
                                href="{{ asset('storage/' . $transaksiReturn->dokumentasi) }}"
                                target="_blank"
                                rel="noopener noreferrer">

                                <img
                                    src="{{ asset('storage/' . $transaksiReturn->dokumentasi) }}"
                                    alt="Dokumentasi Return Keluar"
                                    class="img-fluid rounded border current-documentation">
                            </a>

                            <p class="text-muted small mt-2 mb-0">
                                Foto saat ini akan dipertahankan jika kamu
                                tidak mengunggah foto pengganti.
                            </p>
                        @else
                            <div class="text-muted">
                                <i class="fas fa-image me-1"></i>
                                Belum ada dokumentasi.
                            </div>
                        @endif
                    </div>

                    {{-- DOKUMENTASI BARU --}}
                    <div class="col-12 mb-4">
                        <label for="dokumentasi" class="form-label">
                            Ganti Dokumentasi
                        </label>

                        <input
                            type="file"
                            id="dokumentasi"
                            name="dokumentasi"
                            class="form-control @error('dokumentasi') is-invalid @enderror"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                        <small class="text-muted">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                            Kosongkan jika tidak ingin mengganti foto.
                        </small>

                        @error('dokumentasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div id="preview-container" class="mt-3 d-none">
                            <p class="small text-muted mb-2">
                                Pratinjau foto baru:
                            </p>
                            <img
                                id="preview-dokumentasi"
                                src=""
                                alt="Pratinjau dokumentasi baru"
                                class="img-fluid rounded border current-documentation">
                        </div>
                    </div>

                </div>

                <hr>

                {{-- TOMBOL --}}
                <div class="d-flex justify-content-between flex-wrap gap-2">

                    <a href="{{ route('return.transaksi-keluar.show', $transaksiReturn->id) }}"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>
        </div>
    </div>

</div>

<style>
    .current-documentation {
        max-width: 350px;
        max-height: 250px;
        object-fit: contain;
    }

    @media (max-width: 576px) {
        .current-documentation {
            max-width: 100%;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('dokumentasi');
    const container = document.getElementById('preview-container');
    const preview = document.getElementById('preview-dokumentasi');

    let previewUrl = null;

    input.addEventListener('change', function () {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        const file = this.files && this.files[0];

        if (!file) {
            container.classList.add('d-none');
            preview.removeAttribute('src');
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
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
        preview.src = previewUrl;
        container.classList.remove('d-none');
    });
});
</script>
@endsection
