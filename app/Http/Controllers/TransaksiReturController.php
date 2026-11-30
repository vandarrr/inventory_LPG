<?php

namespace App\Http\Controllers;

use App\Models\KartuStok;
use App\Models\TransaksiRetur;
use App\Models\TransaksiReturItem;
use App\Models\TransaksiReturn;
use App\Models\VarianProduk;
use App\Models\pangkalan;
use App\Exports\ReturnReportExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TransaksiReturController extends Controller
{
    public $pageTitle = 'Transaksi Retur';

    /*
    |--------------------------------------------------------------------------
    | SISTEM RETUR LAMA
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $pageTitle = $this->pageTitle;
        $search = request()->query('search');
        $perPage = request()->query('perPage') ?? 10;

        $query = TransaksiRetur::query();

        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where(
                    'nomor_retur',
                    'like',
                    '%' . $search . '%'
                )->orWhereHas('transaksi', function ($q) use ($search) {
                    $q->where(
                        'nomor_transaksi',
                        'like',
                        '%' . $search . '%'
                    )->orWhere(
                        'pengirim',
                        'like',
                        '%' . $search . '%'
                    );
                });
            });
        }

        $retur = $query->orderBy('created_at', 'DESC')
            ->paginate($perPage)
            ->appends(request()->query());

        return view(
            'transaksi-retur.index',
            compact('pageTitle', 'retur')
        );
    }

    public function create()
    {
        $pageTitle = $this->pageTitle;

        return view(
            'transaksi-retur.create',
            compact('pageTitle')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_transaksi' => ['required', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.nomor_sku' => ['required', 'string'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.sub_total' => ['required', 'numeric', 'min:0'],
            'items.*.harga' => ['required', 'numeric', 'min:0'],
        ]);

        $nomorTransaksi = $request->nomor_transaksi;
        $items = $request->items;
        $nomorRetur = TransaksiRetur::generateNomorRetur();
        $totalQty = array_sum(array_column($items, 'qty'));
        $totalHarga = array_sum(array_column($items, 'sub_total'));

        $transaksi = TransaksiRetur::create([
            'nomor_retur' => $nomorRetur,
            'nomor_transaksi' => $nomorTransaksi,
            'jumlah_barang' => $totalQty,
            'jumlah_harga' => $totalHarga,
            'petugas' => Auth::user()->name,
        ]);

        foreach ($items as $item) {
            $varian = VarianProduk::where(
                'nomor_sku',
                $item['nomor_sku']
            )->first();

            if (!$varian) {
                continue;
            }

            TransaksiReturItem::create([
                'transaksi_retur_id' => $transaksi->id,
                'produk' => $varian->produk->nama_produk,
                'varian' => $varian->nama_varian,
                'nomor_batch' => $item['nomor_batch'] ?? null,
                'nomor_sku' => $item['nomor_sku'],
                'qty' => $item['qty'],
                'sub_total' => $item['sub_total'],
                'harga' => $item['harga'],
                'note' => $item['note'] ?? null,
            ]);

            // Khusus sistem Retur lama.
            $varian->decrement('stok_varian', $item['qty']);

            KartuStok::create([
                'nomor_transaksi' => $nomorRetur,
                'jenis_transaksi' => 'retur',
                'nomor_sku' => $item['nomor_sku'],
                'jumlah_keluar' => $item['qty'],
                'stok_akhir' => $varian->stok_varian,
                'petugas' => Auth::user()->name,
            ]);
        }

        toast()->success('Transaksi Retur Berhasil Disimpan');

        return response()->json([
            'success' => true,
            'redirect_url' => route('transaksi-retur.create'),
        ]);
    }

    public function show($nomor_retur)
    {
        $pageTitle = 'Detail ' . $this->pageTitle;

        $transaksi = TransaksiRetur::with('transaksi', 'items')
            ->where('nomor_retur', $nomor_retur)
            ->firstOrFail();

        $transaksi->tanggal_retur = Carbon::parse(
            $transaksi->created_at
        )->locale('id')->translatedFormat('l, d F Y');

        $transaksi->jumlah_barang = $transaksi->items->sum('qty');

        return view(
            'transaksi-retur.show',
            compact('transaksi', 'pageTitle')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SISTEM RETURN BARU
    |--------------------------------------------------------------------------
    |
    | Stok Return = total Return Masuk - total Return Keluar.
    | Tidak menggunakan stok_varian atau KartuStok.
    |
    */

    /**
     * Daftar Return Masuk.
     */
    public function masuk()
    {
        $transaksi = TransaksiReturn::where(
            'jenis_transaksi',
            'masuk'
        )
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->paginate(15);

        return view(
            'return.transaksi-masuk.index',
            compact('transaksi')
        );
    }

    /**
     * Form tambah Return Masuk.
     */
    public function createMasuk()
    {
        $stokReturn = $this->hitungStokReturn();

        return view(
            'return.transaksi-masuk.create',
            compact('stokReturn')
        );
    }

    /**
     * Simpan Return Masuk.
     */
    public function storeMasuk(Request $request)
    {
        $validated = $request->validate([
            'tanggal_transaksi' => ['required', 'date'],
            'supir' => ['required', 'string', 'max:100'],
            'kontak' => ['required', 'string', 'max:30'],
            'nomor_referensi' => ['nullable', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string'],
            'dokumentasi' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $pathDokumentasi = null;

        try {
            if ($request->hasFile('dokumentasi')) {
                $pathDokumentasi = $request->file('dokumentasi')
                    ->store('dokumentasi/return/masuk', 'public');
            }

            $validated['nomor_transaksi'] =
                'RM-' . now()->format('YmdHis');

            $validated['jenis_transaksi'] = 'masuk';
            $validated['pangkalan_id'] = null;
            $validated['dokumentasi'] = $pathDokumentasi;

            TransaksiReturn::create($validated);
        } catch (\Throwable $e) {
            if ($pathDokumentasi) {
                Storage::disk('public')->delete($pathDokumentasi);
            }

            throw $e;
        }

        return redirect()
            ->route('return.transaksi-masuk.index')
            ->with(
                'success',
                'Transaksi Return Masuk berhasil disimpan.'
            );
    }

    /**
     * Detail Return Masuk.
     */
    public function showMasuk(TransaksiReturn $transaksiReturn)
    {
        abort_unless(
            $transaksiReturn->jenis_transaksi === 'masuk',
            404
        );

        return view(
            'return.transaksi-masuk.show',
            compact('transaksiReturn')
        );
    }

    /**
     * Hapus Return Masuk dari halaman Return Masuk.
     */
    public function destroyMasuk(TransaksiReturn $transaksiReturn)
    {
        abort_unless(
            $transaksiReturn->jenis_transaksi === 'masuk',
            404
        );

        $hasil = $this->hapusTransaksiReturn($transaksiReturn);

        if (!$hasil['success']) {
            return redirect()
                ->route('return.transaksi-masuk.index')
                ->with('error', $hasil['message']);
        }

        return redirect()
            ->route('return.transaksi-masuk.index')
            ->with(
                'success',
                'Transaksi Return Masuk berhasil dihapus.'
            );
    }

    /**
     * Daftar Return Keluar.
     */
    public function keluar()
    {
        $transaksi = TransaksiReturn::with('pangkalan')
            ->where('jenis_transaksi', 'keluar')
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->paginate(15);

        $stokReturn = $this->hitungStokReturn();

        return view(
            'return.transaksi-keluar.index',
            compact('transaksi', 'stokReturn')
        );
    }

    /**
     * Form tambah Return Keluar.
     */
    public function createKeluar()
    {
        $pangkalan = pangkalan::orderBy(
            'nama_pangkalan',
            'asc'
        )->get();

        $stokReturn = $this->hitungStokReturn();

        return view(
            'return.transaksi-keluar.create',
            compact('pangkalan', 'stokReturn')
        );
    }

    /**
     * Simpan Return Keluar dengan validasi stok.
     */
    public function storeKeluar(Request $request)
    {
        $validated = $request->validate([
            'tanggal_transaksi' => ['required', 'date'],
            'pangkalan_id' => [
                'required',
                'integer',
                'exists:pangkalans,id',
            ],
            'supir' => ['required', 'string', 'max:100'],
            'kontak' => ['required', 'string', 'max:30'],
            'nomor_referensi' => ['nullable', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string'],
            'dokumentasi' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $pathDokumentasi = null;

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                &$pathDokumentasi
            ) {
                /*
                 * Kunci transaksi Return yang tersedia sebelum
                 * memeriksa stok dan menyimpan transaksi keluar.
                 */
                TransaksiReturn::query()
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get(['id']);

                $stokReturn = $this->hitungStokReturn();

                if ((int) $validated['jumlah'] > $stokReturn) {
                    throw ValidationException::withMessages([
                        'jumlah' =>
                            'Stok Return tidak mencukupi. '
                            . 'Stok Return saat ini: '
                            . number_format(
                                $stokReturn,
                                0,
                                ',',
                                '.'
                            )
                            . ' tabung.',
                    ]);
                }

                if ($request->hasFile('dokumentasi')) {
                    $pathDokumentasi = $request->file('dokumentasi')
                        ->store(
                            'dokumentasi/return/keluar',
                            'public'
                        );
                }

                $data = $validated;

                $data['nomor_transaksi'] =
                    'RK-' . now()->format('YmdHis');

                $data['jenis_transaksi'] = 'keluar';
                $data['dokumentasi'] = $pathDokumentasi;

                TransaksiReturn::create($data);
            }, 3);
        } catch (\Throwable $e) {
            if ($pathDokumentasi) {
                Storage::disk('public')->delete($pathDokumentasi);
            }

            throw $e;
        }

        return redirect()
            ->route('return.transaksi-keluar.index')
            ->with(
                'success',
                'Transaksi Return Keluar berhasil disimpan.'
            );
    }

    /**
     * Detail Return Keluar.
     */
    public function showKeluar($id)
    {
        $transaksiReturn = TransaksiReturn::with('pangkalan')
            ->where('jenis_transaksi', 'keluar')
            ->findOrFail($id);

        return view(
            'return.transaksi-keluar.show',
            compact('transaksiReturn')
        );
    }

    
/*
|--------------------------------------------------------------------------
| EDIT DAN UPDATE RETURN MASUK
|--------------------------------------------------------------------------
*/

public function editMasuk(TransaksiReturn $transaksiReturn)
{
    abort_unless(
        $transaksiReturn->jenis_transaksi === 'masuk',
        404
    );

    return view(
        'return.transaksi-masuk.edit',
        compact('transaksiReturn')
    );
}

public function updateMasuk(
    Request $request,
    TransaksiReturn $transaksiReturn
) {
    abort_unless(
        $transaksiReturn->jenis_transaksi === 'masuk',
        404
    );

    $validated = $request->validate([
        'tanggal_transaksi' => ['required', 'date'],
        'supir' => ['required', 'string', 'max:100'],
        'kontak' => ['required', 'string', 'max:30'],
        'nomor_referensi' => ['nullable', 'string', 'max:100'],
        'jumlah' => ['required', 'integer', 'min:1'],
        'keterangan' => ['nullable', 'string'],
        'dokumentasi' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ],
    ]);

    $pathBaru = null;
    $pathLama = $transaksiReturn->dokumentasi;

    try {
        if ($request->hasFile('dokumentasi')) {
            $pathBaru = $request->file('dokumentasi')
                ->store('dokumentasi/return/masuk', 'public');
        }

        DB::transaction(function () use (
            $transaksiReturn,
            $validated,
            $pathBaru,
            $pathLama
        ) {
            // Kunci transaksi yang tersedia sebelum menghitung stok.
            TransaksiReturn::query()
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            $transaksi = TransaksiReturn::whereKey(
                $transaksiReturn->id
            )->firstOrFail();

            abort_unless(
                $transaksi->jenis_transaksi === 'masuk',
                404
            );

            $totalMasuk = (int) TransaksiReturn::where(
                'jenis_transaksi',
                'masuk'
            )->sum('jumlah');

            $totalKeluar = (int) TransaksiReturn::where(
                'jenis_transaksi',
                'keluar'
            )->sum('jumlah');

            // Ganti jumlah lama dengan jumlah baru.
            $stokSetelahUpdate =
                $totalMasuk
                - (int) $transaksi->jumlah
                + (int) $validated['jumlah']
                - $totalKeluar;

            if ($stokSetelahUpdate < 0) {
                throw ValidationException::withMessages([
                    'jumlah' =>
                        'Perubahan ditolak. Stok Return akan menjadi '
                        . number_format(
                            $stokSetelahUpdate,
                            0,
                            ',',
                            '.'
                        )
                        . ' tabung. Kurangi jumlah Return Keluar '
                        . 'atau periksa transaksi terkait terlebih dahulu.',
                ]);
            }

            $data = $validated;

            // Nomor transaksi dan jenis transaksi tidak berubah.
            unset(
                $data['nomor_transaksi'],
                $data['jenis_transaksi'],
                $data['pangkalan_id']
            );

            if ($pathBaru) {
                $data['dokumentasi'] = $pathBaru;
            } else {
                $data['dokumentasi'] = $pathLama;
            }

            $transaksi->update($data);
        }, 3);
    } catch (ValidationException $e) {
        if ($pathBaru) {
            Storage::disk('public')->delete($pathBaru);
        }

        return back()
            ->withErrors($e->errors())
            ->withInput();
    } catch (\Throwable $e) {
        if ($pathBaru) {
            Storage::disk('public')->delete($pathBaru);
        }

        throw $e;
    }

    if ($pathBaru && $pathLama) {
        Storage::disk('public')->delete($pathLama);
    }

    return redirect()
        ->route('return.transaksi-masuk.show', $transaksiReturn->id)
        ->with('success', 'Transaksi Return Masuk berhasil diperbarui.');
}


/*
|--------------------------------------------------------------------------
| EDIT DAN UPDATE RETURN KELUAR
|--------------------------------------------------------------------------
*/

public function editKeluar(TransaksiReturn $transaksiReturn)
{
    abort_unless(
        $transaksiReturn->jenis_transaksi === 'keluar',
        404
    );

    $transaksiReturn->load('pangkalan');

    $pangkalan = pangkalan::orderBy(
        'nama_pangkalan',
        'asc'
    )->get();

    return view(
        'return.transaksi-keluar.edit',
        compact('transaksiReturn', 'pangkalan')
    );
}

public function updateKeluar(
    Request $request,
    TransaksiReturn $transaksiReturn
) {
    abort_unless(
        $transaksiReturn->jenis_transaksi === 'keluar',
        404
    );

    $validated = $request->validate([
        'tanggal_transaksi' => ['required', 'date'],
        'pangkalan_id' => [
            'required',
            'integer',
            'exists:pangkalans,id',
        ],
        'supir' => ['required', 'string', 'max:100'],
        'kontak' => ['required', 'string', 'max:30'],
        'nomor_referensi' => ['nullable', 'string', 'max:100'],
        'jumlah' => ['required', 'integer', 'min:1'],
        'keterangan' => ['nullable', 'string'],
        'dokumentasi' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ],
    ]);

    $pathBaru = null;
    $pathLama = $transaksiReturn->dokumentasi;

    try {
        if ($request->hasFile('dokumentasi')) {
            $pathBaru = $request->file('dokumentasi')
                ->store('dokumentasi/return/keluar', 'public');
        }

        DB::transaction(function () use (
            $transaksiReturn,
            $validated,
            $pathBaru,
            $pathLama
        ) {
            TransaksiReturn::query()
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            $transaksi = TransaksiReturn::whereKey(
                $transaksiReturn->id
            )->firstOrFail();

            abort_unless(
                $transaksi->jenis_transaksi === 'keluar',
                404
            );

            $totalMasuk = (int) TransaksiReturn::where(
                'jenis_transaksi',
                'masuk'
            )->sum('jumlah');

            $totalKeluar = (int) TransaksiReturn::where(
                'jenis_transaksi',
                'keluar'
            )->sum('jumlah');

            /*
             * Keluarkan jumlah transaksi yang sedang diedit
             * dari total keluar, kemudian cek jumlah penggantinya.
             */
            $stokTersedia =
                $totalMasuk
                - ($totalKeluar - (int) $transaksi->jumlah);

            if ((int) $validated['jumlah'] > $stokTersedia) {
                throw ValidationException::withMessages([
                    'jumlah' =>
                        'Perubahan ditolak. Stok yang tersedia untuk '
                        . 'transaksi ini hanya '
                        . number_format(
                            max(0, $stokTersedia),
                            0,
                            ',',
                            '.'
                        )
                        . ' tabung.',
                ]);
            }

            $data = $validated;

            // Pertahankan nomor dan jenis transaksi.
            unset(
                $data['nomor_transaksi'],
                $data['jenis_transaksi']
            );

            $data['dokumentasi'] = $pathBaru ?: $pathLama;

            $transaksi->update($data);
        }, 3);
    } catch (ValidationException $e) {
        if ($pathBaru) {
            Storage::disk('public')->delete($pathBaru);
        }

        return back()
            ->withErrors($e->errors())
            ->withInput();
    } catch (\Throwable $e) {
        if ($pathBaru) {
            Storage::disk('public')->delete($pathBaru);
        }

        throw $e;
    }

    if ($pathBaru && $pathLama) {
        Storage::disk('public')->delete($pathLama);
    }

    return redirect()
        ->route('return.transaksi-keluar.show', $transaksiReturn->id)
        ->with('success', 'Transaksi Return Keluar berhasil diperbarui.');
}


    /**
     * Hapus Return Keluar dari halaman Return Keluar.
     */
    public function destroyKeluar(TransaksiReturn $transaksiReturn)
    {
        abort_unless(
            $transaksiReturn->jenis_transaksi === 'keluar',
            404
        );

        $hasil = $this->hapusTransaksiReturn($transaksiReturn);

        if (!$hasil['success']) {
            return redirect()
                ->route('return.transaksi-keluar.index')
                ->with('error', $hasil['message']);
        }

        return redirect()
            ->route('return.transaksi-keluar.index')
            ->with(
                'success',
                'Transaksi Return Keluar berhasil dihapus.'
            );
    }

    
/**
 * Unduh PDF detail Return Masuk.
 */
public function pdfMasuk(TransaksiReturn $transaksiReturn)
{
    abort_unless(
        $transaksiReturn->jenis_transaksi === 'masuk',
        404
    );

    $pdf = Pdf::loadView('return.pdf.detail', [
        'transaksiReturn' => $transaksiReturn,
        'judul' => 'Detail Return Masuk',
        'jenis' => 'RETURN MASUK',
        'warna' => '#198754',
    ])->setPaper('a4', 'portrait');

    return $pdf->download(
        'return-masuk-' .
        $transaksiReturn->nomor_transaksi .
        '.pdf'
    );
}

/**
 * Unduh PDF detail Return Keluar.
 */
    public function pdfKeluar(TransaksiReturn $transaksiReturn)
    {
        abort_unless(
            $transaksiReturn->jenis_transaksi === 'keluar',
            404
        );

        $transaksiReturn->load('pangkalan');

        $pdf = Pdf::loadView('return.pdf.detail', [
            'transaksiReturn' => $transaksiReturn,
            'judul' => 'Detail Return Keluar',
            'jenis' => 'RETURN KELUAR',
            'warna' => '#dc3545',
        ])->setPaper('a4', 'portrait');

        return $pdf->download(
            'return-keluar-' .
            $transaksiReturn->nomor_transaksi .
            '.pdf'
        );
    }


    /**
     * Hitung stok Return berdasarkan transaksi yang tersimpan.
     */
    private function hitungStokReturn(): int
    {
        $stokMasuk = TransaksiReturn::where(
            'jenis_transaksi',
            'masuk'
        )->sum('jumlah');

        $stokKeluar = TransaksiReturn::where(
            'jenis_transaksi',
            'keluar'
        )->sum('jumlah');

        return (int) $stokMasuk - (int) $stokKeluar;
    }

    /*
    |--------------------------------------------------------------------------
    | HISTORY RETURN
    |--------------------------------------------------------------------------
    */

    /**
     * History gabungan Return Masuk dan Return Keluar.
     */
    public function history(Request $request)
    {
        $baseQuery = TransaksiReturn::with('pangkalan');

        if ($request->filled('tanggal_awal')) {
            $baseQuery->whereDate(
                'tanggal_transaksi',
                '>=',
                $request->tanggal_awal
            );
        }

        if ($request->filled('tanggal_akhir')) {
            $baseQuery->whereDate(
                'tanggal_transaksi',
                '<=',
                $request->tanggal_akhir
            );
        }

        if ($request->filled('supir')) {
            $baseQuery->where(
                'supir',
                'like',
                '%' . $request->supir . '%'
            );
        }

        if ($request->filled('pangkalan_id')) {
            $baseQuery->where(
                'pangkalan_id',
                $request->pangkalan_id
            );
        }

        // Ringkasan berdasarkan filter tanggal, supir, dan pangkalan.
        $totalMasuk = (clone $baseQuery)
            ->where('jenis_transaksi', 'masuk')
            ->sum('jumlah');

        $totalKeluar = (clone $baseQuery)
            ->where('jenis_transaksi', 'keluar')
            ->sum('jumlah');

        // Filter jenis transaksi berlaku pada daftar.
        $query = clone $baseQuery;

        if ($request->filled('jenis_transaksi')) {
            $query->where(
                'jenis_transaksi',
                $request->jenis_transaksi
            );
        }

        $transaksi = (clone $query)
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $transaksiCetak = (clone $query)
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->get();

        $pangkalan = pangkalan::orderBy(
            'nama_pangkalan',
            'asc'
        )->get();

        return view(
            'return.history.index',
            compact(
                'transaksi',
                'transaksiCetak',
                'pangkalan',
                'totalMasuk',
                'totalKeluar'
            )
        );
    }

    /**
     * Hapus transaksi Return dari halaman History.
     */
    public function destroyHistory($id)
    {
        $transaksiReturn = TransaksiReturn::findOrFail($id);

        $hasil = $this->hapusTransaksiReturn($transaksiReturn);

        if (!$hasil['success']) {
            return redirect()
                ->route('return.history.index')
                ->with('error', $hasil['message']);
        }

        return redirect()
            ->route('return.history.index')
            ->with(
                'success',
                'Transaksi berhasil dihapus dari History Return.'
            );
    }

    /**
     * Helper penghapusan transaksi Return.
     *
     * Return Masuk tidak boleh dihapus jika membuat stok negatif.
     * Semua halaman penghapusan harus menggunakan helper ini.
     */
    private function hapusTransaksiReturn(
        TransaksiReturn $transaksiReturn
    ): array {
        $pathDokumentasi = null;

        try {
            DB::transaction(function () use (
                $transaksiReturn,
                &$pathDokumentasi
            ) {
                /*
                 * Kunci baris transaksi Return yang tersedia
                 * sebelum menghitung stok.
                 */
                TransaksiReturn::query()
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get(['id']);

                // Ambil ulang data dari database.
                $transaksi = TransaksiReturn::whereKey(
                    $transaksiReturn->id
                )->firstOrFail();

                $pathDokumentasi = $transaksi->dokumentasi;

                if ($transaksi->jenis_transaksi === 'masuk') {
                    $totalMasuk = (int) TransaksiReturn::where(
                        'jenis_transaksi',
                        'masuk'
                    )->sum('jumlah');

                    $totalKeluar = (int) TransaksiReturn::where(
                        'jenis_transaksi',
                        'keluar'
                    )->sum('jumlah');

                    /*
                     * Stok setelah penghapusan:
                     * total masuk - transaksi masuk yang dihapus
                     * - total keluar.
                     */
                    $stokSetelahHapus =
                        $totalMasuk
                        - (int) $transaksi->jumlah
                        - $totalKeluar;

                    if ($stokSetelahHapus < 0) {
                        throw ValidationException::withMessages([
                            'transaksi' =>
                                'Return Masuk tidak dapat dihapus '
                                . 'karena stok Return akan menjadi '
                                . number_format(
                                    $stokSetelahHapus,
                                    0,
                                    ',',
                                    '.'
                                )
                                . ' tabung. Periksa atau hapus '
                                . 'transaksi Return Keluar terlebih '
                                . 'dahulu.',
                        ]);
                    }
                }

                // Hapus data hanya setelah validasi berhasil.
                $transaksi->delete();
            }, 3);
        } catch (ValidationException $e) {
            return [
                'success' => false,
                'message' => collect($e->errors())
                    ->flatten()
                    ->first() ?? 'Transaksi tidak dapat dihapus.',
            ];
        }

        /*
         * Hapus foto setelah transaksi database berhasil.
         * Jika validasi gagal, foto tidak ikut terhapus.
         */
        if ($pathDokumentasi) {
            Storage::disk('public')->delete($pathDokumentasi);
        }

        return [
            'success' => true,
            'message' => 'Transaksi berhasil dihapus.',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | CLEAN DATA LAMA
    |--------------------------------------------------------------------------
    */

    public function clean()
    {
        return response()->json([
            'success' => false,
            'message' =>
                'Fitur pembersihan otomatis data retur lama sudah tidak digunakan.',
        ], 410);
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT EXCEL
    |--------------------------------------------------------------------------
    */

    public function exportExcel(Request $request)
    {
        $filters = $request->only([
            'tanggal_awal',
            'tanggal_akhir',
            'jenis_transaksi',
            'supir',
            'pangkalan_id',
        ]);

        return (new ReturnReportExport())->download($filters);
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT PDF
    |--------------------------------------------------------------------------
    */

    public function exportPdf(Request $request)
    {
        $query = TransaksiReturn::with('pangkalan');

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

        if ($request->filled('jenis_transaksi')) {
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

        $transaksi = (clone $query)
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->get();

        $totalMasuk = (clone $query)
            ->where('jenis_transaksi', 'masuk')
            ->sum('jumlah');

        $totalKeluar = (clone $query)
            ->where('jenis_transaksi', 'keluar')
            ->sum('jumlah');

        $pdf = Pdf::loadView('return.history.pdf', [
            'transaksi' => $transaksi,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'filters' => $request->only([
                'tanggal_awal',
                'tanggal_akhir',
                'jenis_transaksi',
                'supir',
                'pangkalan_id',
            ]),
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-return-' . now()->format('Y-m-d_H-i-s') . '.pdf'
        );
    }
}
