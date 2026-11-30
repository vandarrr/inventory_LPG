<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPangkalan;
use Illuminate\Http\Request;

class StokPangkalanController extends Controller
{
    public function index(Request $request)
    {
        // Total seluruh transaksi masuk.
        $totalMasuk = (int) TransaksiPangkalan::masuk()
            ->sum('jumlah');

        // Total seluruh transaksi keluar.
        $totalKeluar = (int) TransaksiPangkalan::keluar()
            ->sum('jumlah');

        // Saldo stok Pangkalan.
        $stokTersedia = $totalMasuk - $totalKeluar;

        // Transaksi terakhir sebagai informasi pergerakan stok.
        $transaksiTerakhir = TransaksiPangkalan::with('pangkalan')
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->take(10)
            ->get();

        return view(
            'persediaan.stok-pangkalan.index',
            compact(
                'totalMasuk',
                'totalKeluar',
                'stokTersedia',
                'transaksiTerakhir'
            )
        );
    }
}
