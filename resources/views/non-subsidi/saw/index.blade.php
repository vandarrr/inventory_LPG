
@extends('layouts.kai')

@section('title', 'Analisis SAW LPG Non-Subsidi')
@section('page_title', 'Analisis SAW LPG Non-Subsidi')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Analisis SAW</h4>
        <p class="text-muted mb-0">
            Sistem Pendukung Keputusan Prioritas Pengadaan LPG Non-Subsidi
        </p>
    </div>

    {{-- Error Analisis --}}
    @if(isset($errorAnalisis))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ $errorAnalisis }}
        </div>
    @else

        {{-- Filter Periode --}}
        <div class="card card-round mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Filter Periode Analisis</h5>
            </div>

            <div class="card-body">
                <form method="GET"
                      action="{{ route('non-subsidi.saw.index') }}">
                    <div class="row align-items-end">

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">
                                Tanggal Mulai
                            </label>
                            <input type="date"
                                   name="tanggal_mulai"
                                   class="form-control"
                                   value="{{ $tanggalMulai }}"
                                   required>
                        </div>

                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">
                                Tanggal Akhir
                            </label>
                            <input type="date"
                                name="tanggal_akhir"
                                class="form-control"
                                value="{{ $tanggalAkhir }}"
                                required>
                        </div>


                        <div class="col-md-4 mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-calculator me-1"></i>
                                Hitung Analisis
                            </button>

                            <a href="{{ route('non-subsidi.saw.index') }}"
                               class="btn btn-secondary">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        {{-- Bobot Kriteria --}}
        <div class="card card-round mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Kriteria dan Bobot SAW</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Kriteria</th>
                                <th class="text-center">Bobot</th>
                                <th class="text-center">Atribut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kriteria as $item)
                                <tr>
                                    <td class="fw-bold">
                                        {{ $item->kode_kriteria }}
                                    </td>
                                    <td>{{ $item->nama_kriteria }}</td>
                                    <td class="text-center">
                                        {{ number_format((float) $item->bobot, 2, ',', '.') }}%
                                    </td>
                                    <td class="text-center">
                                        @if($item->atribut === 'benefit')
                                            <span class="badge bg-success">
                                                Benefit
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                Cost
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="2">Total Bobot</th>
                                <th class="text-center">
                                    {{ number_format($totalBobot, 2, ',', '.') }}%
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        
{{-- Hasil Perangkingan --}}
<div class="card card-round mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            Hasil Perangkingan Prioritas Pengadaan
        </h5>
        <small class="text-muted">
            Periode {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }}
            sampai {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') }}
        </small>
    </div>

    <div class="card-body">
        @if($hasil->isEmpty())
            <div class="text-center text-muted py-4">
                Belum terdapat produk aktif untuk dianalisis.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">Peringkat</th>
                            <th>Produk</th>
                            <th class="text-end">Nilai Preferensi</th>
                            <th class="text-center">Rekomendasi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($hasil as $item)
                            <tr>
                                <td class="text-center">
                                    <span class="badge {{ $item['peringkat'] === 1 ? 'bg-success' : 'bg-secondary' }}">
                                        #{{ $item['peringkat'] }}
                                    </span>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item['nama_produk'] }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $item['kode_produk'] }}
                                    </small>
                                </td>

                                <td class="text-end fw-bold">
                                    {{ number_format($item['nilai_preferensi'], 4, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-{{ $item['warna_rekomendasi'] }}">
                                        {{ $item['rekomendasi'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>



{{-- Grafik Hasil SAW --}}
<div class="card card-round mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            Grafik Nilai Preferensi SAW
        </h5>
        <small class="text-muted">
            Perbandingan nilai akhir setiap produk. Semakin tinggi nilai,
            semakin tinggi prioritas rekomendasinya.
        </small>
    </div>

    <div class="card-body">
        @if($hasil->isEmpty())
            <div class="text-center text-muted py-4">
                Belum ada data untuk ditampilkan pada grafik.
            </div>
        @else
            @foreach($hasil as $item)
                @php
                    $persentase = $nilaiMaksimumGrafik > 0
                        ? ($item['nilai_preferensi'] / $nilaiMaksimumGrafik) * 100
                        : 0;

                    $warnaGrafik = match($item['rekomendasi']) {
                        'Prioritas' => '#28a745',
                        'Sedang' => '#ffc107',
                        default => '#6c757d',
                    };
                @endphp

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <strong>{{ $item['nama_produk'] }}</strong>
                            <span class="badge bg-{{ $item['warna_rekomendasi'] }} ms-2">
                                {{ $item['rekomendasi'] }}
                            </span>
                        </div>

                        <strong>
                            {{ number_format($item['nilai_preferensi'], 4, ',', '.') }}
                        </strong>
                    </div>

                    <div class="progress" style="height: 24px; background-color: #e9ecef;">
                        <div class="progress-bar"
                             role="progressbar"
                             style="width: {{ $persentase }}%; background-color: {{ $warnaGrafik }};"
                             aria-valuenow="{{ $persentase }}"
                             aria-valuemin="0"
                             aria-valuemax="100">
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="mt-3 pt-3 border-top">
                <small class="text-muted">
                    Skala grafik menggunakan nilai preferensi tertinggi sebagai 100%.
                    Grafik ini membandingkan skor SAW, bukan persentase stok atau jumlah pengadaan.
                </small>
            </div>
        @endif
    </div>
</div>


        {{-- Matriks Keputusan --}}
        <div class="card card-round mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    Matriks Keputusan Awal
                </h5>
                <small class="text-muted">
                    Nilai asli setiap alternatif sebelum normalisasi.
                </small>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">C1 - Stok</th>
                                <th class="text-end">C2 - Permintaan</th>
                                <th class="text-end">C3 - Penjualan</th>
                                <th class="text-end">C4 - Lead Time</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($hasil as $item)
                                <tr>
                                    <td>{{ $item['nama_produk'] }}</td>
                                    <td class="text-end">
                                        {{ number_format($item['C1'], 0, ',', '.') }}
                                    </td>
                                    <td class="text-end">
                                        {{ number_format($item['C2'], 0, ',', '.') }}
                                    </td>
                                    <td class="text-end">
                                        {{ number_format($item['C3'], 0, ',', '.') }}
                                    </td>
                                    <td class="text-end">
                                        {{ number_format($item['C4'], 0, ',', '.') }} hari
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        Tidak ada data.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Matriks Normalisasi --}}
        <div class="card card-round mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    Matriks Normalisasi
                </h5>
                <small class="text-muted">
                    Hasil normalisasi setiap kriteria menggunakan atribut Benefit dan Cost.
                </small>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                @foreach(['C1', 'C2', 'C3', 'C4'] as $kode)
                                    <th class="text-end">
                                        {{ $kode }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($hasil as $item)
                                <tr>
                                    <td>{{ $item['nama_produk'] }}</td>

                                    @foreach(['C1', 'C2', 'C3', 'C4'] as $kode)
                                        <td class="text-end">
                                            {{ number_format($item['normalisasi_'.$kode], 4, ',', '.') }}
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        Tidak ada data.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Matriks Nilai Terbobot --}}
        <div class="card card-round mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    Matriks Nilai Terbobot
                </h5>
                <small class="text-muted">
                    Nilai normalisasi dikalikan dengan bobot masing-masing kriteria.
                </small>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                @foreach(['C1', 'C2', 'C3', 'C4'] as $kode)
                                    <th class="text-end">
                                        {{ $kode }}
                                    </th>
                                @endforeach
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($hasil as $item)
                                <tr>
                                    <td>{{ $item['nama_produk'] }}</td>

                                    @foreach(['C1', 'C2', 'C3', 'C4'] as $kode)
                                        <td class="text-end">
                                            {{ number_format($item['terbobot_'.$kode], 4, ',', '.') }}
                                        </td>
                                    @endforeach

                                    <td class="text-end fw-bold">
                                        {{ number_format($item['nilai_preferensi'], 4, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Tidak ada data.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Informasi --}}
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            Hasil SAW merupakan rekomendasi urutan prioritas pengadaan.
            Jumlah barang yang harus dipesan tetap perlu mempertimbangkan
            kondisi operasional, kapasitas gudang, dan ketersediaan modal.
        </div>

    @endif
</div>
@endsection
