
@extends('layouts.kai')

@section('title', 'Tambah Barang Masuk')
@section('page_title', 'Tambah Barang Masuk')

@section('content')
<div class="container-fluid">

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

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
            <h4 class="card-title mb-0">Form Penerimaan Barang</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('non-subsidi.barang-masuk.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="row">

                    {{-- Produk --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Produk LPG <span class="text-danger">*</span>
                        </label>

                        <select name="non_subsidi_produk_id"
                                class="form-select @error('non_subsidi_produk_id') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Produk --</option>

                            @foreach($produks as $produk)
                                <option value="{{ $produk->id }}"
                                    {{ old('non_subsidi_produk_id') == $produk->id ? 'selected' : '' }}>
                                    {{ $produk->nama_produk }}
                                </option>
                            @endforeach
                        </select>

                        @error('non_subsidi_produk_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tanggal --}}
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

                    {{-- Supplier --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nama Supplier <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="pihak_nama"
                               class="form-control @error('pihak_nama') is-invalid @enderror"
                               value="{{ old('pihak_nama') }}"
                               placeholder="Masukkan nama supplier"
                               required>

                        @error('pihak_nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kontak --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Kontak Supplier
                        </label>

                        <input type="text"
                               name="pihak_kontak"
                               class="form-control @error('pihak_kontak') is-invalid @enderror"
                               value="{{ old('pihak_kontak') }}"
                               placeholder="Nomor telepon supplier">

                        @error('pihak_kontak')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Referensi --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nomor Referensi / Surat Jalan
                        </label>

                        <input type="text"
                               name="referensi"
                               class="form-control @error('referensi') is-invalid @enderror"
                               value="{{ old('referensi') }}"
                               placeholder="Masukkan nomor surat jalan">

                        @error('referensi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jumlah --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Jumlah Tabung <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="jumlah"
                               min="1"
                               step="1"
                               class="form-control @error('jumlah') is-invalid @enderror"
                               value="{{ old('jumlah') }}"
                               placeholder="Contoh: 20"
                               required>

                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Keterangan --}}
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">
                            Keterangan
                        </label>

                        <textarea name="keterangan"
                                  rows="3"
                                  class="form-control @error('keterangan') is-invalid @enderror"
                                  placeholder="Catatan tambahan penerimaan barang">{{ old('keterangan') }}</textarea>

                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Dokumentasi --}}
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">
                            Dokumentasi Barang
                        </label>

                        <input type="file"
                               name="dokumentasi"
                               accept=".jpg,.jpeg,.png,.webp"
                               class="form-control @error('dokumentasi') is-invalid @enderror">

                        <small class="text-muted">
                            Format JPG, JPEG, PNG, WEBP. Maksimal 5 MB.
                        </small>

                        @error('dokumentasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('non-subsidi.barang-masuk.index') }}"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Simpan Transaksi
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
