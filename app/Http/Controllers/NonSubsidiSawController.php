<?php

namespace App\Http\Controllers;

use App\Models\NonSubsidiProduk;
use App\Models\NonSubsidiTransaksi;
use App\Models\NonSubsidiPermintaan;
use App\Models\NonSubsidiKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class NonSubsidiSawController extends Controller
{
    public function index(Request $request)
    {
        // Default periode: 30 hari terakhir.
        $tanggalAkhir = $request->input(
            'tanggal_akhir',
            now()->toDateString()
        );

        $tanggalMulai = $request->input(
            'tanggal_mulai',
            Carbon::parse($tanggalAkhir)->subDays(29)->toDateString()
        );

        // Validasi periode. Tidak membatasi kalender tanggal akhir,
        // tetapi tanggal akhir tidak boleh lebih awal dari tanggal mulai.
        $validated = validator([
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_akhir' => $tanggalAkhir,
        ], [
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_akhir' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ])->validate();

        $tanggalMulai = $validated['tanggal_mulai'];
        $tanggalAkhir = $validated['tanggal_akhir'];

        // Ambil kriteria aktif.
        $kriteria = NonSubsidiKriteria::query()
            ->where('status', true)
            ->whereIn('kode_kriteria', ['C1', 'C2', 'C3', 'C4'])
            ->orderBy('kode_kriteria')
            ->get()
            ->keyBy('kode_kriteria');

        $kodeWajib = ['C1', 'C2', 'C3', 'C4'];

        // Pastikan seluruh kriteria tersedia.
        foreach ($kodeWajib as $kode) {
            if (!$kriteria->has($kode)) {
                return view('non-subsidi.saw.index', [
                    'hasil' => collect(),
                    'kriteria' => $kriteria,
                    'tanggalMulai' => $tanggalMulai,
                    'tanggalAkhir' => $tanggalAkhir,
                    'errorAnalisis' => "Kriteria {$kode} belum tersedia atau tidak aktif.",
                    'totalBobot' => 0,
                    'nilaiMaksimumGrafik' => 0,
                ]);
            }
        }

        // Pastikan total bobot = 100%.
        $totalBobot = (float) $kriteria->sum('bobot');

        if (abs($totalBobot - 100) > 0.01) {
            return view('non-subsidi.saw.index', [
                'hasil' => collect(),
                'kriteria' => $kriteria,
                'tanggalMulai' => $tanggalMulai,
                'tanggalAkhir' => $tanggalAkhir,
                'errorAnalisis' => 'Total bobot kriteria harus berjumlah 100%. Saat ini total bobot adalah '
                    . number_format($totalBobot, 2, ',', '.') . '%.',
                'totalBobot' => $totalBobot,
                'nilaiMaksimumGrafik' => 0,
            ]);
        }

        // Produk aktif dan akumulasi transaksi sepanjang riwayat.
        $produks = NonSubsidiProduk::query()
            ->where('status', true)
            ->withSum([
                'transaksis as total_masuk' => function ($query) {
                    $query->where('jenis_transaksi', 'masuk');
                },
            ], 'jumlah')
            ->withSum([
                'transaksis as total_keluar' => function ($query) {
                    $query->where('jenis_transaksi', 'keluar');
                },
            ], 'jumlah')
            ->orderBy('ukuran_kg')
            ->get();

        // Penjualan pada periode terpilih.
        $penjualan = NonSubsidiTransaksi::query()
            ->select(
                'non_subsidi_produk_id',
                DB::raw('SUM(jumlah) as total_penjualan')
            )
            ->where('jenis_transaksi', 'keluar')
            ->whereDate('tanggal_transaksi', '>=', $tanggalMulai)
            ->whereDate('tanggal_transaksi', '<=', $tanggalAkhir)
            ->groupBy('non_subsidi_produk_id')
            ->get()
            ->keyBy('non_subsidi_produk_id');

        // Permintaan pada periode terpilih.
        // Permintaan dibatalkan tidak dihitung.
        $permintaan = NonSubsidiPermintaan::query()
            ->select(
                'non_subsidi_produk_id',
                DB::raw('SUM(jumlah_diminta) as total_permintaan')
            )
            ->where('status', '!=', 'dibatalkan')
            ->whereDate('tanggal_permintaan', '>=', $tanggalMulai)
            ->whereDate('tanggal_permintaan', '<=', $tanggalAkhir)
            ->groupBy('non_subsidi_produk_id')
            ->get()
            ->keyBy('non_subsidi_produk_id');

        // Matriks keputusan awal.
        $hasil = $produks->map(function ($produk) use (
            $penjualan,
            $permintaan
        ) {
            $totalMasuk = (int) ($produk->total_masuk ?? 0);
            $totalKeluar = (int) ($produk->total_keluar ?? 0);

            $dataPenjualan = $penjualan->get($produk->id);
            $dataPermintaan = $permintaan->get($produk->id);

            return [
                'produk_id' => $produk->id,
                'kode_produk' => $produk->kode_produk,
                'nama_produk' => $produk->nama_produk,
                'ukuran_kg' => $produk->ukuran_kg,

                // C1: Stok tersedia saat ini.
                'C1' => max(0, $totalMasuk - $totalKeluar),

                // C2: Permintaan pelanggan.
                'C2' => (int) ($dataPermintaan->total_permintaan ?? 0),

                // C3: Penjualan pada periode analisis.
                'C3' => (int) ($dataPenjualan->total_penjualan ?? 0),

                // C4: Lead time.
                'C4' => (int) ($produk->lead_time_hari ?? 0),
            ];
        });

        // Nilai maksimum, minimum, dan minimum positif.
        $nilaiMaksimum = [];
        $nilaiMinimum = [];
        $nilaiMinimumPositif = [];

        foreach ($kodeWajib as $kode) {
            $nilai = $hasil->pluck($kode)
                ->map(fn ($value) => (float) $value);

            $nilaiMaksimum[$kode] = $nilai->max() ?? 0;
            $nilaiMinimum[$kode] = $nilai->min() ?? 0;

            $positif = $nilai->filter(fn ($value) => $value > 0);

            $nilaiMinimumPositif[$kode] = $positif->isNotEmpty()
                ? $positif->min()
                : 0;
        }

        // Normalisasi dan pembobotan SAW.
        $hasil = $hasil->map(function ($item) use (
            $kodeWajib,
            $kriteria,
            $nilaiMaksimum,
            $nilaiMinimum,
            $nilaiMinimumPositif
        ) {
            $totalPreferensi = 0;

            foreach ($kodeWajib as $kode) {
                $nilaiAwal = (float) $item[$kode];
                $atribut = strtolower($kriteria[$kode]->atribut);
                $bobot = (float) $kriteria[$kode]->bobot;

                if ($atribut === 'benefit') {
                    $normalisasi = $nilaiMaksimum[$kode] > 0
                        ? $nilaiAwal / $nilaiMaksimum[$kode]
                        : 0;
                } elseif ($atribut === 'cost') {
                    if ($nilaiMaksimum[$kode] == 0) {
                        $normalisasi = 1;
                    } elseif ($nilaiMinimum[$kode] > 0) {
                        $normalisasi = $nilaiMinimum[$kode] / $nilaiAwal;
                    } else {
                        $normalisasi = $nilaiAwal == 0
                            ? 1
                            : $nilaiMinimumPositif[$kode] / $nilaiAwal;
                    }
                } else {
                    $normalisasi = 0;
                }

                $nilaiTerbobot = $normalisasi * ($bobot / 100);

                $item['nilai_' . $kode] = $nilaiAwal;
                $item['normalisasi_' . $kode] = $normalisasi;
                $item['terbobot_' . $kode] = $nilaiTerbobot;

                $totalPreferensi += $nilaiTerbobot;
            }

            $item['nilai_preferensi'] = $totalPreferensi;

            return $item;
        });

        // Urutkan nilai preferensi dari tertinggi ke terendah.
        $hasil = $hasil
            ->sortByDesc('nilai_preferensi')
            ->values();

        // Tambahkan peringkat dan kategori rekomendasi.
        $hasil = $hasil->map(function ($item, $index) {
            $peringkat = $index + 1;

            if ($peringkat === 1) {
                $rekomendasi = 'Prioritas';
                $warnaRekomendasi = 'success';
            } elseif ($peringkat === 2) {
                $rekomendasi = 'Sedang';
                $warnaRekomendasi = 'warning';
            } else {
                $rekomendasi = 'Alternatif';
                $warnaRekomendasi = 'secondary';
            }

            $item['peringkat'] = $peringkat;
            $item['rekomendasi'] = $rekomendasi;
            $item['warna_rekomendasi'] = $warnaRekomendasi;

            return $item;
        });

        // Nilai tertinggi untuk skala grafik.
        $nilaiMaksimumGrafik = (float) (
            $hasil->max('nilai_preferensi') ?? 0
        );

        return view('non-subsidi.saw.index', compact(
            'hasil',
            'kriteria',
            'tanggalMulai',
            'tanggalAkhir',
            'totalBobot',
            'nilaiMaksimumGrafik'
        ));
    }
}
