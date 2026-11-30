@extends('layouts.kai')

@section('title', 'Tambah Return Keluar')

@section('content')
<div class="container-fluid">

    <div class="page-header mb-4">
        <h3 class="fw-bold">Tambah Return Keluar</h3>
        <p class="text-muted">
            Catat penyaluran LPG Return ke pangkalan.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Form Transaksi Return Keluar</h4>
        </div>

        <div class="card-body">
            <div class="alert alert-info">
                <i class="fas fa-boxes me-2"></i>
                Stok Return tersedia:
                <strong>
                    {{ number_format($stokReturn ?? 0, 0, ',', '.') }} tabung
                </strong>
            </div>

            <form action="{{ route('return.transaksi-keluar.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label for="tanggal_transaksi" class="form-label">
                            Tanggal Transaksi <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="tanggal_transaksi"
                               id="tanggal_transaksi"
                               class="form-control"
                               value="{{ old('tanggal_transaksi', date('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="pangkalan_id" class="form-label">
                            Pangkalan Tujuan <span class="text-danger">*</span>
                        </label>

                        <select name="pangkalan_id"
                                id="pangkalan_id"
                                class="form-select"
                                required>
                            <option value="">-- Pilih Pangkalan --</option>

                            @foreach($pangkalan as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('pangkalan_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_pangkalan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="supir" class="form-label">
                            Nama Supir <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="supir"
                               id="supir"
                               class="form-control"
                               value="{{ old('supir') }}"
                               placeholder="Masukkan nama supir"
                               maxlength="255"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="kontak" class="form-label">
                            Kontak Supir <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="kontak"
                               id="kontak"
                               class="form-control"
                               value="{{ old('kontak') }}"
                               placeholder="Masukkan nomor kontak"
                               maxlength="30"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="nomor_referensi" class="form-label">
                            Nomor Referensi
                        </label>

                        <input type="text"
                               name="nomor_referensi"
                               id="nomor_referensi"
                               class="form-control"
                               value="{{ old('nomor_referensi') }}"
                               placeholder="Opsional"
                               maxlength="100">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="jumlah" class="form-label">
                            Jumlah Tabung <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="jumlah"
                               id="jumlah"
                               class="form-control"
                               value="{{ old('jumlah') }}"
                               min="1"
                               max="{{ max(0, (int) ($stokReturn ?? 0)) }}"
                               step="1"
                               required>

                        <small class="text-muted">
                            Maksimal sesuai Stok Return yang tersedia.
                        </small>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="keterangan" class="form-label">
                            Keterangan
                        </label>

                        <textarea name="keterangan"
                                  id="keterangan"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="dokumentasi" class="form-label">
                            Dokumentasi Foto
                        </label>

                        <input type="file"
                               name="dokumentasi"
                               id="dokumentasi"
                               class="form-control"
                               accept="image/*">

                        <small class="text-muted">
                            Unggah foto bukti penyaluran jika tersedia.
                        </small>
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('return.transaksi-keluar.index') }}"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button type="submit"
                            class="btn btn-danger"
                            {{ ($stokReturn ?? 0) < 1 ? 'disabled' : '' }}>
                        <i class="fas fa-save me-1"></i>
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
