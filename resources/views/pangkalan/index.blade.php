@extends('layouts.kai')

@section('content')

<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- FORM TAMBAH PANGKALAN --}}
    <div class="card mb-4">

        <div class="card-header">
            <h4 class="mb-0">Tambah Pangkalan Baru</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('master-data.pangkalan.store') }}"
                  method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Kode Pangkalan
                        </label>

                        <input type="text"
                               name="kode_pangkalan"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Nama Pangkalan
                        </label>

                        <input type="text"
                               name="nama_pangkalan"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Pemilik
                        </label>

                        <input type="text"
                               name="pemilik"
                               class="form-control"
                               required>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            No HP
                        </label>

                        <input type="text"
                               name="no_hp"
                               class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control">
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Kelurahan
                        </label>

                        <input type="text"
                               name="kelurahan"
                               class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Kecamatan
                        </label>

                        <input type="text"
                               name="kecamatan"
                               class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Kota
                        </label>

                        <input type="text"
                               name="kota"
                               class="form-control">
                    </div>

                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Alamat Lengkap
                    </label>

                    <textarea name="alamat"
                              rows="3"
                              class="form-control"></textarea>
                </div>

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Kuota LPG 3 Kg
                        </label>

                        <input type="number"
                               name="kuota_3kg"
                               class="form-control"
                               value="0">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Kuota LPG 5.5 Kg
                        </label>

                        <input type="number"
                               name="kuota_55kg"
                               class="form-control"
                               value="0">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Kuota LPG 12 Kg
                        </label>

                        <input type="number"
                               name="kuota_12kg"
                               class="form-control"
                               value="0">
                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Status
                    </label>

                    <select name="status"
                            class="form-control">

                        <option value="aktif">
                            Aktif
                        </option>

                        <option value="nonaktif">
                            Nonaktif
                        </option>

                    </select>

                </div>

                <button type="submit"
                        class="btn btn-success">

                    Simpan Data Pangkalan

                </button>

            </form>

        </div>

    </div>

    {{-- TABEL DATA --}}
    <div class="card">

        <div class="card-header">
            <h4 class="mb-0">Daftar Pangkalan</h4>
        </div>

        <div class="card-body">

            <div class="table-responsive">

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
    <tr>
        <th>Kode</th>
        <th>Nama Pangkalan</th>
        <th>Pemilik</th>
        <th>No HP</th>
        <th>Email</th>
        <th>Kelurahan</th>
        <th>Kecamatan</th>
        <th>Kota</th>
        <th>Alamat</th>
        <th>Kuota 3 Kg</th>
        <th>Kuota 5.5 Kg</th>
        <th>Kuota 12 Kg</th>
        <th>Status</th>
        <th width="180">Aksi</th>
    </tr>
</thead>

        <tbody>

            @forelse($pangkalans as $p)

                <tr>

    <td>{{ $p->kode_pangkalan }}</td>
    <td>{{ $p->nama_pangkalan }}</td>
    <td>{{ $p->pemilik }}</td>
    <td>{{ $p->no_hp }}</td>
    <td>{{ $p->email }}</td>
    <td>{{ $p->kelurahan }}</td>
    <td>{{ $p->kecamatan }}</td>
    <td>{{ $p->kota }}</td>
    <td>{{ $p->alamat }}</td>

    <td>{{ number_format($p->kuota_3kg ?? 0) }}</td>
    <td>{{ number_format($p->kuota_55kg ?? 0) }}</td>
    <td>{{ number_format($p->kuota_12kg ?? 0) }}</td>

    <td>
        @if($p->status == 'aktif')
            <span class="badge bg-success">
                Aktif
            </span>
        @else
            <span class="badge bg-danger">
                Nonaktif
            </span>
        @endif
    </td>

    <td>

        <button
            class="btn btn-warning btn-sm mb-1"
            data-bs-toggle="modal"
            data-bs-target="#editModal{{ $p->id }}">

            <i class="fas fa-edit"></i>
            Edit

        </button>

        <form action="{{ route('master-data.pangkalan.destroy', $p->id) }}"
              method="POST"
              class="d-inline">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin ingin menghapus data ini?')">

                <i class="fas fa-trash"></i>
                Hapus

            </button>

        </form>

    </td>

</tr>

            @empty

                <tr>
                    <td colspan="14" class="text-center">
                        Belum ada data pangkalan
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

            <div class="mt-3">
                {{ $pangkalans->links() }}
            </div>

        </div>

    </div>

</div>

@foreach($pangkalans as $p)

<div class="modal fade"
     id="editModal{{ $p->id }}"
     tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form action="{{ route('master-data.pangkalan.update', $p->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header">

                    <h5 class="modal-title">
                        Edit Data Pangkalan
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>Kode Pangkalan</label>
                            <input type="text"
                                   name="kode_pangkalan"
                                   class="form-control"
                                   value="{{ $p->kode_pangkalan }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Nama Pangkalan</label>
                            <input type="text"
                                   name="nama_pangkalan"
                                   class="form-control"
                                   value="{{ $p->nama_pangkalan }}">
                        </div>

                    </div>

                    <div class="mb-3">
                        <label>Pemilik</label>
                        <input type="text"
                               name="pemilik"
                               class="form-control"
                               value="{{ $p->pemilik }}">
                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>No HP</label>
                            <input type="text"
                                   name="no_hp"
                                   class="form-control"
                                   value="{{ $p->no_hp }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ $p->email }}">
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label>Kelurahan</label>
                            <input type="text"
                                   name="kelurahan"
                                   class="form-control"
                                   value="{{ $p->kelurahan }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Kecamatan</label>
                            <input type="text"
                                   name="kecamatan"
                                   class="form-control"
                                   value="{{ $p->kecamatan }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Kota</label>
                            <input type="text"
                                   name="kota"
                                   class="form-control"
                                   value="{{ $p->kota }}">
                        </div>

                    </div>

                    <div class="mb-3">
                        <label>Alamat</label>
                        <textarea name="alamat"
                                  class="form-control"
                                  rows="3">{{ $p->alamat }}</textarea>
                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label>Kuota 3 Kg</label>
                            <input type="number"
                                   name="kuota_3kg"
                                   class="form-control"
                                   value="{{ $p->kuota_3kg }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Kuota 5.5 Kg</label>
                            <input type="number"
                                   name="kuota_55kg"
                                   class="form-control"
                                   value="{{ $p->kuota_55kg }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Kuota 12 Kg</label>
                            <input type="number"
                                   name="kuota_12kg"
                                   class="form-control"
                                   value="{{ $p->kuota_12kg }}">
                        </div>

                    </div>

                    <div class="mb-3">

                        <label>Status</label>

                        <select name="status"
                                class="form-control">

                            <option value="aktif"
                                {{ $p->status == 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="nonaktif"
                                {{ $p->status == 'nonaktif' ? 'selected' : '' }}>
                                Nonaktif
                            </option>

                        </select>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button type="submit"
                            class="btn btn-primary">

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endforeach

@endsection