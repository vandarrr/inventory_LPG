<?php

namespace App\Http\Controllers;

use App\Models\NonSubsidiProduk;
use App\Models\NonSubsidiTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class NonSubsidiBarangMasukController extends Controller
{
    /**
     * Menampilkan riwayat barang masuk.
     */
    public function index(Request $request)
    {
        $query = NonSubsidiTransaksi::with('produk')
            ->where('jenis_transaksi', 'masuk');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal_transaksi',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'tanggal_transaksi',
                '<=',
                $request->tanggal_akhir
            );
        }

        if ($request->filled('produk_id')) {
            $query->where(
                'non_subsidi_produk_id',
                $request->produk_id
            );
        }

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_transaksi', 'like', "%{$keyword}%")
                    ->orWhere('pihak_nama', 'like', "%{$keyword}%")
                    ->orWhere('referensi', 'like', "%{$keyword}%");
            });
        }

        $transaksis = $query
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $produks = NonSubsidiProduk::where('status', true)
            ->orderBy('ukuran_kg')
            ->get();

        $totalTransaksi = (clone $query)->count();
        $totalTabung = (clone $query)->sum('jumlah');

        return view('non-subsidi.barang-masuk.index', compact(
            'transaksis',
            'produks',
            'totalTransaksi',
            'totalTabung'
        ));
    }

    /**
     * Form transaksi barang masuk.
     */
    public function create()
    {
        $produks = NonSubsidiProduk::where('status', true)
            ->orderBy('ukuran_kg')
            ->get();

        return view('non-subsidi.barang-masuk.create', compact('produks'));
    }

    /**
     * Menyimpan transaksi barang masuk.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'non_subsidi_produk_id' => [
                'required',
                'exists:non_subsidi_produks,id',
            ],
            'tanggal_transaksi' => [
                'required',
                'date',
            ],
            'jumlah' => [
                'required',
                'integer',
                'min:1',
            ],
            'pihak_nama' => [
                'required',
                'string',
                'max:150',
            ],
            'pihak_kontak' => [
                'nullable',
                'string',
                'max:30',
            ],
            'referensi' => [
                'nullable',
                'string',
                'max:100',
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
            'dokumentasi' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ], [
            'non_subsidi_produk_id.required' => 'Pilih produk terlebih dahulu.',
            'non_subsidi_produk_id.exists' => 'Produk tidak ditemukan.',
            'tanggal_transaksi.required' => 'Tanggal transaksi wajib diisi.',
            'jumlah.required' => 'Jumlah barang wajib diisi.',
            'jumlah.min' => 'Jumlah barang minimal 1 tabung.',
            'pihak_nama.required' => 'Nama supplier wajib diisi.',
            'dokumentasi.image' => 'Dokumentasi harus berupa gambar.',
            'dokumentasi.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'dokumentasi.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $produk = NonSubsidiProduk::findOrFail(
            $validated['non_subsidi_produk_id']
        );

        if (!$produk->status) {
            return back()
                ->withInput()
                ->with('error', 'Produk sedang nonaktif dan tidak dapat digunakan.');
        }

        DB::transaction(function () use ($validated, $request) {

            // Nomor transaksi berdasarkan tanggal dan ID berikutnya.
            $nextId = (NonSubsidiTransaksi::max('id') ?? 0) + 1;

            $nomorTransaksi = 'NS-MASUK-'
                . date('Ymd', strtotime($validated['tanggal_transaksi']))
                . '-'
                . str_pad($nextId, 6, '0', STR_PAD_LEFT);

            $pathDokumentasi = null;

            if ($request->hasFile('dokumentasi')) {
                $pathDokumentasi = $request->file('dokumentasi')
                    ->store('non-subsidi/barang-masuk', 'public');
            }

            NonSubsidiTransaksi::create([
                'nomor_transaksi' => $nomorTransaksi,
                'non_subsidi_produk_id' => $validated['non_subsidi_produk_id'],
                'jenis_transaksi' => 'masuk',
                'tanggal_transaksi' => $validated['tanggal_transaksi'],
                'jumlah' => $validated['jumlah'],
                'pihak_nama' => $validated['pihak_nama'],
                'pihak_kontak' => $validated['pihak_kontak'] ?? null,
                'referensi' => $validated['referensi'] ?? null,
                'keterangan' => $validated['keterangan'] ?? null,
                'dokumentasi' => $pathDokumentasi,
            ]);
        });

        return redirect()
            ->route('non-subsidi.barang-masuk.index')
            ->with('success', 'Transaksi barang masuk berhasil disimpan.');
    }
}
