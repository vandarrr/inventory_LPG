
@extends('layouts.kai')

@section('title', 'Edit Pangkalan Keluar')
@section('page_title', 'Edit Pangkalan Keluar')

@section('content')

<div class="container-fluid pk-edit-page">

    {{-- HEADER --}}
    <div class="pk-edit-header">

        <div>
            <div class="pk-breadcrumb">
                <span>Pangkalan</span>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ route('pangkalan.transaksi-keluar.index') }}">
                    Transaksi Keluar
                </a>
                <i class="fas fa-chevron-right"></i>
                <span>Edit</span>
            </div>

            <h3 class="pk-page-title">Edit Transaksi Keluar</h3>

            <p class="pk-page-description">
                Perbarui informasi penyaluran stok LPG Pangkalan.
            </p>
        </div>

        <a href="{{ route('pangkalan.transaksi-keluar.show', $transaksiPangkalan->id) }}"
           class="pk-btn-back">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali ke Detail
        </a>

    </div>


    {{-- ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show pk-alert">
            <strong>
                <i class="fas fa-exclamation-circle me-2"></i>
                Perubahan belum dapat disimpan.
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif


    {{-- INFORMASI IDENTITAS TRANSAKSI --}}
    <div class="pk-identity-card">

        <div class="pk-identity-item">
            <div class="pk-identity-icon icon-blue">
                <i class="fas fa-file-invoice"></i>
            </div>

            <div>
                <span class="pk-label">Nomor Transaksi</span>
                <h5>{{ $transaksiPangkalan->nomor_transaksi }}</h5>
            </div>
        </div>

        <div class="pk-identity-item">
            <div class="pk-identity-icon icon-red">
                <i class="fas fa-truck-loading"></i>
            </div>

            <div>
                <span class="pk-label">Jenis Transaksi</span>
                <div>
                    <span class="pk-status">Pangkalan Keluar</span>
                </div>
            </div>
        </div>

    </div>


    {{-- INFORMASI STOK --}}
    <div class="pk-stock-card">

        <div class="pk-stock-left">

            <div class="pk-stock-icon">
                <i class="fas fa-boxes-stacked"></i>
            </div>

            <div>
                <span class="pk-stock-label">
                    Stok Pangkalan yang Dapat Digunakan
                </span>

                <div class="pk-stock-value">
                    {{ number_format($stokPangkalan, 0, ',', '.') }}
                    <small>Tabung</small>
                </div>
            </div>

        </div>

        <div class="pk-stock-note">
            <i class="fas fa-info-circle me-2"></i>
            Jumlah transaksi lama sudah diperhitungkan kembali.
        </div>

    </div>


    {{-- FORM --}}
    <div class="pk-form-card">

        <div class="pk-form-header">
            <div class="pk-form-heading-icon">
                <i class="fas fa-edit"></i>
            </div>

            <div>
                <h5>Form Edit Transaksi</h5>
                <p>Lengkapi informasi perubahan transaksi di bawah ini.</p>
            </div>
        </div>


        <form
            action="{{ route('pangkalan.transaksi-keluar.update', $transaksiPangkalan->id) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')


            <div class="pk-form-body">

                {{-- BAGIAN 1: INFORMASI TRANSAKSI --}}
                <div class="pk-section">

                    <div class="pk-section-heading">
                        <div class="pk-section-icon icon-blue">
                            <i class="fas fa-file-alt"></i>
                        </div>

                        <div>
                            <h6>Informasi Transaksi</h6>
                            <p>Tanggal dan tujuan penyaluran LPG.</p>
                        </div>
                    </div>

                    <div class="row g-3">

                        {{-- TANGGAL --}}
                        <div class="col-md-6">
                            <label for="tanggal_transaksi" class="pk-form-label">
                                Tanggal Transaksi
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="date"
                                id="tanggal_transaksi"
                                name="tanggal_transaksi"
                                class="form-control pk-input @error('tanggal_transaksi') is-invalid @enderror"
                                value="{{ old('tanggal_transaksi', $transaksiPangkalan->tanggal_transaksi ? \Carbon\Carbon::parse($transaksiPangkalan->tanggal_transaksi)->format('Y-m-d') : '') }}"
                                required>

                            @error('tanggal_transaksi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        {{-- PANGKALAN --}}
                        <div class="col-md-6">
                            <label for="pangkalan_id" class="pk-form-label">
                                Pangkalan Tujuan
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                id="pangkalan_id"
                                name="pangkalan_id"
                                class="form-select pk-input @error('pangkalan_id') is-invalid @enderror"
                                required>

                                <option value="">-- Pilih Pangkalan --</option>

                                @foreach($pangkalans as $itemPangkalan)
                                    <option
                                        value="{{ $itemPangkalan->id }}"
                                        {{ (string) old('pangkalan_id', $transaksiPangkalan->pangkalan_id) === (string) $itemPangkalan->id ? 'selected' : '' }}>

                                        {{ $itemPangkalan->nama_pangkalan }}
                                        ({{ $itemPangkalan->kode_pangkalan }})

                                    </option>
                                @endforeach

                            </select>

                            @error('pangkalan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                </div>


                {{-- BAGIAN 2: INFORMASI PENGIRIMAN --}}
                <div class="pk-section">

                    <div class="pk-section-heading">
                        <div class="pk-section-icon icon-orange">
                            <i class="fas fa-truck"></i>
                        </div>

                        <div>
                            <h6>Informasi Pengiriman</h6>
                            <p>Data supir dan dokumen pengiriman.</p>
                        </div>
                    </div>

                    <div class="row g-3">

                        {{-- SUPIR --}}
                        <div class="col-md-6">
                            <label for="supir" class="pk-form-label">
                                Nama Supir
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                id="supir"
                                name="supir"
                                class="form-control pk-input @error('supir') is-invalid @enderror"
                                value="{{ old('supir', $transaksiPangkalan->supir) }}"
                                placeholder="Masukkan nama supir"
                                maxlength="100"
                                required>

                            @error('supir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        {{-- KONTAK --}}
                        <div class="col-md-6">
                            <label for="kontak" class="pk-form-label">
                                Kontak Supir
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                id="kontak"
                                name="kontak"
                                class="form-control pk-input @error('kontak') is-invalid @enderror"
                                value="{{ old('kontak', $transaksiPangkalan->kontak) }}"
                                placeholder="Masukkan nomor kontak"
                                maxlength="30"
                                required>

                            @error('kontak')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        {{-- SURAT JALAN --}}
                        <div class="col-md-6">
                            <label for="nomor_surat_jalan" class="pk-form-label">
                                Nomor Surat Jalan
                            </label>

                            <input
                                type="text"
                                id="nomor_surat_jalan"
                                name="nomor_surat_jalan"
                                class="form-control pk-input @error('nomor_surat_jalan') is-invalid @enderror"
                                value="{{ old('nomor_surat_jalan', $transaksiPangkalan->nomor_surat_jalan) }}"
                                placeholder="Masukkan nomor surat jalan"
                                maxlength="100">

                            @error('nomor_surat_jalan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        {{-- JUMLAH --}}
                        <div class="col-md-6">
                            <label for="jumlah" class="pk-form-label">
                                Jumlah LPG (Tabung)
                                <span class="text-danger">*</span>
                            </label>

                            <div class="pk-quantity-wrapper">
                                <input
                                    type="number"
                                    id="jumlah"
                                    name="jumlah"
                                    class="form-control pk-input @error('jumlah') is-invalid @enderror"
                                    value="{{ old('jumlah', $transaksiPangkalan->jumlah) }}"
                                    min="1"
                                    max="{{ $stokPangkalan }}"
                                    step="1"
                                    required>

                                <span class="pk-quantity-unit">Tabung</span>
                            </div>

                            <small class="pk-help-text">
                                Maksimal jumlah yang dapat disimpan:
                                <strong>
                                    {{ number_format($stokPangkalan, 0, ',', '.') }}
                                    tabung
                                </strong>.
                            </small>

                            @error('jumlah')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                </div>


                {{-- BAGIAN 3: KETERANGAN --}}
                <div class="pk-section">

                    <div class="pk-section-heading">
                        <div class="pk-section-icon icon-gray">
                            <i class="fas fa-align-left"></i>
                        </div>

                        <div>
                            <h6>Keterangan Transaksi</h6>
                            <p>Tambahkan catatan jika diperlukan.</p>
                        </div>
                    </div>

                    <textarea
                        id="keterangan"
                        name="keterangan"
                        rows="4"
                        class="form-control pk-input"
                        placeholder="Masukkan keterangan transaksi">{{ old('keterangan', $transaksiPangkalan->keterangan) }}</textarea>

                </div>


                {{-- BAGIAN 4: DOKUMENTASI --}}
                <div class="pk-section">

                    <div class="pk-section-heading">
                        <div class="pk-section-icon icon-green">
                            <i class="fas fa-camera"></i>
                        </div>

                        <div>
                            <h6>Dokumentasi Transaksi</h6>
                            <p>Kelola foto bukti pengeluaran LPG.</p>
                        </div>
                    </div>


                    {{-- FOTO LAMA --}}
                    <div class="pk-document-current">

                        <label class="pk-form-label d-block">
                            Dokumentasi Saat Ini
                        </label>

                        @if($transaksiPangkalan->dokumentasi)

                            <a
                                href="{{ asset('storage/' . $transaksiPangkalan->dokumentasi) }}"
                                target="_blank"
                                rel="noopener noreferrer">

                                <img
                                    src="{{ asset('storage/' . $transaksiPangkalan->dokumentasi) }}"
                                    alt="Dokumentasi Pangkalan Keluar"
                                    class="pk-current-image">

                            </a>

                            <p class="pk-help-text mt-2">
                                Foto saat ini akan dipertahankan jika kamu tidak mengunggah foto pengganti.
                            </p>

                        @else

                            <div class="pk-no-document">
                                <i class="far fa-image"></i>
                                <span>Belum ada dokumentasi.</span>
                            </div>

                        @endif

                    </div>


                    {{-- FOTO BARU --}}
                    <div class="mt-4">

                        <label for="dokumentasi" class="pk-form-label">
                            Ganti Dokumentasi
                        </label>

                        <input
                            type="file"
                            id="dokumentasi"
                            name="dokumentasi"
                            class="form-control pk-input @error('dokumentasi') is-invalid @enderror"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                        <small class="pk-help-text">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                            Kosongkan jika tidak ingin mengganti foto.
                        </small>

                        @error('dokumentasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror


                        {{-- PREVIEW --}}
                        <div id="preview-container" class="pk-preview-container d-none">

                            <label class="pk-form-label d-block">
                                Pratinjau Foto Baru
                            </label>

                            <img
                                id="preview-dokumentasi"
                                src=""
                                alt="Pratinjau dokumentasi baru"
                                class="pk-current-image">

                        </div>

                    </div>

                </div>

            </div>


            {{-- FOOTER FORM --}}
            <div class="pk-form-footer">

                <a href="{{ route('pangkalan.transaksi-keluar.show', $transaksiPangkalan->id) }}"
                   class="pk-cancel-btn">
                    <i class="fas fa-times me-2"></i>
                    Batal
                </a>

                <button type="submit" class="pk-save-btn">
                    <i class="fas fa-save me-2"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>


{{-- STYLE --}}
<style>

    .pk-edit-page {
        padding-bottom: 30px;
    }

    .pk-edit-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .pk-breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 9px;
        color: #929baa;
        font-size: 12px;
    }

    .pk-breadcrumb a {
        color: #2463eb;
        text-decoration: none;
    }

    .pk-breadcrumb i {
        font-size: 9px;
    }

    .pk-page-title {
        color: #202938;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .pk-page-description {
        color: #929baa;
        font-size: 13px;
        margin: 0;
    }

    .pk-btn-back {
        display: inline-flex;
        align-items: center;
        padding: 10px 14px;
        border-radius: 8px;
        background: #edf0ff;
        color: #615bd6;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
    }

    .pk-btn-back:hover {
        background: #e1e5ff;
        color: #514bc1;
    }

    .pk-alert {
        border: none;
        border-radius: 10px;
    }

    .pk-identity-card,
    .pk-stock-card,
    .pk-form-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(25,42,70,.035);
        margin-bottom: 17px;
    }

    .pk-identity-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 20px;
        flex-wrap: wrap;
    }

    .pk-identity-item {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .pk-identity-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        border-radius: 10px;
        font-size: 18px;
    }

    .icon-blue {
        background: #edf3ff;
        color: #2463eb;
    }

    .icon-red {
        background: #fff0f0;
        color: #df4c4c;
    }

    .icon-orange {
        background: #fff5e5;
        color: #e99a24;
    }

    .icon-gray {
        background: #f1f4f9;
        color: #697386;
    }

    .icon-green {
        background: #eaf8f0;
        color: #299b62;
    }

    .pk-label {
        display: block;
        color: #929baa;
        font-size: 11px;
        margin-bottom: 4px;
    }

    .pk-identity-item h5 {
        color: #263449;
        font-size: 14px;
        font-weight: 700;
        margin: 0;
    }

    .pk-status {
        display: inline-block;
        padding: 5px 9px;
        background: #fff0f0;
        color: #d94a4a;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 700;
    }

    .pk-stock-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 20px;
        flex-wrap: wrap;
    }

    .pk-stock-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .pk-stock-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        border-radius: 11px;
        background: #edf3ff;
        color: #2463eb;
        font-size: 20px;
    }

    .pk-stock-label {
        color: #929baa;
        font-size: 11px;
    }

    .pk-stock-value {
        color: #2463eb;
        font-size: 25px;
        font-weight: 800;
        margin-top: 3px;
    }

    .pk-stock-value small {
        color: #8993a4;
        font-size: 12px;
        font-weight: 500;
    }

    .pk-stock-note {
        color: #8993a4;
        font-size: 11px;
    }

    .pk-form-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 19px 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .pk-form-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #edf3ff;
        color: #2463eb;
        font-size: 17px;
    }

    .pk-form-header h5 {
        color: #263449;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .pk-form-header p {
        color: #929baa;
        font-size: 11px;
        margin: 0;
    }

    .pk-form-body {
        padding: 23px;
    }

    .pk-section {
        margin-bottom: 28px;
    }

    .pk-section:last-child {
        margin-bottom: 0;
    }

    .pk-section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 15px;
        margin-bottom: 19px;
        border-bottom: 1px solid #f0f2f6;
    }

    .pk-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        border-radius: 9px;
        font-size: 15px;
    }

    .pk-section-heading h6 {
        color: #263449;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .pk-section-heading p {
        color: #929baa;
        font-size: 11px;
        margin: 0;
    }

    .pk-form-label {
        display: block;
        color: #455166;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .pk-input {
        min-height: 43px;
        border: 1px solid #e2e7ef;
        border-radius: 8px;
        color: #354258;
        font-size: 12px;
        box-shadow: none !important;
    }

    .pk-input:focus {
        border-color: #8eafff;
        box-shadow: 0 0 0 3px rgba(36,99,235,.08) !important;
    }

    textarea.pk-input {
        min-height: 110px;
        resize: vertical;
        padding: 12px;
    }

    .pk-help-text {
        display: block;
        color: #929baa;
        font-size: 10px;
        margin-top: 7px;
        line-height: 1.6;
    }

    .pk-quantity-wrapper {
        position: relative;
    }

    .pk-quantity-wrapper input {
        padding-right: 80px;
    }

    .pk-quantity-unit {
        position: absolute;
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #929baa;
        font-size: 11px;
        pointer-events: none;
    }

    .pk-current-image {
        display: block;
        max-width: 100%;
        width: auto;
        max-height: 260px;
        object-fit: contain;
        border: 1px solid #edf0f5;
        border-radius: 9px;
    }

    .pk-no-document {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 110px;
        border: 1px dashed #dce1e9;
        border-radius: 9px;
        background: #fafbfc;
        color: #929baa;
        font-size: 12px;
    }

    .pk-no-document i {
        font-size: 22px;
    }

    .pk-preview-container {
        margin-top: 18px;
        padding: 15px;
        background: #f8f9fc;
        border: 1px solid #edf0f5;
        border-radius: 9px;
    }

    .pk-form-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 17px 23px;
        border-top: 1px solid #edf0f5;
        background: #fcfcfd;
        border-radius: 0 0 12px 12px;
    }

    .pk-cancel-btn,
    .pk-save-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 8px;
        padding: 11px 17px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .pk-cancel-btn {
        background: #f0f2f6;
        color: #697386;
    }

    .pk-cancel-btn:hover {
        background: #e5e8ee;
        color: #455166;
    }

    .pk-save-btn {
        background: #2463eb;
        color: #fff;
        box-shadow: 0 3px 8px rgba(36,99,235,.16);
    }

    .pk-save-btn:hover {
        background: #174fc9;
        color: #fff;
        transform: translateY(-1px);
    }

    @media(max-width: 767px) {
        .pk-page-title {
            font-size: 19px;
        }

        .pk-edit-header {
            align-items: flex-start;
        }

        .pk-btn-back {
            width: 100%;
            justify-content: center;
        }

        .pk-form-body {
            padding: 17px;
        }

        .pk-form-footer {
            padding: 15px;
        }

        .pk-cancel-btn,
        .pk-save-btn {
            flex: 1;
        }

        .pk-stock-note {
            line-height: 1.6;
        }
    }

</style>


{{-- PREVIEW DOKUMENTASI --}}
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
