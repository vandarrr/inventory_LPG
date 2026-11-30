
@extends('layouts.kai')

@section('title', 'Edit Return Masuk')
@section('page_title', 'Edit Return Masuk')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold mb-2">Edit Return Masuk</h3>
        <p class="text-muted mb-0">
            Perbarui informasi transaksi Return Masuk.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Perubahan tidak dapat disimpan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card card-round">
        <div class="card-header">
            <h4 class="card-title mb-0">Informasi Transaksi</h4>
        </div>

        <form
            action="{{ route('return.transaksi-masuk.update', $transaksiReturn->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="alert alert-light border">
                    <div class="text-muted small">Nomor Transaksi</div>
                    <strong>{{ $transaksiReturn->nomor_transaksi }}</strong>
                    <div class="small text-muted mt-1">
                        Nomor transaksi tidak dapat diubah.
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                        <input
                            type="date"
                            name="tanggal_transaksi"
                            class="form-control @error('tanggal_transaksi') is-invalid @enderror"
                            value="{{ old('tanggal_transaksi', \Carbon\Carbon::parse($transaksiReturn->tanggal_transaksi)->format('Y-m-d')) }}"
                            required
                        >
                        @error('tanggal_transaksi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sumber</label>
                        <input type="text" class="form-control" value="Supir" disabled>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Supir <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            name="supir"
                            class="form-control @error('supir') is-invalid @enderror"
                            value="{{ old('supir', $transaksiReturn->supir) }}"
                            maxlength="100"
                            required
                        >
                        @error('supir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kontak <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            name="kontak"
                            class="form-control @error('kontak') is-invalid @enderror"
                            value="{{ old('kontak', $transaksiReturn->kontak) }}"
                            maxlength="30"
                            required
                        >
                        @error('kontak')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor Referensi</label>
                        <input
                            type="text"
                            name="nomor_referensi"
                            class="form-control @error('nomor_referensi') is-invalid @enderror"
                            value="{{ old('nomor_referensi', $transaksiReturn->nomor_referensi) }}"
                            maxlength="100"
                        >
                        @error('nomor_referensi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah LPG 3 Kg (tabung) <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            name="jumlah"
                            class="form-control @error('jumlah') is-invalid @enderror"
                            value="{{ old('jumlah', $transaksiReturn->jumlah) }}"
                            min="1"
                            step="1"
                            required
                        >
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea
                            name="keterangan"
                            class="form-control @error('keterangan') is-invalid @enderror"
                            rows="3"
                        >{{ old('keterangan', $transaksiReturn->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Dokumentasi Saat Ini</label>

                        @if ($transaksiReturn->dokumentasi)
                            <div class="mb-3">
                                <a
                                    href="{{ asset('storage/' . $transaksiReturn->dokumentasi) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <img
                                        src="{{ asset('storage/' . $transaksiReturn->dokumentasi) }}"
                                        alt="Dokumentasi Return Masuk"
                                        class="img-thumbnail"
                                        style="max-width: 250px; max-height: 200px;"
                                    >
                                </a>
                            </div>
                        @else
                            <p class="text-muted">Belum ada dokumentasi.</p>
                        @endif

                        <label class="form-label">Ganti Dokumentasi (opsional)</label>
                        <input
                            type="file"
                            name="dokumentasi"
                            class="form-control @error('dokumentasi') is-invalid @enderror"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        >
                        <small class="text-muted">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                            Kosongkan jika tidak ingin mengganti foto.
                        </small>
                        @error('dokumentasi')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end gap-2 flex-wrap">
                <a href="{{ route('return.transaksi-masuk.index', $transaksiReturn->id) }}"
                    class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-save me-1"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
