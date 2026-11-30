@extends('layouts.kai')

@section('page_title', 'Tambah Return Masuk')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="mb-1 fw-bold">
                
            </h4>

            <p class="text-muted mb-0">
                Tambahkan LPG 3 Kg ke Stok Return
            </p>

        </div>

        <a href="{{ route('return.transaksi-masuk.index') }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left me-1"></i>

            Kembali

        </a>

    </div>


    {{-- INFO STOK --}}
    <div class="alert alert-success d-flex align-items-center mb-4">

        <i class="fas fa-boxes fa-lg me-3"></i>

        <div>

            <strong>
                Stok Return Saat Ini
            </strong>

            <br>

            <span class="fs-5">

                {{ number_format($stokReturn) }}

                tabung LPG 3 Kg

            </span>

        </div>

    </div>


    {{-- FORM --}}
    <div class="card">

        <div class="card-header">

            <h5 class="mb-0">
                Form Return Masuk
            </h5>

        </div>

        <div class="card-body">

            <form action="{{ route(
                'return.transaksi-masuk.store'
            ) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf


                {{-- TANGGAL --}}
                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Tanggal Transaksi

                            <span class="text-danger">
                                *
                            </span>

                        </label>

                        <input type="date"
                               name="tanggal_transaksi"
                               class="form-control"
                               value="{{ old(
                                   'tanggal_transaksi',
                                   date('Y-m-d')
                               ) }}"
                               required>

                    </div>


                    {{-- SUPIR --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Nama Supir

                            <span class="text-danger">
                                *
                            </span>

                        </label>

                        <input type="text"
                               name="supir"
                               class="form-control"
                               value="{{ old('supir') }}"
                               placeholder="Masukkan nama supir"
                               required>

                    </div>

                </div>


                {{-- KONTAK + REFERENSI --}}
                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Kontak Supir

                            <span class="text-danger">
                                *
                            </span>

                        </label>

                        <input type="text"
                               name="kontak"
                               class="form-control"
                               value="{{ old('kontak') }}"
                               placeholder="Contoh: 08123456789"
                               required>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            No. Referensi
                        </label>

                        <input type="text"
                               name="nomor_referensi"
                               class="form-control"
                               value="{{ old('nomor_referensi') }}"
                               placeholder="Nomor referensi return">

                    </div>

                </div>


                {{-- JUMLAH --}}
                <div class="mb-3">

                    <label class="form-label">

                        Jumlah LPG 3 Kg

                        <span class="text-danger">
                            *
                        </span>

                    </label>

                    <div class="input-group">

                        <input type="number"
                               name="jumlah"
                               class="form-control"
                               value="{{ old('jumlah') }}"
                               min="1"
                               required>

                        <span class="input-group-text">
                            Tabung
                        </span>

                    </div>

                    <small class="text-muted">
                        Jumlah LPG yang masuk ke Stok Return.
                    </small>

                </div>


                {{-- KETERANGAN --}}
                <div class="mb-3">

                    <label class="form-label">
                        Keterangan
                    </label>

                    <textarea name="keterangan"
                              class="form-control"
                              rows="4"
                              placeholder="Contoh: Return dari pengiriman hari ini">{{ old('keterangan') }}</textarea>

                </div>


                {{-- DOKUMENTASI --}}
                <div class="mb-4">

                    <label class="form-label">
                        Dokumentasi
                    </label>

                    <input type="file"
                           name="dokumentasi"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">

                        Format JPG, JPEG, PNG, WEBP.
                        Maksimal 5 MB.

                    </small>

                </div>


                {{-- BUTTON --}}
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route(
                        'return.transaksi-masuk.index'
                    ) }}"
                       class="btn btn-secondary">

                        Batal

                    </a>

                    <button type="submit"
                            class="btn btn-success">

                        <i class="fas fa-save me-1"></i>

                        Simpan Return

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection