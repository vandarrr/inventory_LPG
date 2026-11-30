
@extends('layouts.kai')

@section('title', 'Tambah Permintaan Pelanggan')
@section('page_title', 'Tambah Permintaan Pelanggan')

@section('content')
<div class="container-fluid">

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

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

    <div class="card card-round">
        <div class="card-header">
            <h4 class="card-title mb-0">Form Permintaan Pelanggan</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('non-subsidi.permintaan.store') }}"
                  method="POST">
                @csrf

                <div class="row">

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
                                    @selected(old('non_subsidi_produk_id') == $produk->id)>
                                    {{ $produk->nama_produk }}
                                </option>
                            @endforeach
                        </select>

                        @error('non_subsidi_produk_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Permintaan <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="tanggal_permintaan"
                               class="form-control @error('tanggal_permintaan') is-invalid @enderror"
                               value="{{ old('tanggal_permintaan', date('Y-m-d')) }}"
                               required>

                        @error('tanggal_permintaan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nama Pelanggan <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="nama_pelanggan"
                               class="form-control @error('nama_pelanggan') is-invalid @enderror"
                               value="{{ old('nama_pelanggan') }}"
                               placeholder="Masukkan nama pelanggan"
                               required>

                        @error('nama_pelanggan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Kontak Pelanggan
                        </label>

                        <input type="text"
                               name="kontak_pelanggan"
                               class="form-control @error('kontak_pelanggan') is-invalid @enderror"
                               value="{{ old('kontak_pelanggan') }}"
                               placeholder="Nomor telepon pelanggan">

                        @error('kontak_pelanggan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Jumlah Diminta <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="jumlah_diminta"
                               min="1"
                               step="1"
                               class="form-control @error('jumlah_diminta') is-invalid @enderror"
                               value="{{ old('jumlah_diminta') }}"
                               placeholder="Contoh: 10"
                               required>

                        @error('jumlah_diminta')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Masukkan jumlah dalam satuan tabung.
                        </small>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">
                            Keterangan
                        </label>

                        <textarea name="keterangan"
                                  rows="3"
                                  class="form-control @error('keterangan') is-invalid @enderror"
                                  placeholder="Catatan tambahan permintaan pelanggan">{{ old('keterangan') }}</textarea>

                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-1"></i>
                    Permintaan yang dicatat belum otomatis mengurangi stok.
                    Stok baru berkurang ketika admin memproses pemenuhan.
                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('non-subsidi.permintaan.index') }}"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Simpan Permintaan
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
