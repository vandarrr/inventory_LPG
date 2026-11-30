
@extends('layouts.kai')

@section('title', 'Tambah Barang Keluar')
@section('page_title', 'Tambah Barang Keluar')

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

    <div class="card card-round">
        <div class="card-header">
            <h4 class="card-title mb-0">Form Pengeluaran Barang</h4>
        </div>

        <div class="card-body">
            <form id="formBarangKeluar"
                  action="{{ route('non-subsidi.barang-keluar.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <input type="hidden"
                       name="submission_token"
                       value="{{ old('submission_token', $submissionToken) }}">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Produk LPG <span class="text-danger">*</span>
                        </label>

                        <select name="non_subsidi_produk_id"
                                id="produk_id"
                                class="form-select @error('non_subsidi_produk_id') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Produk --</option>

                            @foreach($produks as $produk)
                                @php
                                    $masuk = (int) ($produk->total_masuk ?? 0);
                                    $keluar = (int) ($produk->total_keluar ?? 0);
                                    $stok = $masuk - $keluar;
                                @endphp

                                <option value="{{ $produk->id }}"
                                        data-stok="{{ $stok }}"
                                        {{ old('non_subsidi_produk_id') == $produk->id ? 'selected' : '' }}>
                                    {{ $produk->nama_produk }}
                                    (Stok: {{ number_format($stok, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>

                        @error('non_subsidi_produk_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Stok Tersedia</label>
                        <div class="form-control bg-light fw-bold" id="stok_tersedia">
                            Pilih produk terlebih dahulu
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Transaksi <span class="text-danger">*</span>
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
                            Nama Pelanggan / Penerima <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="pihak_nama"
                               class="form-control @error('pihak_nama') is-invalid @enderror"
                               value="{{ old('pihak_nama') }}"
                               placeholder="Masukkan nama pelanggan atau penerima"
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
                               value="{{ old('pihak_kontak') }}"
                               placeholder="Nomor telepon">

                        @error('pihak_kontak')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nomor Referensi</label>

                        <input type="text"
                               name="referensi"
                               class="form-control @error('referensi') is-invalid @enderror"
                               value="{{ old('referensi') }}"
                               placeholder="Nomor nota atau surat jalan">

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
                               id="jumlah"
                               min="1"
                               step="1"
                               class="form-control @error('jumlah') is-invalid @enderror"
                               value="{{ old('jumlah') }}"
                               placeholder="Contoh: 5"
                               required>

                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Jumlah tidak boleh melebihi stok tersedia.
                        </small>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>

                        <textarea name="keterangan"
                                  rows="3"
                                  class="form-control @error('keterangan') is-invalid @enderror"
                                  placeholder="Catatan tambahan transaksi">{{ old('keterangan') }}</textarea>

                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">
                            Dokumentasi Barang Keluar
                        </label>

                        <input type="file"
                               name="dokumentasi"
                               id="dokumentasi"
                               accept=".jpg,.jpeg,.png,.webp"
                               class="form-control @error('dokumentasi') is-invalid @enderror">

                        <small class="text-muted">
                            Format JPG, JPEG, PNG, WEBP. Maksimal 5 MB.
                        </small>

                        @error('dokumentasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="mt-3" id="previewContainer" style="display:none;">
                            <p class="fw-semibold mb-2">Pratinjau dokumentasi</p>
                            <img id="previewDokumentasi"
                                 src=""
                                 alt="Pratinjau dokumentasi"
                                 class="img-thumbnail"
                                 style="max-width:250px; max-height:200px;">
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
                            id="btnSimpanBarangKeluar"
                            class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Simpan Transaksi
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
    const form = document.getElementById('formBarangKeluar');
    const button = document.getElementById('btnSimpanBarangKeluar');
    const produkSelect = document.getElementById('produk_id');
    const stokElement = document.getElementById('stok_tersedia');
    const jumlahInput = document.getElementById('jumlah');
    const fileInput = document.getElementById('dokumentasi');
    const previewContainer = document.getElementById('previewContainer');
    const previewImage = document.getElementById('previewDokumentasi');

    let isSubmitting = false;

    function updateStok() {
        const selected = produkSelect.options[produkSelect.selectedIndex];

        if (!selected || !selected.value) {
            stokElement.textContent = 'Pilih produk terlebih dahulu';
            stokElement.classList.remove('text-success', 'text-danger');
            jumlahInput.removeAttribute('max');
            return;
        }

        const stok = parseInt(selected.dataset.stok || '0', 10);

        stokElement.textContent = stok.toLocaleString('id-ID') + ' tabung';
        stokElement.classList.toggle('text-success', stok > 0);
        stokElement.classList.toggle('text-danger', stok <= 0);

        jumlahInput.max = stok;
    }

    produkSelect.addEventListener('change', updateStok);
    updateStok();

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
            '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';
    });
});
</script>
@endpush
