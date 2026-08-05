<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Transaksi;
use App\Exports\ExportBasicLaporanTransaksi;
use App\Exports\ExportDetailLaporanTransaksi;
use App\Http\Requests\ExportLaporanTransaksiRequest;

class ExportLaporanTransaksiController extends Controller
{
    /**
     * EXPORT FILTER (BASIC / DETAIL)
     */
    public function exportLaporanTransaksi(ExportLaporanTransaksiRequest $request)
    {
        return $this->downloadReport(
            $request->jenis_transaksi,
            $request->pengirim,
            $request->penerima,
            $request->tanggal_awal,
            $request->tanggal_akhir,
            $request->mode ?? 'basic'
        );
    }

    /**
     * EXPORT SEMUA DATA (DEFAULT DETAIL)
     */
    public function exportSemua(Request $request)
{
    return $this->downloadReport(
        $request->jenis_transaksi,
        null,
        null,
        $request->tanggal_awal,
        $request->tanggal_akhir,
        $request->mode ?? 'All'
    );
}

    /**
     * CORE EXPORT LOGIC
     */
    public function downloadReport(
        $jenisTransaksi,
        $pengirim,
        $penerima,
        $tanggalAwal,
        $tanggalAkhir,
        $mode = 'basic'
    ) {

        $query = Transaksi::query();

        // ======================
        // FILTER JENIS TRANSAKSI
        // ======================
        if ($jenisTransaksi) {
            $query->where('jenis_transaksi', $jenisTransaksi);
        }

        // ======================
        // FILTER PENGIRIM
        // ======================
        if ($pengirim) {
            $query->where('pengirim', 'like', "%$pengirim%");
        }

        // ======================
        // FILTER PENERIMA
        // ======================
        if ($penerima) {
            $query->where('penerima', 'like', "%$penerima%");
        }

        // ======================
        // FILTER TANGGAL
        // ======================
        if ($tanggalAwal && $tanggalAkhir) {
            $query->whereBetween('created_at', [
                Carbon::parse($tanggalAwal)->startOfDay(),
                Carbon::parse($tanggalAkhir)->endOfDay()
            ]);
        }

        // ======================
        // LOAD RELASI ITEMS
        // ======================
        $transaksi = $query->with('items')->get();

        // 🔥 DEBUG INI (UNTUK CEK ITEMS)


        // ======================
        // PILIH MODE EXPORT
        // ======================
        $label = strtoupper($jenisTransaksi === 'pemasukan' ? 'MASUK' : 'KELUAR');

if ($mode === 'detail') {

    $export = new ExportDetailLaporanTransaksi(
        $transaksi,
        $jenisTransaksi,
        $tanggalAwal,
        $tanggalAkhir
    );

    $fileName = 'LAPORAN_TRANSAKSI_' . $label . '_DETAIL';

} else {

    $export = new ExportBasicLaporanTransaksi(
        $transaksi,
        $jenisTransaksi,
        $tanggalAwal,
        $tanggalAkhir
    );

    $fileName = 'LAPORAN_TRANSAKSI_' . $label . '_BASIC';
}

        $spreadsheet = $export->generate();

        return $export->download($spreadsheet, $fileName . '.xlsx');
    }
}