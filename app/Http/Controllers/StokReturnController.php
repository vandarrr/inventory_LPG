<?php

namespace App\Http\Controllers;

use App\Models\TransaksiReturn;
use Illuminate\Http\Request;

class StokReturnController extends Controller
{
    public function index(Request $request)
    {
        // Total seluruh transaksi Return Masuk.
        $totalMasuk = (int) TransaksiReturn::where(
            'jenis_transaksi',
            'masuk'
        )->sum('jumlah');

        // Total seluruh transaksi Return Keluar.
        $totalKeluar = (int) TransaksiReturn::where(
            'jenis_transaksi',
            'keluar'
        )->sum('jumlah');

        // Saldo stok Return.
        $stokTersedia = $totalMasuk - $totalKeluar;

        // Sepuluh transaksi Return terbaru.
        $transaksiTerakhir = TransaksiReturn::with('pangkalan')
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->take(10)
            ->get();

        return view(
            'persediaan.stok-return.index',
            compact(
                'totalMasuk',
                'totalKeluar',
                'stokTersedia',
                'transaksiTerakhir'
            )
        );
    }
}
