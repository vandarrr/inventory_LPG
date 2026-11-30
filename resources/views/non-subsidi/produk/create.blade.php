
@extends('layouts.kai')

@section('title', 'Tambah Produk Non-Subsidi')
@section('page_title', 'Tambah Produk Non-Subsidi')

@section('content')
<div class="container-fluid">

    <div class="card card-round">
        <div class="card-header">
            <h4 class="card-title mb-0">Form Tambah Produk</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('non-subsidi.produk.store') }}"
                  method="POST">
                @csrf

                @include('non-subsidi.produk._form')

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('non-subsidi.produk.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
