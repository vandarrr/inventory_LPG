<?php

namespace App\Http\Controllers;

use App\Models\pangkalan;
use Illuminate\Http\Request;

class DataPangkalanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pangkalans = pangkalan::latest()->paginate(10);

        return view(
            'pangkalan.index',
            compact('pangkalans')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('master-data.pangkalan.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_pangkalan' => 'required|unique:pangkalans,kode_pangkalan',
            'nama_pangkalan' => 'required|string|max:255',
            'pemilik' => 'required|string|max:255',
            'alamat' => 'required',
            'kelurahan' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kota' => 'nullable|string|max:255',
            'no_hp' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'kuota_3kg' => 'nullable|integer|min:0',
            'kuota_55kg' => 'nullable|integer|min:0',
            'kuota_12kg' => 'nullable|integer|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        pangkalan::create($validated);

        return redirect()
            ->route('master-data.pangkalan.index')
            ->with('success', 'Data pangkalan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return redirect()->route('master-data.pangkalan.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return redirect()->route('master-data.pangkalan.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $pangkalan = pangkalan::findOrFail($id);

        $validated = $request->validate([
            'kode_pangkalan' => 'required|unique:pangkalans,kode_pangkalan,' . $id,
            'nama_pangkalan' => 'required|string|max:255',
            'pemilik' => 'required|string|max:255',
            'alamat' => 'required',
            'kelurahan' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kota' => 'nullable|string|max:255',
            'no_hp' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'kuota_3kg' => 'nullable|integer|min:0',
            'kuota_55kg' => 'nullable|integer|min:0',
            'kuota_12kg' => 'nullable|integer|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $pangkalan->update($validated);

        return redirect()
            ->route('master-data.pangkalan.index')
            ->with('success', 'Data pangkalan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pangkalan = pangkalan::findOrFail($id);

        $pangkalan->delete();

        return redirect()
            ->route('master-data.pangkalan.index')
            ->with('success', 'Data pangkalan berhasil dihapus.');
    }
}