@extends('layouts.kai')

@section('page_title', $pageTitle)

@section('content')

<div class="card py-5">

    <div class="card-body">

        {{-- ================= FILTER ================= --}}
        <div class="row align-items-center">

            <div class="col-1">
                <x-per-page-option />
            </div>

            <div class="col-9">

                <x-filter-by-field
                    term="search"
                    placeholder="Cari Data..." />

            </div>

            <div class="col-1">

                <x-button-reset-filter
                    route="transaksi-retur.index" />

            </div>

            <div class="col-1 text-end">

    <button type="button"
            class="btn btn-outline-danger btn-sm"
            id="btn-clean-history">

        <i class="fas fa-trash-alt me-1"></i>

        Clean Data

    </button>

</div>

        </div>

        {{-- ================= TABLE ================= --}}
        <table class="table mt-5">

            <thead>

                <tr>
                    <th>No</th>
                    <th>Nomor Retur</th>
                    <th>Nomor Transaksi</th>
                    <th>Pengirim</th>
                    <th>Jumlah Barang</th>
                    <th>Total Harga</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($retur as $index => $item)

                <tr>

                    <td>
                        {{ $retur->firstItem() + $index }}
                    </td>

                    <td>

                        <a href="{{ route('transaksi-retur.show', $item->nomor_retur) }}"
                           class="text-primary">

                            {{ $item->nomor_retur }}

                        </a>

                    </td>

                    <td>
                        {{ $item->nomor_transaksi }}
                    </td>

                    <td>
                        {{ $item->transaksi->pengirim ?? '-' }}
                    </td>

                    <td>
                        {{ number_format($item->jumlah_barang) }} pcs
                    </td>

                    <td>
                        Rp. {{ number_format($item->jumlah_harga) }}
                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6"
                        class="text-center">

                        Tidak ada data retur

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        {{-- ================= PAGINATION ================= --}}
        <div class="mt-3">

            {{ $retur->links() }}

        </div>

    </div>

</div>

@endsection

{{-- ================= SCRIPT CLEAN ================= --}}
@push('script')

<script>

$(document).ready(function(){

    $("#btn-clean-history").on("click", function(){

        swal({

            title: "Konfirmasi Hapus Data",

            text: "Data retur lebih dari 2 hari akan dihapus permanen.",

            icon: "warning",

            buttons: ["Batal", "Ya, lanjutkan"],

            dangerMode: true,

        }).then((ok) => {

            if(ok){

                $.ajax({

                    url: "{{ route('transaksi-retur.clean') }}",

                    type: "DELETE",

                    data: {
                        _token: "{{ csrf_token() }}"
                    },

                    success: function(res){

                        swal(
                            "Berhasil",
                            res.message,
                            "success"
                        ).then(() => location.reload());

                    }

                });

            }

        });

    });

});

</script>

@endpush