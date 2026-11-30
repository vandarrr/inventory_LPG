
@extends('layouts.kai')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h3>Dashboard Gudang LPG</h3>
        <small class="text-muted">Monitoring stok dan aktivitas gudang LPG 3 Kg</small>
    </div>

    {{-- STOK TERPISAH --}}
    <div class="row">

        <div class="col-md-6 col-xl-3 mb-3">
            <div class="card shadow-sm border-0 bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small>Stok Pangkalan Tersedia</small>
                            <h2 class="mt-2 mb-0">{{ number_format($stokPangkalan) }}</h2>
                            <small>Tabung LPG 3 Kg</small>
                        </div>
                        <i class="fas fa-warehouse fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3 mb-3">
            <div class="card shadow-sm border-0 bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small>Stok Return Tersedia</small>
                            <h2 class="mt-2 mb-0">{{ number_format($stokReturn) }}</h2>
                            <small>Tabung LPG 3 Kg</small>
                        </div>
                        <i class="fas fa-boxes fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3 mb-3">
            <div class="card shadow-sm border-0 bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small>Total Masuk Hari Ini</small>
                            <h2 class="mt-2 mb-0">{{ number_format($totalMasukHariIni) }}</h2>
                            <small>Tabung LPG 3 Kg</small>
                        </div>
                        <i class="fas fa-arrow-down fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3 mb-3">
            <div class="card shadow-sm border-0 bg-danger text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small>Total Keluar Hari Ini</small>
                            <h2 class="mt-2 mb-0">{{ number_format($totalKeluarHariIni) }}</h2>
                            <small>Tabung LPG 3 Kg</small>
                        </div>
                        <i class="fas fa-arrow-up fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- RINCIAN AKTIVITAS HARI INI --}}
    <div class="card shadow-sm border-0 mt-2">
        <div class="card-header">
            <h5 class="mb-0">Rincian Transaksi Hari Ini</h5>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-6">
                    <h6 class="text-primary mb-3">Transaksi Pangkalan</h6>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Masuk</span>
                        <strong>{{ number_format($masukPangkalanHariIni) }} tabung</strong>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span>Keluar</span>
                        <strong>{{ number_format($keluarPangkalanHariIni) }} tabung</strong>
                    </div>
                </div>

                <div class="col-md-6 mt-3 mt-md-0">
                    <h6 class="text-info mb-3">Transaksi Return</h6>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Masuk</span>
                        <strong>{{ number_format($masukReturnHariIni) }} tabung</strong>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span>Keluar</span>
                        <strong>{{ number_format($keluarReturnHariIni) }} tabung</strong>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- JUMLAH PANGKALAN --}}
    <div class="row mt-3">
        <div class="col-md-4 col-lg-3 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Jumlah Pangkalan Terdaftar</small>
                            <h2 class="mt-2 mb-0">{{ number_format($jumlahPangkalan) }}</h2>
                        </div>
                        <i class="fas fa-store fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK TRANSAKSI --}}
    <div class="card shadow-sm border-0 mt-2">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
            <h5 class="mb-2 mb-md-0">Grafik Aktivitas Transaksi</h5>

            <form action="{{ route('home') }}" method="GET">
                <select name="periode"
                        class="form-control form-control-sm"
                        onchange="this.form.submit()">

                    <option value="7" {{ $periode === '7' ? 'selected' : '' }}>
                        7 Hari Terakhir
                    </option>

                    <option value="30" {{ $periode === '30' ? 'selected' : '' }}>
                        30 Hari Terakhir
                    </option>

                    <option value="bulan" {{ $periode === 'bulan' ? 'selected' : '' }}>
                        Bulan Ini
                    </option>

                </select>
            </form>
        </div>

        <div class="card-body">
            <div style="height: 350px;">
                <canvas id="chartTransaksi"></canvas>
            </div>
        </div>
    </div>

    {{-- TRANSAKSI TERBARU --}}
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-header">
            <h5 class="mb-0">Aktivitas Transaksi Terbaru</h5>
            <small class="text-muted">Menampilkan transaksi Pangkalan dan Return</small>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Nomor Transaksi</th>
                        <th>Sumber</th>
                        <th>Jenis</th>
                        <th>Supir</th>
                        <th>Pangkalan</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksiTerbaru as $index => $trx)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>{{ $trx->nomor_transaksi ?? '-' }}</td>

                            <td>
                                @if($trx->sumber_transaksi === 'Pangkalan')
                                    <span class="badge badge-primary">Pangkalan</span>
                                @else
                                    <span class="badge badge-info">Return</span>
                                @endif
                            </td>

                            <td>
                                @if($trx->jenis_transaksi === 'masuk')
                                    <span class="badge badge-success">Masuk</span>
                                @else
                                    <span class="badge badge-danger">Keluar</span>
                                @endif
                            </td>

                            <td>{{ $trx->supir ?? '-' }}</td>

                            <td>{{ $trx->pangkalan->nama_pangkalan ?? '-' }}</td>

                            <td>{{ number_format($trx->jumlah ?? 0) }} tabung</td>

                            <td>
                                {{ $trx->tanggal_transaksi
                                    ? \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d-m-Y')
                                    : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Belum ada transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('chartTransaksi');

    if (!canvas) return;

    new Chart(canvas, {
        type: 'line',

        data: {
            labels: @json($chartLabels),

            datasets: [
                {
                    label: 'Pangkalan Masuk',
                    data: @json($grafikPangkalanMasuk),
                    borderColor: '#1572E8',
                    backgroundColor: 'rgba(21, 114, 232, 0.08)',
                    borderWidth: 2,
                    tension: 0.3
                },
                {
                    label: 'Pangkalan Keluar',
                    data: @json($grafikPangkalanKeluar),
                    borderColor: '#F25961',
                    backgroundColor: 'rgba(242, 89, 97, 0.08)',
                    borderWidth: 2,
                    tension: 0.3
                },
                {
                    label: 'Return Masuk',
                    data: @json($grafikReturnMasuk),
                    borderColor: '#31CE36',
                    backgroundColor: 'rgba(49, 206, 54, 0.08)',
                    borderWidth: 2,
                    tension: 0.3
                },
                {
                    label: 'Return Keluar',
                    data: @json($grafikReturnKeluar),
                    borderColor: '#FFAD46',
                    backgroundColor: 'rgba(255, 173, 70, 0.08)',
                    borderWidth: 2,
                    tension: 0.3
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {
                legend: {
                    position: 'bottom'
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Tabung'
                    },
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

});
</script>
@endpush
