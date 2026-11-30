<?php

namespace App\Http\Controllers;

use App\Models\Pangkalan;
use App\Models\TransaksiPangkalan;
use App\Models\TransaksiReturn;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        // ==========================================
        // FILTER PERIODE GRAFIK
        // ==========================================

        $periode = $request->get('periode', '7');

        if (!in_array($periode, ['7', '30', 'bulan'], true)) {
            $periode = '7';
        }

        $tanggalAkhir = Carbon::today();

        if ($periode === '30') {
            $tanggalAwal = $tanggalAkhir->copy()->subDays(29);
        } elseif ($periode === 'bulan') {
            $tanggalAwal = $tanggalAkhir->copy()->startOfMonth();
        } else {
            $tanggalAwal = $tanggalAkhir->copy()->subDays(6);
        }

        // ==========================================
        // STOK PANGKALAN (TERPISAH)
        // ==========================================

        $stokPangkalanMasuk = (int) TransaksiPangkalan::where('jenis_transaksi', 'masuk')
            ->sum('jumlah');

        $stokPangkalanKeluar = (int) TransaksiPangkalan::where('jenis_transaksi', 'keluar')
            ->sum('jumlah');

        $stokPangkalan = $stokPangkalanMasuk - $stokPangkalanKeluar;

        // ==========================================
        // STOK RETURN (TERPISAH)
        // ==========================================

        $stokReturnMasuk = (int) TransaksiReturn::where('jenis_transaksi', 'masuk')
            ->sum('jumlah');

        $stokReturnKeluar = (int) TransaksiReturn::where('jenis_transaksi', 'keluar')
            ->sum('jumlah');

        $stokReturn = $stokReturnMasuk - $stokReturnKeluar;

        // ==========================================
        // TRANSAKSI HARI INI
        // ==========================================

        $tanggalHariIni = Carbon::today()->toDateString();

        $masukPangkalanHariIni = (int) TransaksiPangkalan::whereDate('tanggal_transaksi', $tanggalHariIni)
            ->where('jenis_transaksi', 'masuk')
            ->sum('jumlah');

        $keluarPangkalanHariIni = (int) TransaksiPangkalan::whereDate('tanggal_transaksi', $tanggalHariIni)
            ->where('jenis_transaksi', 'keluar')
            ->sum('jumlah');

        $masukReturnHariIni = (int) TransaksiReturn::whereDate('tanggal_transaksi', $tanggalHariIni)
            ->where('jenis_transaksi', 'masuk')
            ->sum('jumlah');

        $keluarReturnHariIni = (int) TransaksiReturn::whereDate('tanggal_transaksi', $tanggalHariIni)
            ->where('jenis_transaksi', 'keluar')
            ->sum('jumlah');

        $totalMasukHariIni = $masukPangkalanHariIni + $masukReturnHariIni;
        $totalKeluarHariIni = $keluarPangkalanHariIni + $keluarReturnHariIni;

        // ==========================================
        // JUMLAH PANGKALAN
        // ==========================================

        $jumlahPangkalan = Pangkalan::count();

        // ==========================================
        // GRAFIK TRANSAKSI
        // 4 kategori: Pangkalan Masuk/Keluar,
        // Return Masuk/Keluar
        // ==========================================

        $grafikPangkalan = TransaksiPangkalan::selectRaw(
            'DATE(tanggal_transaksi) as tanggal, jenis_transaksi, SUM(jumlah) as total'
        )
            ->whereBetween('tanggal_transaksi', [
                $tanggalAwal->toDateString(),
                $tanggalAkhir->toDateString()
            ])
            ->groupByRaw('DATE(tanggal_transaksi), jenis_transaksi')
            ->get();

        $grafikReturn = TransaksiReturn::selectRaw(
            'DATE(tanggal_transaksi) as tanggal, jenis_transaksi, SUM(jumlah) as total'
        )
            ->whereBetween('tanggal_transaksi', [
                $tanggalAwal->toDateString(),
                $tanggalAkhir->toDateString()
            ])
            ->groupByRaw('DATE(tanggal_transaksi), jenis_transaksi')
            ->get();

        $chartLabels = [];
        $grafikPangkalanMasuk = [];
        $grafikPangkalanKeluar = [];
        $grafikReturnMasuk = [];
        $grafikReturnKeluar = [];

        $dataGrafik = [];

        foreach ($grafikPangkalan as $item) {
            $dataGrafik[$item->tanggal][$item->jenis_transaksi . '_pangkalan'] = (int) $item->total;
        }

        foreach ($grafikReturn as $item) {
            $dataGrafik[$item->tanggal][$item->jenis_transaksi . '_return'] = (int) $item->total;
        }

        foreach (CarbonPeriod::create($tanggalAwal, $tanggalAkhir) as $tanggal) {
            $key = $tanggal->format('Y-m-d');

            $chartLabels[] = $tanggal->format('d/m');

            $grafikPangkalanMasuk[] = $dataGrafik[$key]['masuk_pangkalan'] ?? 0;
            $grafikPangkalanKeluar[] = $dataGrafik[$key]['keluar_pangkalan'] ?? 0;
            $grafikReturnMasuk[] = $dataGrafik[$key]['masuk_return'] ?? 0;
            $grafikReturnKeluar[] = $dataGrafik[$key]['keluar_return'] ?? 0;
        }

        // ==========================================
        // TRANSAKSI TERBARU
        // Gabungan aktivitas, bukan stok gabungan
        // ==========================================

        $transaksiPangkalan = TransaksiPangkalan::with('pangkalan')
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->take(10)
            ->get()
            ->map(function ($item) {
                $item->sumber_transaksi = 'Pangkalan';
                return $item;
            });

        $transaksiReturn = TransaksiReturn::with('pangkalan')
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->take(10)
            ->get()
            ->map(function ($item) {
                $item->sumber_transaksi = 'Return';
                return $item;
            });

        $transaksiTerbaru = $transaksiPangkalan
            ->concat($transaksiReturn)
            ->sortByDesc(function ($item) {
                return $item->tanggal_transaksi;
            })
            ->take(10);

        return view('home', compact(
            'periode',
            'stokPangkalan',
            'stokReturn',
            'totalMasukHariIni',
            'totalKeluarHariIni',
            'masukPangkalanHariIni',
            'keluarPangkalanHariIni',
            'masukReturnHariIni',
            'keluarReturnHariIni',
            'jumlahPangkalan',
            'chartLabels',
            'grafikPangkalanMasuk',
            'grafikPangkalanKeluar',
            'grafikReturnMasuk',
            'grafikReturnKeluar',
            'transaksiTerbaru'
        ));
    }
}
