
@extends('layouts.kai')

@section('title', 'Permintaan Pelanggan')
@section('page_title', 'Permintaan Pelanggan')

@section('content')
<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Permintaan Pelanggan</h4>
            <p class="text-muted mb-0">
                Kelola permintaan LPG Non-Subsidi dari pelanggan.
            </p>
        </div>

        <a href="{{ route('non-subsidi.permintaan.create') }}"
           class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Tambah Permintaan
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Permintaan</p>
                    <h3 class="fw-bold">
                        {{ number_format($totalPermintaan, 0, ',', '.') }}
                    </h3>
                    <i class="fas fa-clipboard-list text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Tabung Diminta</p>
                    <h3 class="fw-bold">
                        {{ number_format($totalDiminta, 0, ',', '.') }}
                    </h3>
                    <i class="fas fa-boxes text-info"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <p class="text-muted mb-1">Sisa Permintaan</p>
                    <h3 class="fw-bold text-warning">
                        {{ number_format($totalSisa, 0, ',', '.') }}
                    </h3>
                    <i class="fas fa-hourglass-half text-warning"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card card-round mb-4">
        <div class="card-header">
            <h4 class="card-title mb-0">Filter Permintaan</h4>
        </div>

        <div class="card-body">
            <form method="GET"
                  action="{{ route('non-subsidi.permintaan.index') }}">

                <div class="row align-items-end">

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date"
                               name="tanggal_mulai"
                               class="form-control"
                               value="{{ request('tanggal_mulai') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date"
                               name="tanggal_akhir"
                               class="form-control"
                               value="{{ request('tanggal_akhir') }}">
                    </div>

                    <div class="col-md-2 mb-3">
                        <label class="form-label">Produk</label>
                        <select name="produk_id" class="form-select">
                            <option value="">Semua</option>

                            @foreach($produks as $produk)
                                <option value="{{ $produk->id }}"
                                    {{ request('produk_id') == $produk->id ? 'selected' : '' }}>
                                    {{ $produk->ukuran_kg }} Kg
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
                            <option value="sebagian" @selected(request('status') === 'sebagian')>Sebagian</option>
                            <option value="terpenuhi" @selected(request('status') === 'terpenuhi')>Terpenuhi</option>
                            <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
                        </select>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label class="form-label">Pencarian</label>
                        <input type="text"
                               name="keyword"
                               class="form-control"
                               value="{{ request('keyword') }}"
                               placeholder="Nama / nomor">
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-1"></i>
                            Terapkan
                        </button>

                        <a href="{{ route('non-subsidi.permintaan.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card card-round">
        <div class="card-header">
            <h4 class="card-title mb-0">Daftar Permintaan</h4>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nomor Permintaan</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Produk</th>
                            <th class="text-end">Diminta</th>
                            <th class="text-end">Terpenuhi</th>
                            <th class="text-end">Sisa</th>
                            <th>Status</th>
                            <th width="170">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($permintaans as $index => $item)
                            @php
                                $sisa = $item->sisa_permintaan;

                                $statusClass = [
                                    'menunggu' => 'warning',
                                    'sebagian' => 'info',
                                    'terpenuhi' => 'success',
                                    'dibatalkan' => 'secondary',
                                ][$item->status] ?? 'secondary';
                            @endphp

                            <tr>
                                <td>{{ $permintaans->firstItem() + $index }}</td>

                                <td class="fw-semibold">
                                    {{ $item->nomor_permintaan }}
                                </td>

                                <td>
                                    {{ $item->tanggal_permintaan->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $item->nama_pelanggan }}

                                    @if($item->kontak_pelanggan)
                                        <br>
                                        <small class="text-muted">
                                            {{ $item->kontak_pelanggan }}
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    {{ $item->produk->nama_produk ?? '-' }}
                                </td>

                                <td class="text-end">
                                    {{ number_format($item->jumlah_diminta, 0, ',', '.') }}
                                </td>

                                <td class="text-end text-success fw-semibold">
                                    {{ number_format($item->jumlah_terpenuhi, 0, ',', '.') }}
                                </td>

                                <td class="text-end fw-bold">
                                    {{ number_format($sisa, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>

                                <td>
                                    @if(in_array($item->status, ['menunggu', 'sebagian']))
                                        <a href="{{ route('non-subsidi.permintaan.fulfill-form', $item->id) }}"
                                           class="btn btn-sm btn-success mb-1">
                                            <i class="fas fa-check me-1"></i>
                                            Penuhi
                                        </a>

                                        @if($item->jumlah_terpenuhi == 0)
                                            <form action="{{ route('non-subsidi.permintaan.cancel', $item->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Batalkan permintaan ini?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger mb-1"
                                                        title="Batalkan">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <span class="text-muted">Tidak ada aksi</span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    Belum ada permintaan pelanggan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $permintaans->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
