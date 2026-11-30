<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DataProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::orderBy('id')->first();

        return view('data-produk.index', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi_produk' => 'nullable|string|max:2000',
            'berat_bersih' => 'required|numeric|min:0.01',
            'jenis_produk' => 'required|string|max:100',
            'kemasan' => 'required|string|max:100',
            'satuan' => 'required|string|max:50',
            'harga_produk' => 'nullable|integer|min:0',
            'jenis_harga' => [
                'nullable',
                Rule::in(['beli', 'jual', 'acuan']),
            ],
            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],
        ]);

        // Harga dan jenis harga harus diisi bersama.
        if (
            ($validated['harga_produk'] ?? null) !== null
            && empty($validated['jenis_harga'])
        ) {
            return back()
                ->withErrors([
                    'jenis_harga' => 'Pilih jenis harga terlebih dahulu.',
                ])
                ->withInput();
        }

        if (empty($validated['harga_produk'])) {
            $validated['harga_produk'] = null;
            $validated['jenis_harga'] = null;
        }

        $produk->update($validated);

        toast()->success('Informasi produk berhasil diperbarui.');

        return redirect()->route('master-data.produk.index');
    }
}