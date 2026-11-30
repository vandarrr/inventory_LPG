<?php

namespace App\Http\Controllers;

use App\Models\NonSubsidiProduk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NonSubsidiProdukController extends Controller
{
    /**
     * Menampilkan daftar produk.
     */
    public function index()
    {
        $produks = NonSubsidiProduk::query()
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
            ->paginate(10);

        return view('non-subsidi.produk.index', compact('produks'));
    }

    /**
     * Form tambah produk.
     */
    public function create()
    {
        return view('non-subsidi.produk.create');
    }

    /**
     * Simpan produk baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_produk' => [
                'required',
                'string',
                'max:30',
                'unique:non_subsidi_produks,kode_produk',
            ],
            'nama_produk' => [
                'required',
                'string',
                'max:100',
            ],
            'ukuran_kg' => [
                'required',
                'integer',
                'min:1',
            ],
            'lead_time_hari' => [
                'required',
                'integer',
                'min:0',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
            'status' => [
                'required',
                'boolean',
            ],
        ], [
            'kode_produk.required' => 'Kode produk wajib diisi.',
            'kode_produk.unique' => 'Kode produk sudah digunakan.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'ukuran_kg.required' => 'Ukuran produk wajib diisi.',
            'ukuran_kg.min' => 'Ukuran produk minimal 1 Kg.',
            'lead_time_hari.required' => 'Lead time wajib diisi.',
            'lead_time_hari.integer' => 'Lead time harus berupa angka bulat.',
            'lead_time_hari.min' => 'Lead time tidak boleh kurang dari 0 hari.',
        ]);

        NonSubsidiProduk::create($validated);

        return redirect()
            ->route('non-subsidi.produk.index')
            ->with('success', 'Produk LPG Non-Subsidi berhasil ditambahkan.');
    }

    /**
     * Form edit produk.
     */
    public function edit(NonSubsidiProduk $produk)
    {
        return view('non-subsidi.produk.edit', compact('produk'));
    }

    /**
     * Perbarui produk.
     */
    public function update(Request $request, NonSubsidiProduk $produk)
    {
        $validated = $request->validate([
            'kode_produk' => [
                'required',
                'string',
                'max:30',
                Rule::unique('non_subsidi_produks', 'kode_produk')
                    ->ignore($produk->id),
            ],
            'nama_produk' => [
                'required',
                'string',
                'max:100',
            ],
            'ukuran_kg' => [
                'required',
                'integer',
                'min:1',
            ],
            'lead_time_hari' => [
                'required',
                'integer',
                'min:0',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
            'status' => [
                'required',
                'boolean',
            ],
        ], [
            'kode_produk.required' => 'Kode produk wajib diisi.',
            'kode_produk.unique' => 'Kode produk sudah digunakan.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'ukuran_kg.required' => 'Ukuran produk wajib diisi.',
            'ukuran_kg.min' => 'Ukuran produk minimal 1 Kg.',
            'lead_time_hari.required' => 'Lead time wajib diisi.',
            'lead_time_hari.integer' => 'Lead time harus berupa angka bulat.',
            'lead_time_hari.min' => 'Lead time tidak boleh kurang dari 0 hari.',
        ]);

        $produk->update($validated);

        return redirect()
            ->route('non-subsidi.produk.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    /**
     * Hapus produk jika belum memiliki transaksi atau permintaan.
     */
    public function destroy(NonSubsidiProduk $produk)
    {
        if ($produk->transaksis()->exists()) {
            return back()->with(
                'error',
                'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi.'
            );
        }

        if ($produk->permintaans()->exists()) {
            return back()->with(
                'error',
                'Produk tidak dapat dihapus karena sudah memiliki data permintaan pelanggan.'
            );
        }

        $produk->delete();

        return redirect()
            ->route('non-subsidi.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
