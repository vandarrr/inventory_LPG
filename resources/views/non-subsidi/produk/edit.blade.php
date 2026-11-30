
@extends('layouts.kai')

@section('title', 'Edit Produk Non-Subsidi')
@section('page_title', 'Edit Produk Non-Subsidi')

@section('content')
<div class="container-fluid">

    <div class="card card-round">
        <div class="card-header">
            <h4 class="card-title mb-0">Form Edit Produk</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('non-subsidi.produk.update', $produk->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                @include('non-subsidi.produk._form')

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('non-subsidi.produk.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Perbarui Produk
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
