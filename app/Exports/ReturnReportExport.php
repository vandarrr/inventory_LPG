<?php

namespace App\Exports;

use App\Models\TransaksiReturn;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;
use Throwable;

class ReturnReportExport
{
    public function download(array $filters = [])
    {
        /*
        |--------------------------------------------------------------------------
        | QUERY TRANSAKSI
        |--------------------------------------------------------------------------
        */

        $query = TransaksiReturn::with('pangkalan');

        if (!empty($filters['tanggal_awal'])) {
            $query->whereDate(
                'tanggal_transaksi',
                '>=',
                $filters['tanggal_awal']
            );
        }

        if (!empty($filters['tanggal_akhir'])) {
            $query->whereDate(
                'tanggal_transaksi',
                '<=',
                $filters['tanggal_akhir']
            );
        }

        if (!empty($filters['jenis_transaksi'])) {
            $query->where(
                'jenis_transaksi',
                $filters['jenis_transaksi']
            );
        }

        if (!empty($filters['supir'])) {
            $query->where(
                'supir',
                'like',
                '%' . $filters['supir'] . '%'
            );
        }

        if (!empty($filters['pangkalan_id'])) {
            $query->where(
                'pangkalan_id',
                $filters['pangkalan_id']
            );
        }

        $transaksi = $query
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | RINGKASAN TRANSAKSI
        |--------------------------------------------------------------------------
        | Total masuk dan keluar mengikuti filter tanggal, supir, dan pangkalan.
        | Filter jenis transaksi tidak diterapkan pada ringkasan agar kedua
        | total tetap dapat dibandingkan.
        */

        $summaryQuery = TransaksiReturn::query();

        if (!empty($filters['tanggal_awal'])) {
            $summaryQuery->whereDate(
                'tanggal_transaksi',
                '>=',
                $filters['tanggal_awal']
            );
        }

        if (!empty($filters['tanggal_akhir'])) {
            $summaryQuery->whereDate(
                'tanggal_transaksi',
                '<=',
                $filters['tanggal_akhir']
            );
        }

        if (!empty($filters['supir'])) {
            $summaryQuery->where(
                'supir',
                'like',
                '%' . $filters['supir'] . '%'
            );
        }

        if (!empty($filters['pangkalan_id'])) {
            $summaryQuery->where(
                'pangkalan_id',
                $filters['pangkalan_id']
            );
        }

        $totalMasuk = (int) (clone $summaryQuery)
            ->where('jenis_transaksi', 'masuk')
            ->sum('jumlah');

        $totalKeluar = (int) (clone $summaryQuery)
            ->where('jenis_transaksi', 'keluar')
            ->sum('jumlah');

        /*
        |--------------------------------------------------------------------------
        | MEMBUAT WORKBOOK
        |--------------------------------------------------------------------------
        */

        $spreadsheet = new Spreadsheet();
        $pathSementara = null;

        try {
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Laporan Return');

            // Judul laporan
            $sheet->mergeCells('A1:J1');
            $sheet->setCellValue('A1', 'LAPORAN TRANSAKSI RETURN LPG');

            $sheet->mergeCells('A2:J2');
            $sheet->setCellValue('A2', 'PT Gema Bumi Arta');

            $sheet->mergeCells('A3:J3');
            $sheet->setCellValue(
                'A3',
                'Dicetak: ' . now()->format('d-m-Y H:i')
            );

            $sheet->getStyle('A1:J1')
                ->getFont()
                ->setBold(true)
                ->setSize(16);

            $sheet->getStyle('A2:J2')
                ->getFont()
                ->setBold(true)
                ->setSize(12);

            $sheet->getStyle('A1:J3')
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Ringkasan
            $sheet->setCellValue('A5', 'Total Return Masuk');
            $sheet->setCellValue('B5', $totalMasuk);
            $sheet->setCellValue('D5', 'Total Return Keluar');
            $sheet->setCellValue('E5', $totalKeluar);

            $sheet->getStyle('A5:E5')
                ->getFont()
                ->setBold(true);

            $sheet->getStyle('B5')
                ->getNumberFormat()
                ->setFormatCode('#,##0');

            $sheet->getStyle('E5')
                ->getNumberFormat()
                ->setFormatCode('#,##0');

            /*
            |--------------------------------------------------------------------------
            | HEADER TABEL
            |--------------------------------------------------------------------------
            */

            $headers = [
                'No. Transaksi',
                'Tanggal',
                'Jenis Transaksi',
                'Pangkalan Tujuan',
                'Supir',
                'Kontak',
                'Nomor Referensi',
                'Jumlah (Tabung)',
                'Keterangan',
                'Dokumentasi',
            ];

            $headerRow = 7;

            foreach ($headers as $index => $header) {
                $column = Coordinate::stringFromColumnIndex($index + 1);

                $sheet->setCellValue(
                    $column . $headerRow,
                    $header
                );
            }

            $sheet->getStyle('A7:J7')
                ->getFont()
                ->setBold(true);

            $sheet->getStyle('A7:J7')
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER)
                ->setWrapText(true);

            $sheet->getStyle('A7:J7')
                ->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()
                ->setRGB('D9EAF7');

            $sheet->getRowDimension(7)->setRowHeight(32);

            /*
            |--------------------------------------------------------------------------
            | DATA TRANSAKSI
            |--------------------------------------------------------------------------
            */

            $row = 8;

            foreach ($transaksi as $item) {
                $tanggal = $item->tanggal_transaksi
                    ? Carbon::parse($item->tanggal_transaksi)->format('d-m-Y')
                    : '-';

                $sheet->setCellValue(
                    'A' . $row,
                    $item->nomor_transaksi ?: '-'
                );

                $sheet->setCellValue(
                    'B' . $row,
                    $tanggal
                );

                $sheet->setCellValue(
                    'C' . $row,
                    $item->jenis_transaksi === 'masuk'
                        ? 'Return Masuk'
                        : 'Return Keluar'
                );

                $sheet->setCellValue(
                    'D' . $row,
                    $item->pangkalan?->nama_pangkalan ?? '-'
                );

                $sheet->setCellValue(
                    'E' . $row,
                    $item->supir ?: '-'
                );

                $sheet->setCellValue(
                    'F' . $row,
                    $item->kontak ?: '-'
                );

                $sheet->setCellValue(
                    'G' . $row,
                    $item->nomor_referensi ?: '-'
                );

                $sheet->setCellValue(
                    'H' . $row,
                    (int) $item->jumlah
                );

                $sheet->setCellValue(
                    'I' . $row,
                    $item->keterangan ?: '-'
                );

                // Storage::disk('public')->url() sudah menghasilkan URL.
                // Tidak perlu membungkusnya lagi dengan url().
                $urlDokumentasi = $item->dokumentasi
                    ? Storage::disk('public')->url($item->dokumentasi)
                    : '-';

                $sheet->setCellValue(
                    'J' . $row,
                    $urlDokumentasi
                );

                $row++;
            }

            /*
            |--------------------------------------------------------------------------
            | FORMAT TABEL
            |--------------------------------------------------------------------------
            */

            $lastRow = max(7, $row - 1);

            $sheet->getStyle('A7:J' . $lastRow)
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            if ($lastRow >= 8) {
                $sheet->getStyle('A8:J' . $lastRow)
                    ->getAlignment()
                    ->setVertical(Alignment::VERTICAL_TOP)
                    ->setWrapText(true);

                $sheet->getStyle('H8:H' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode('#,##0');
            }

            // Lebar kolom
            foreach (range('A', 'J') as $column) {
                $sheet->getColumnDimension($column)
                    ->setAutoSize(true);
            }

            // Tetapkan lebar kolom tertentu agar mudah dibaca.
            $sheet->getColumnDimension('A')->setAutoSize(false)->setWidth(22);
            $sheet->getColumnDimension('D')->setAutoSize(false)->setWidth(25);
            $sheet->getColumnDimension('I')->setAutoSize(false)->setWidth(35);
            $sheet->getColumnDimension('J')->setAutoSize(false)->setWidth(45);

            // Header tetap terlihat saat tabel digulir.
            $sheet->freezePane('A8');

            // Filter tabel.
            $sheet->setAutoFilter('A7:J' . $lastRow);

            /*
            |--------------------------------------------------------------------------
            | SIMPAN XLSX KE FILE SEMENTARA
            |--------------------------------------------------------------------------
            */

            $namaFile = 'laporan-return-' . now()->format('Y-m-d_H-i-s') . '.xlsx';

            $pathSementara = tempnam(
                sys_get_temp_dir(),
                'return_excel_'
            );

            if ($pathSementara === false) {
                throw new RuntimeException(
                    'Tidak dapat membuat file sementara untuk Excel.'
                );
            }

            $writer = new Xlsx($spreadsheet);
            $writer->save($pathSementara);

            if (
                !is_file($pathSementara) ||
                filesize($pathSementara) === 0
            ) {
                throw new RuntimeException(
                    'File Excel gagal dibuat atau berukuran kosong.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | DOWNLOAD FILE
            |--------------------------------------------------------------------------
            |
            | Bersihkan output buffer sebelum respons unduhan dikirim.
            | Ini membantu mencegah karakter tambahan di depan file XLSX.
            */

            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            return response()
                ->download(
                    $pathSementara,
                    $namaFile,
                    [
                        'Content-Type' =>
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'Cache-Control' => 'no-store, no-cache, must-revalidate',
                        'Pragma' => 'public',
                        'X-Content-Type-Options' => 'nosniff',
                    ]
                )
                ->deleteFileAfterSend(true);

        } catch (Throwable $e) {
            report($e);

            if (
                $pathSementara !== null &&
                is_file($pathSementara)
            ) {
                @unlink($pathSementara);
            }

            throw $e;

        } finally {
            $spreadsheet->disconnectWorksheets();
        }
    }
}
