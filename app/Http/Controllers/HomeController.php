<?php

namespace App\Http\Controllers;

use App\Models\Pangkalan;
use App\Models\Transaksi;
use App\Models\VarianProduk;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // 🔷 TOTAL STOK LPG
        $totalStok = VarianProduk::sum('stok_varian');

        // 🔷 TRANSAKSI HARI INI
        $transaksiHariIni = Transaksi::whereDate('created_at', today())
            ->count();

        // 🔷 JUMLAH PANGKALAN
        $jumlahPangkalan = Pangkalan::count();

        // 🔷 JUMLAH PRODUK / VARIAN
        $stokPerProduk = VarianProduk::with('produk')
            ->get()
            ->map(function ($item) {
                return [
                    'produk' => $item->produk->nama_produk . ' ' . $item->nama_varian,
                    'stok' => $item->stok_varian
                ];
            });

        // 🔷 TRANSAKSI TERBARU
        $transaksiTerbaru = Transaksi::latest()
            ->limit(5)
            ->get();

        // 🔷 DATA GRAFIK TRANSAKSI
        $grafik = DB::table('transaksis')
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw("
                    SUM(
                        CASE
                            WHEN jenis_transaksi = 'pemasukan'
                            THEN jumlah_barang
                            ELSE 0
                        END
                    ) as masuk
                "),
                DB::raw("
                    SUM(
                        CASE
                            WHEN jenis_transaksi = 'pengeluaran'
                            THEN jumlah_barang
                            ELSE 0
                        END
                    ) as keluar
                ")
            )
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'ASC')
            ->limit(7)
            ->get();

        return view('home', compact(
            'totalStok',
            'transaksiHariIni',
            'jumlahPangkalan',
            'stokPerProduk',
            'transaksiTerbaru',
            'grafik'
        ));
    }
}