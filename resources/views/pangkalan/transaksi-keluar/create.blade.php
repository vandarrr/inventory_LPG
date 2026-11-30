
@extends('layouts.kai')

@section('title', 'Tambah Transaksi Pangkalan Keluar')
@section('page_title', 'Tambah Transaksi Pangkalan Keluar')

@section('content')

<div class="container-fluid pk-create-page">

    {{-- HEADER --}}
    <div class="pk-create-header">

        <div>
            <div class="pk-breadcrumb">
                <span>Pangkalan</span>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ route('pangkalan.transaksi-keluar.index') }}">
                    Transaksi Keluar
                </a>
                <i class="fas fa-chevron-right"></i>
                <span>Tambah</span>
            </div>

            <h3 class="pk-page-title">
                
            </h3>

            <p class="pk-page-description">
                Catat penyaluran LPG 3 Kg dari stok Pangkalan.
            </p>
        </div>

        <a href="{{ route('pangkalan.transaksi-keluar.index') }}"
           class="pk-btn-back">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>

    </div>


    {{-- ERROR VALIDASI --}}
    @if($errors->any())

        <div class="alert alert-danger alert-dismissible fade show pk-alert">

            <strong>
                <i class="fas fa-exclamation-circle me-2"></i>
                Data belum dapat disimpan.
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


    {{-- INFORMASI STOK --}}
    <div class="pk-stock-card">

        <div class="pk-stock-left">

            <div class="pk-stock-icon">
                <i class="fas fa-boxes-stacked"></i>
            </div>

            <div>
                <span class="pk-stock-label">
                    Stok Pangkalan Saat Ini
                </span>

                <div class="pk-stock-value">
                    {{ number_format($stokPangkalan, 0, ',', '.') }}
                    <small>Tabung LPG 3 Kg</small>
                </div>

                <span class="pk-stock-description">
                    Stok yang tersedia untuk transaksi keluar.
                </span>
            </div>

        </div>

        <div class="pk-stock-indicator">
            <span class="pk-stock-dot"></span>
            Stok tersedia
        </div>

    </div>


    {{-- FORM TRANSAKSI --}}
    <div class="pk-form-card">

        <div class="pk-form-header">

            <div class="pk-form-heading-icon">
                <i class="fas fa-file-circle-plus"></i>
            </div>

            <div>
                <h5>Form Transaksi Keluar</h5>
                <p>
                    Lengkapi informasi penyaluran LPG ke pangkalan tujuan.
                </p>
            </div>

        </div>


        <form action="{{ route('pangkalan.transaksi-keluar.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="pk-form-body">


                {{-- BAGIAN 1: INFORMASI TRANSAKSI --}}
                <div class="pk-section">

                    <div class="pk-section-heading">

                        <div class="pk-section-icon icon-blue">
                            <i class="fas fa-file-alt"></i>
                        </div>

                        <div>
                            <h6>Informasi Transaksi</h6>
                            <p>
                                Tentukan tanggal dan pangkalan penerima LPG.
                            </p>
                        </div>

                    </div>


                    <div class="row g-3">

                        {{-- TANGGAL --}}
                        <div class="col-md-6">

                            <label for="tanggal_transaksi"
                                   class="pk-form-label">
                                Tanggal Transaksi
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="date"
                                id="tanggal_transaksi"
                                name="tanggal_transaksi"
                                class="form-control pk-input @error('tanggal_transaksi') is-invalid @enderror"
                                value="{{ old('tanggal_transaksi', date('Y-m-d')) }}"
                                required>

                            @error('tanggal_transaksi')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- PANGKALAN --}}
                        <div class="col-md-6">

                            <label for="pangkalan_id"
                                   class="pk-form-label">
                                Pangkalan Tujuan
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                id="pangkalan_id"
                                name="pangkalan_id"
                                class="form-select pk-input @error('pangkalan_id') is-invalid @enderror"
                                required>

                                <option value="">
                                    -- Pilih Pangkalan --
                                </option>

                                @foreach($pangkalans as $pangkalan)

                                    <option
                                        value="{{ $pangkalan->id }}"
                                        {{ (string) old('pangkalan_id') === (string) $pangkalan->id ? 'selected' : '' }}>

                                        {{ $pangkalan->nama_pangkalan }}
                                        ({{ $pangkalan->kode_pangkalan }})

                                    </option>

                                @endforeach

                            </select>

                            @error('pangkalan_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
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
                            <p>
                                Masukkan identitas supir dan detail pengiriman.
                            </p>
                        </div>

                    </div>


                    <div class="row g-3">

                        {{-- SUPIR --}}
                        <div class="col-md-6">

                            <label for="supir"
                                   class="pk-form-label">
                                Nama Supir
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                id="supir"
                                name="supir"
                                class="form-control pk-input @error('supir') is-invalid @enderror"
                                value="{{ old('supir') }}"
                                placeholder="Masukkan nama supir"
                                maxlength="100"
                                required>

                            @error('supir')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- KONTAK --}}
                        <div class="col-md-6">

                            <label for="kontak"
                                   class="pk-form-label">
                                Kontak Supir
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                id="kontak"
                                name="kontak"
                                class="form-control pk-input @error('kontak') is-invalid @enderror"
                                value="{{ old('kontak') }}"
                                placeholder="Contoh: 08123456789"
                                maxlength="30"
                                required>

                            @error('kontak')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- SURAT JALAN --}}
                        <div class="col-md-6">

                            <label for="nomor_surat_jalan"
                                   class="pk-form-label">
                                Nomor Surat Jalan
                            </label>

                            <input
                                type="text"
                                id="nomor_surat_jalan"
                                name="nomor_surat_jalan"
                                class="form-control pk-input @error('nomor_surat_jalan') is-invalid @enderror"
                                value="{{ old('nomor_surat_jalan') }}"
                                placeholder="Masukkan nomor surat jalan"
                                maxlength="100">

                            @error('nomor_surat_jalan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- JUMLAH --}}
                        <div class="col-md-6">

                            <label for="jumlah"
                                   class="pk-form-label">
                                Jumlah LPG 3 Kg
                                <span class="text-danger">*</span>
                            </label>

                            <div class="pk-quantity-wrapper">

                                <input
                                    type="number"
                                    id="jumlah"
                                    name="jumlah"
                                    class="form-control pk-input @error('jumlah') is-invalid @enderror"
                                    value="{{ old('jumlah') }}"
                                    min="1"
                                    max="{{ $stokPangkalan }}"
                                    step="1"
                                    required>

                                <span class="pk-quantity-unit">
                                    Tabung
                                </span>

                            </div>

                            <small class="pk-help-text">
                                Maksimal pengeluaran:
                                <strong>
                                    {{ number_format($stokPangkalan, 0, ',', '.') }}
                                    tabung
                                </strong>.
                            </small>

                            @error('jumlah')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div id="jumlah-error"
                                 class="pk-client-error d-none">
                            </div>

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
                            <p>
                                Tambahkan informasi tambahan jika diperlukan.
                            </p>
                        </div>

                    </div>

                    <textarea
                        id="keterangan"
                        name="keterangan"
                        rows="4"
                        class="form-control pk-input"
                        placeholder="Masukkan keterangan tambahan transaksi">{{ old('keterangan') }}</textarea>

                </div>


                {{-- BAGIAN 4: DOKUMENTASI --}}
                <div class="pk-section">

                    <div class="pk-section-heading">

                        <div class="pk-section-icon icon-green">
                            <i class="fas fa-camera"></i>
                        </div>

                        <div>
                            <h6>Dokumentasi Transaksi</h6>
                            <p>
                                Unggah foto sebagai bukti pengeluaran LPG.
                            </p>
                        </div>

                    </div>


                    <label for="dokumentasi"
                           class="pk-form-label">
                        Foto Dokumentasi
                    </label>

                    <input
                        type="file"
                        id="dokumentasi"
                        name="dokumentasi"
                        class="form-control pk-input @error('dokumentasi') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                    <small class="pk-help-text">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                    </small>

                    @error('dokumentasi')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror


                    {{-- PREVIEW --}}
                    <div id="preview-container"
                         class="pk-preview-container d-none">

                        <label class="pk-form-label">
                            Pratinjau Dokumentasi
                        </label>

                        <img
                            id="preview-dokumentasi"
                            src=""
                            alt="Preview Dokumentasi"
                            class="pk-preview-image">

                        <div class="pk-preview-caption">
                            <i class="fas fa-check-circle me-1"></i>
                            Foto siap diunggah.
                        </div>

                    </div>

                </div>

            </div>


            {{-- FOOTER FORM --}}
            <div class="pk-form-footer">

                <a href="{{ route('pangkalan.transaksi-keluar.index') }}"
                   class="pk-cancel-btn">
                    <i class="fas fa-times me-2"></i>
                    Batal
                </a>

                <button type="submit"
                        class="pk-save-btn"
                        id="submit-button">

                    <i class="fas fa-save me-2"></i>
                    Simpan Transaksi

                </button>

            </div>

        </form>

    </div>

</div>


{{-- STYLE --}}
<style>

    .pk-create-page {
        padding-bottom: 30px;
    }

    .pk-create-header {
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

    .pk-stock-card,
    .pk-form-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(25,42,70,.035);
        margin-bottom: 18px;
    }

    .pk-stock-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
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
        display: block;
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

    .pk-stock-description {
        display: block;
        color: #a0a8b5;
        font-size: 10px;
        margin-top: 3px;
    }

    .pk-stock-indicator {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 11px;
        background: #eaf8f0;
        color: #299b62;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
    }

    .pk-stock-dot {
        width: 7px;
        height: 7px;
        background: #299b62;
        border-radius: 50%;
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
        flex-shrink: 0;
    }

    .icon-blue {
        background: #edf3ff;
        color: #2463eb;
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

    .pk-preview-container {
        margin-top: 18px;
        padding: 15px;
        background: #f8f9fc;
        border: 1px solid #edf0f5;
        border-radius: 9px;
    }

    .pk-preview-image {
        display: block;
        max-width: 100%;
        width: auto;
        max-height: 260px;
        object-fit: contain;
        border: 1px solid #edf0f5;
        border-radius: 9px;
    }

    .pk-preview-caption {
        color: #299b62;
        font-size: 11px;
        margin-top: 9px;
    }

    .pk-client-error {
        color: #dc3545;
        font-size: 11px;
        margin-top: 7px;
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

        .pk-create-header {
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

        .pk-stock-indicator {
            width: 100%;
            justify-content: center;
        }

    }

</style>


{{-- JAVASCRIPT: PREVIEW DAN VALIDASI RINGAN --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.querySelector('.pk-form-card form');
    const input = document.getElementById('dokumentasi');
    const container = document.getElementById('preview-container');
    const preview = document.getElementById('preview-dokumentasi');
    const jumlah = document.getElementById('jumlah');
    const jumlahError = document.getElementById('jumlah-error');
    const submitButton = document.getElementById('submit-button');

    const maxStok = Number(@json($stokPangkalan));

    let previewUrl = null;

    // PREVIEW DOKUMENTASI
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


    // VALIDASI JUMLAH TERHADAP STOK
    function validateJumlah() {

        const value = Number(jumlah.value);

        if (jumlah.value === '') {
            jumlahError.classList.add('d-none');
            return true;
        }

        if (!Number.isInteger(value) || value < 1) {
            jumlahError.textContent = 'Jumlah LPG minimal 1 tabung.';
            jumlahError.classList.remove('d-none');
            return false;
        }

        if (value > maxStok) {
            jumlahError.textContent =
                'Jumlah melebihi stok tersedia (' + maxStok + ' tabung).';

            jumlahError.classList.remove('d-none');
            return false;
        }

        jumlahError.classList.add('d-none');
        return true;
    }

    jumlah.addEventListener('input', validateJumlah);

    form.addEventListener('submit', function (event) {

        if (!validateJumlah()) {
            event.preventDefault();
            jumlah.focus();
            return;
        }

        submitButton.disabled = true;
        submitButton.innerHTML =
            '<i class="fas fa-spinner fa-spin me-2"></i> Menyimpan...';

    });

});

</script>

@endsection
