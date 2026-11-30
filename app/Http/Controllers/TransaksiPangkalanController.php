<?php

namespace App\Http\Controllers;

use App\Models\Pangkalan;
use App\Models\TransaksiPangkalan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;
use Throwable;

class TransaksiPangkalanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | QUERY DAN PERHITUNGAN STOK
    |--------------------------------------------------------------------------
    */

    private function queryHistory(
    Request $request,
    bool $filterJenis = true
): Builder {
    $query = TransaksiPangkalan::with('pangkalan');

    if ($request->filled('tanggal_awal')) {
        $query->whereDate(
            'tanggal_transaksi',
            '>=',
            $request->tanggal_awal
        );
    }

    if ($request->filled('tanggal_akhir')) {
        $query->whereDate(
            'tanggal_transaksi',
            '<=',
            $request->tanggal_akhir
        );
    }

    if ($filterJenis && $request->filled('jenis_transaksi')) {
        $query->where(
            'jenis_transaksi',
            $request->jenis_transaksi
        );
    }

    if ($request->filled('supir')) {
        $query->where(
            'supir',
            'like',
            '%' . $request->supir . '%'
        );
    }

    if ($request->filled('pangkalan_id')) {
        $query->where(
            'pangkalan_id',
            $request->pangkalan_id
        );
    }

    return $query;
}

    private function hitungStok(): int
    {
        $masuk = TransaksiPangkalan::masuk()->sum('jumlah');
        $keluar = TransaksiPangkalan::keluar()->sum('jumlah');

        return (int) $masuk - (int) $keluar;
    }

    private function validasiTransaksiMasuk(
        Request $request,
        ?TransaksiPangkalan $transaksi = null
    ): array {
        return $request->validate([
            'tanggal_transaksi' => ['required', 'date'],
            'supir' => ['required', 'string', 'max:100'],
            'kontak' => ['required', 'string', 'max:30'],
            'nomor_surat_jalan' => ['nullable', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string'],
            'dokumentasi' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);
    }

    private function validasiTransaksiKeluar(Request $request): array
    {
        return $request->validate([
            'tanggal_transaksi' => ['required', 'date'],
            'pangkalan_id' => [
                'required',
                'integer',
                'exists:pangkalans,id',
            ],
            'supir' => ['required', 'string', 'max:100'],
            'kontak' => ['required', 'string', 'max:30'],
            'nomor_surat_jalan' => ['nullable', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string'],
            'dokumentasi' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);
    }

    private function simpanDokumentasi(
    Request $request,
    string $folder,
    ?string $dokumentasiLama = null
): ?string {

    // Jika tidak ada foto baru, pertahankan foto lama.
    if (!$request->hasFile('dokumentasi')) {
        return $dokumentasiLama;
    }

    // Simpan foto baru.
    $pathBaru = $request->file('dokumentasi')
        ->store($folder, 'public');

    if (!$pathBaru) {
        throw new RuntimeException(
            'Dokumentasi baru gagal disimpan.'
        );
    }

    // Jangan hapus foto lama di sini.
    // Penghapusan dilakukan setelah database berhasil commit.

    return $pathBaru;
}

    private function hapusDokumentasi(
        ?TransaksiPangkalan $transaksi
    ): void {
        if ($transaksi?->dokumentasi) {
            Storage::disk('public')->delete(
                $transaksi->dokumentasi
            );
        }
    }

    private function pastikanJenis(
        TransaksiPangkalan $transaksi,
        string $jenis
    ): void {
        abort_unless(
            $transaksi->jenis_transaksi === $jenis,
            404
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSAKSI PANGKALAN MASUK
    |--------------------------------------------------------------------------
    */

    public function masuk()
    {
        $transaksi = TransaksiPangkalan::masuk()
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->paginate(10);

        return view(
            'pangkalan.transaksi-masuk.index',
            compact('transaksi')
        );
    }

    public function createMasuk()
    {
        return view('pangkalan.transaksi-masuk.create');
    }

    public function storeMasuk(Request $request)
    {
        $validated = $this->validasiTransaksiMasuk($request);

        $validated['dokumentasi'] = $this->simpanDokumentasi(
            $request,
            'dokumentasi/pangkalan/masuk'
        );

        $validated['jenis_transaksi'] = 'masuk';
        $validated['pangkalan_id'] = null;
        $validated['nomor_transaksi'] =
            'PM-' . now()->format('YmdHis') . '-' .
            strtoupper(substr(uniqid(), -4));

        TransaksiPangkalan::create($validated);

        return redirect()
            ->route('pangkalan.transaksi-masuk.index')
            ->with('success', 'Transaksi Pangkalan Masuk berhasil disimpan.');
    }

    public function show(TransaksiPangkalan $transaksiPangkalan)
    {
        $this->pastikanJenis($transaksiPangkalan, 'masuk');

        return view(
            'pangkalan.transaksi-masuk.show',
            compact('transaksiPangkalan')
        );
    }

    public function editMasuk(TransaksiPangkalan $transaksiPangkalan)
    {
        $this->pastikanJenis($transaksiPangkalan, 'masuk');

        return view(
            'pangkalan.transaksi-masuk.edit',
            compact('transaksiPangkalan')
        );
    }

    
public function updateMasuk(
    Request $request,
    TransaksiPangkalan $transaksiPangkalan
) {
    $this->pastikanJenis($transaksiPangkalan, 'masuk');

    $validated = $this->validasiTransaksiMasuk(
        $request,
        $transaksiPangkalan
    );

    try {
        DB::transaction(function () use (
            $request,
            $transaksiPangkalan,
            &$validated
        ) {
            // Mengunci transaksi yang sudah ada selama proses perubahan stok.
            TransaksiPangkalan::query()
                ->whereIn('jenis_transaksi', ['masuk', 'keluar'])
                ->lockForUpdate()
                ->get(['id']);

            $stokSaatIni = $this->hitungStok();

            // Stok akhir setelah jumlah transaksi masuk diperbarui.
            $stokSetelahUpdate = $stokSaatIni
                - (int) $transaksiPangkalan->jumlah
                + (int) $validated['jumlah'];

            if ($stokSetelahUpdate < 0) {
                throw new RuntimeException(
                    'Transaksi tidak dapat diperbarui karena jumlah stok masuk baru akan menyebabkan stok minus. ' .
                    'Stok saat ini: ' . number_format($stokSaatIni) .
                    ' tabung.'
                );
            }

            // Simpan dokumentasi baru jika pengguna mengunggah file.
            $dokumentasiLama = $transaksiPangkalan->dokumentasi;

            if ($request->hasFile('dokumentasi')) {
                $pathBaru = $request->file('dokumentasi')
                    ->store('dokumentasi/pangkalan/masuk', 'public');

                if (!$pathBaru) {
                    throw new RuntimeException(
                        'Dokumentasi baru gagal disimpan.'
                    );
                }

                $validated['dokumentasi'] = $pathBaru;
            } else {
                $validated['dokumentasi'] = $dokumentasiLama;
            }

            $validated['jenis_transaksi'] = 'masuk';
            $validated['pangkalan_id'] = null;

            $transaksiPangkalan->update($validated);

            // Hapus file lama hanya setelah perubahan database berhasil.
            if (
                $request->hasFile('dokumentasi') &&
                $dokumentasiLama
            ) {
                DB::afterCommit(function () use ($dokumentasiLama) {
                    Storage::disk('public')->delete($dokumentasiLama);
                });
            }
        });
    } catch (RuntimeException $e) {
        return back()
            ->withInput()
            ->withErrors(['jumlah' => $e->getMessage()]);
    }

    return redirect()
        ->route('pangkalan.transaksi-masuk.index')
        ->with('success', 'Transaksi Pangkalan Masuk berhasil diperbarui.');
}

public function destroy(TransaksiPangkalan $transaksiPangkalan)
{
    $this->pastikanJenis($transaksiPangkalan, 'masuk');

    $stokSetelahHapus = $this->hitungStok()
        - (int) $transaksiPangkalan->jumlah;

    if ($stokSetelahHapus < 0) {
        return redirect()
            ->route('pangkalan.transaksi-masuk.index')
            ->with(
                'error',
                'Transaksi tidak dapat dihapus karena stok sudah digunakan pada transaksi keluar.'
            );
    }

    $this->hapusDokumentasi($transaksiPangkalan);
    $transaksiPangkalan->delete();

    return redirect()
        ->route('pangkalan.transaksi-masuk.index')
        ->with('success', 'Transaksi Pangkalan Masuk berhasil dihapus.');
}


    /*
    |--------------------------------------------------------------------------
    | TRANSAKSI PANGKALAN KELUAR
    |--------------------------------------------------------------------------
    */

    public function keluar()
    {
        $transaksi = TransaksiPangkalan::with('pangkalan')
            ->keluar()
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->paginate(15);

        return view(
            'pangkalan.transaksi-keluar.index',
            compact('transaksi')
        );
    }

    public function createKeluar()
    {
        $pangkalans = Pangkalan::orderBy('nama_pangkalan')->get();
        $stokPangkalan = $this->hitungStok();

        return view(
            'pangkalan.transaksi-keluar.create',
            compact('pangkalans', 'stokPangkalan')
        );
    }

    public function storeKeluar(Request $request)
    {
        $validated = $this->validasiTransaksiKeluar($request);

        try {
            DB::transaction(function () use (
                $request,
                &$validated
            ) {
                /*
                 * Kunci baris transaksi masuk/keluar yang sudah ada
                 * selama proses validasi dan penyimpanan.
                 */
                TransaksiPangkalan::query()
                    ->whereIn('jenis_transaksi', ['masuk', 'keluar'])
                    ->lockForUpdate()
                    ->get(['id']);

                $stokTersedia = $this->hitungStok();

                if ((int) $validated['jumlah'] > $stokTersedia) {
                    throw new RuntimeException(
                        'Stok Pangkalan tidak mencukupi. Stok tersedia: ' .
                        number_format($stokTersedia) . ' tabung.'
                    );
                }

                $validated['dokumentasi'] = $this->simpanDokumentasi(
                    $request,
                    'dokumentasi/pangkalan/keluar'
                );

                $validated['nomor_transaksi'] =
                    'PK-' . now()->format('YmdHis') . '-' .
                    strtoupper(substr(uniqid(), -4));

                $validated['jenis_transaksi'] = 'keluar';

                TransaksiPangkalan::create($validated);
            });
        } catch (RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors(['jumlah' => $e->getMessage()]);
        }

        return redirect()
            ->route('pangkalan.transaksi-keluar.index')
            ->with('success', 'Transaksi Pangkalan Keluar berhasil disimpan.');
    }

    public function showKeluar(
        TransaksiPangkalan $transaksiPangkalan
    ) {
        $this->pastikanJenis($transaksiPangkalan, 'keluar');
        $transaksiPangkalan->load('pangkalan');

        return view(
            'pangkalan.transaksi-keluar.show',
            compact('transaksiPangkalan')
        );
    }

    public function editKeluar(
        TransaksiPangkalan $transaksiPangkalan
    ) {
        $this->pastikanJenis($transaksiPangkalan, 'keluar');

        $transaksiPangkalan->load('pangkalan');
        $pangkalans = Pangkalan::orderBy('nama_pangkalan')->get();

        $stokPangkalan = $this->hitungStok()
            + (int) $transaksiPangkalan->jumlah;

        return view(
            'pangkalan.transaksi-keluar.edit',
            compact('transaksiPangkalan', 'pangkalans', 'stokPangkalan')
        );
    }

    public function updateKeluar(
    Request $request,
    TransaksiPangkalan $transaksiPangkalan
) {
    $this->pastikanJenis($transaksiPangkalan, 'keluar');

    $validated = $this->validasiTransaksiKeluar($request);

    $dokumentasiLama = $transaksiPangkalan->dokumentasi;
    $pathDokumentasiBaru = null;

    try {

        DB::transaction(function () use (
            $request,
            $transaksiPangkalan,
            &$validated,
            &$pathDokumentasiBaru,
            $dokumentasiLama
        ) {

            // Kunci transaksi masuk dan keluar.
            TransaksiPangkalan::query()
                ->whereIn('jenis_transaksi', ['masuk', 'keluar'])
                ->lockForUpdate()
                ->get(['id']);

            // Ambil ulang transaksi yang sedang diedit.
            $transaksiTerkunci = TransaksiPangkalan::query()
                ->whereKey($transaksiPangkalan->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->pastikanJenis(
                $transaksiTerkunci,
                'keluar'
            );

            // Kembalikan jumlah transaksi lama dalam perhitungan.
            $stokTersedia = $this->hitungStok()
                + (int) $transaksiTerkunci->jumlah;

            if ((int) $validated['jumlah'] > $stokTersedia) {
                throw new RuntimeException(
                    'Stok Pangkalan tidak mencukupi. ' .
                    'Stok tersedia untuk perubahan ini: ' .
                    number_format($stokTersedia) .
                    ' tabung.'
                );
            }

            // Simpan dokumentasi baru tanpa menghapus foto lama.
            $pathDokumentasiBaru = $this->simpanDokumentasi(
                $request,
                'dokumentasi/pangkalan/keluar',
                $dokumentasiLama
            );

            $validated['dokumentasi'] = $pathDokumentasiBaru;
            $validated['jenis_transaksi'] = 'keluar';

            $transaksiTerkunci->update($validated);

            // Hapus foto lama hanya setelah transaksi database berhasil.
            if (
                $request->hasFile('dokumentasi') &&
                $dokumentasiLama &&
                $pathDokumentasiBaru !== $dokumentasiLama
            ) {
                DB::afterCommit(function () use ($dokumentasiLama) {
                    try {
                        Storage::disk('public')->delete(
                            $dokumentasiLama
                        );
                    } catch (Throwable $e) {
                        report($e);
                    }
                });
            }

        });

    } catch (Throwable $e) {

        // Jika database gagal, bersihkan foto baru yang telanjur disimpan.
        if (
            $pathDokumentasiBaru &&
            $pathDokumentasiBaru !== $dokumentasiLama
        ) {
            Storage::disk('public')->delete(
                $pathDokumentasiBaru
            );
        }

        if ($e instanceof RuntimeException) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah' => $e->getMessage()
                ]);
        }

        throw $e;
    }

    return redirect()
        ->route('pangkalan.transaksi-keluar.index')
        ->with(
            'success',
            'Transaksi Pangkalan Keluar berhasil diperbarui.'
        );
}

    public function destroyKeluar(
    TransaksiPangkalan $transaksiPangkalan
) {
    $id = $transaksiPangkalan->id;

    DB::transaction(function () use ($id) {

        // Kunci seluruh transaksi stok Pangkalan.
        TransaksiPangkalan::query()
            ->whereIn('jenis_transaksi', ['masuk', 'keluar'])
            ->lockForUpdate()
            ->get(['id']);

        // Ambil ulang transaksi yang akan dihapus.
        $transaksi = TransaksiPangkalan::query()
            ->whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();

        $this->pastikanJenis($transaksi, 'keluar');

        $dokumentasiLama = $transaksi->dokumentasi;

        // Hapus record transaksi.
        $transaksi->delete();

        // Hapus dokumentasi setelah database berhasil commit.
        if ($dokumentasiLama) {

            DB::afterCommit(function () use ($dokumentasiLama) {

                try {
                    Storage::disk('public')->delete(
                        $dokumentasiLama
                    );
                } catch (Throwable $e) {
                    report($e);
                }

            });

        }

    });

    return redirect()
        ->route('pangkalan.transaksi-keluar.index')
        ->with(
            'success',
            'Transaksi Pangkalan Keluar berhasil dihapus.'
        );
}

    /*
    |--------------------------------------------------------------------------
    | HISTORY GABUNGAN
    |--------------------------------------------------------------------------
    */

    public function history(Request $request)
{
    // Query ringkasan: tidak dibatasi filter jenis transaksi.
    $queryRingkasan = $this->queryHistory($request, false);

    $totalMasuk = (int) (clone $queryRingkasan)
        ->where('jenis_transaksi', 'masuk')
        ->sum('jumlah');

    $totalKeluar = (int) (clone $queryRingkasan)
        ->where('jenis_transaksi', 'keluar')
        ->sum('jumlah');

    // Daftar transaksi mengikuti seluruh filter.
    $query = $this->queryHistory($request);

    $transaksi = (clone $query)
        ->latest('tanggal_transaksi')
        ->latest('id')
        ->paginate(15)
        ->withQueryString();

    // Data seluruh hasil filter untuk keperluan cetak.
    $transaksiCetak = (clone $query)
        ->latest('tanggal_transaksi')
        ->latest('id')
        ->get();

    $pangkalans = Pangkalan::orderBy('nama_pangkalan')->get();

    // Stok aktual dihitung dari seluruh transaksi, bukan hasil filter.
    $stokMasuk = (int) TransaksiPangkalan::masuk()->sum('jumlah');
    $stokKeluar = (int) TransaksiPangkalan::keluar()->sum('jumlah');
    $stokPangkalan = $stokMasuk - $stokKeluar;

    return view(
        'pangkalan.history.index',
        compact(
            'transaksi',
            'transaksiCetak',
            'pangkalans',
            'totalMasuk',
            'totalKeluar',
            'stokMasuk',
            'stokKeluar',
            'stokPangkalan'
        )
    );
}

    public function destroyHistory(int $id)
    {
        $transaksiPangkalan = TransaksiPangkalan::findOrFail($id);

        if ($transaksiPangkalan->jenis_transaksi === 'masuk') {
            $stokSetelahHapus =
                $this->hitungStok() - (int) $transaksiPangkalan->jumlah;

            if ($stokSetelahHapus < 0) {
                return back()->with(
                    'error',
                    'Transaksi masuk tidak dapat dihapus karena stok sudah digunakan.'
                );
            }
        }

        $this->hapusDokumentasi($transaksiPangkalan);
        $transaksiPangkalan->delete();

        return redirect()
            ->route('pangkalan.history.index')
            ->with('success', 'Transaksi berhasil dihapus dari History Pangkalan.');
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT EXCEL
    |--------------------------------------------------------------------------
    */

    public function exportExcel(Request $request)
    {
        $transaksi = $this->queryHistory($request)
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->get();

        $spreadsheet = new Spreadsheet();
        $pathSementara = null;

        try {
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('History Pangkalan');

            $sheet->mergeCells('A1:J1');
            $sheet->setCellValue('A1', 'LAPORAN TRANSAKSI STOK PANGKALAN');

            $sheet->mergeCells('A2:J2');
            $sheet->setCellValue('A2', 'PT Gema Bumi Arta');

            $sheet->mergeCells('A3:J3');
            $sheet->setCellValue(
                'A3',
                'Dicetak: ' . now()->format('d-m-Y H:i')
            );

            $sheet->getStyle('A1:J1')->getFont()
                ->setBold(true)->setSize(16);

            $sheet->getStyle('A2:J3')->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->getStyle('A2')->getFont()->setBold(true);

            $headers = [
                'No. Transaksi',
                'Tanggal',
                'Jenis Transaksi',
                'Pangkalan Tujuan',
                'Supir',
                'Kontak',
                'Nomor Surat Jalan',
                'Jumlah (Tabung)',
                'Keterangan',
                'Dokumentasi',
            ];

            foreach ($headers as $index => $header) {
                $sheet->setCellValue(
                    chr(65 + $index) . '5',
                    $header
                );
            }

            $sheet->getStyle('A5:J5')->getFont()->setBold(true);

            $sheet->getStyle('A5:J5')->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER)
                ->setWrapText(true);

            $sheet->getStyle('A5:J5')->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('D9EAF7');

            $row = 6;

            foreach ($transaksi as $item) {
                $data = [
                    $item->nomor_transaksi,
                    $item->tanggal_transaksi
                        ? Carbon::parse($item->tanggal_transaksi)->format('d-m-Y')
                        : '-',
                    $item->jenis_transaksi === 'masuk'
                        ? 'Pangkalan Masuk'
                        : 'Pangkalan Keluar',
                    $item->pangkalan?->nama_pangkalan ?? '-',
                    $item->supir ?: '-',
                    $item->kontak ?: '-',
                    $item->nomor_surat_jalan ?: '-',
                    (int) $item->jumlah,
                    $item->keterangan ?: '-',
                    $item->dokumentasi
                        ? Storage::disk('public')->url($item->dokumentasi)
                        : '-',
                ];

                foreach ($data as $index => $value) {
                    $sheet->setCellValue(
                        chr(65 + $index) . $row,
                        $value
                    );
                }

                $row++;
            }

            $lastRow = max(5, $row - 1);

            $sheet->getStyle('A5:J' . $lastRow)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            if ($lastRow >= 6) {
                $sheet->getStyle('A6:J' . $lastRow)
                    ->getAlignment()->setVertical(Alignment::VERTICAL_TOP)
                    ->setWrapText(true);

                $sheet->getStyle('H6:H' . $lastRow)
                    ->getNumberFormat()->setFormatCode('#,##0');
            }

            foreach (range('A', 'J') as $column) {
                $sheet->getColumnDimension($column)->setAutoSize(true);
            }

            $sheet->getColumnDimension('D')->setWidth(25);
            $sheet->getColumnDimension('I')->setWidth(35);
            $sheet->getColumnDimension('J')->setWidth(45);

            $sheet->freezePane('A6');
            $sheet->setAutoFilter('A5:J' . $lastRow);

            $pathSementara = tempnam(
                sys_get_temp_dir(),
                'pangkalan_excel_'
            );

            if ($pathSementara === false) {
                throw new RuntimeException(
                    'Tidak dapat membuat file sementara untuk Excel.'
                );
            }

            (new Xlsx($spreadsheet))->save($pathSementara);

            if (!is_file($pathSementara) || filesize($pathSementara) === 0) {
                throw new RuntimeException(
                    'File Excel gagal dibuat atau berukuran kosong.'
                );
            }

            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            return response()->download(
                $pathSementara,
                'laporan-pangkalan-' . now()->format('Y-m-d_H-i-s') . '.xlsx',
                [
                    'Content-Type' =>
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'Cache-Control' => 'no-store, no-cache, must-revalidate',
                    'X-Content-Type-Options' => 'nosniff',
                ]
            )->deleteFileAfterSend(true);

        } catch (Throwable $e) {
            report($e);

            if ($pathSementara && is_file($pathSementara)) {
                @unlink($pathSementara);
            }

            throw $e;

        } finally {
            $spreadsheet->disconnectWorksheets();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT PDF
    |--------------------------------------------------------------------------
    */

    public function exportPdf(Request $request)
    {
        $transaksi = $this->queryHistory($request)
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->get();

        $stokMasuk = (int) TransaksiPangkalan::masuk()->sum('jumlah');
        $stokKeluar = (int) TransaksiPangkalan::keluar()->sum('jumlah');
        $stokPangkalan = $stokMasuk - $stokKeluar;

        $pdf = Pdf::loadView(
            'pangkalan.history.pdf',
            compact(
                'transaksi',
                'stokMasuk',
                'stokKeluar',
                'stokPangkalan'
            )
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-pangkalan-' . now()->format('Y-m-d_H-i-s') . '.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CETAK PDF DETAIL
    |--------------------------------------------------------------------------
    */

    public function pdfMasuk(TransaksiPangkalan $transaksiPangkalan)
    {
        $this->pastikanJenis($transaksiPangkalan, 'masuk');

        $pdf = Pdf::loadView(
            'pangkalan.transaksi-masuk.pdf',
            compact('transaksiPangkalan')
        )->setPaper('a4', 'portrait');

        return $pdf->stream(
            $transaksiPangkalan->nomor_transaksi . '.pdf'
        );
    }

    public function pdfKeluar(TransaksiPangkalan $transaksiPangkalan)
    {
        $this->pastikanJenis($transaksiPangkalan, 'keluar');
        $transaksiPangkalan->load('pangkalan');

        $pdf = Pdf::loadView(
            'pangkalan.transaksi-keluar.pdf',
            compact('transaksiPangkalan')
        )->setPaper('a4', 'portrait');

        return $pdf->stream(
            $transaksiPangkalan->nomor_transaksi . '.pdf'
        );
    }
}
