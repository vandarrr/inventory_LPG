<?php

namespace App\Http\Controllers;

use App\Models\NonSubsidiProduk;
use App\Models\NonSubsidiTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class NonSubsidiBarangKeluarController extends Controller
{
    /**
     * Menampilkan riwayat barang keluar.
     */
    public function index(Request $request)
    {
        $query = NonSubsidiTransaksi::with([
            'produk',
            'permintaan',
        ])->where('jenis_transaksi', 'keluar');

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

        $totalTransaksi = (clone $query)->count();
        $totalTabung = (clone $query)->sum('jumlah');

        $transaksis = $query
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $produks = NonSubsidiProduk::where('status', true)
            ->orderBy('ukuran_kg')
            ->get();

        return view('non-subsidi.barang-keluar.index', compact(
            'transaksis',
            'produks',
            'totalTransaksi',
            'totalTabung'
        ));
    }

    /**
     * Form tambah transaksi barang keluar.
     */
    public function create()
    {
        $produks = NonSubsidiProduk::where('status', true)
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
            ->get();

        $submissionToken = (string) Str::uuid();

        return view('non-subsidi.barang-keluar.create', compact(
            'produks',
            'submissionToken'
        ));
    }

    /**
     * Menyimpan transaksi barang keluar manual.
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
            'submission_token' => [
                'required',
                'uuid',
                Rule::unique('non_subsidi_transaksis', 'submission_token'),
            ],
        ], [
            'non_subsidi_produk_id.required' => 'Pilih produk terlebih dahulu.',
            'non_subsidi_produk_id.exists' => 'Produk tidak ditemukan.',
            'tanggal_transaksi.required' => 'Tanggal transaksi wajib diisi.',
            'jumlah.required' => 'Jumlah barang wajib diisi.',
            'jumlah.min' => 'Jumlah barang minimal 1 tabung.',
            'pihak_nama.required' => 'Nama pelanggan atau penerima wajib diisi.',
            'dokumentasi.image' => 'Dokumentasi harus berupa gambar.',
            'dokumentasi.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'dokumentasi.max' => 'Ukuran gambar maksimal 5 MB.',
            'submission_token.required' => 'Token formulir tidak ditemukan. Silakan muat ulang halaman.',
            'submission_token.unique' => 'Formulir ini sudah pernah dikirim. Silakan periksa riwayat transaksi.',
        ]);

        $pathDokumentasi = null;

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                &$pathDokumentasi
            ) {
                $produk = NonSubsidiProduk::whereKey(
                    $validated['non_subsidi_produk_id']
                )->lockForUpdate()->firstOrFail();

                if (!$produk->status) {
                    throw ValidationException::withMessages([
                        'non_subsidi_produk_id' =>
                            'Produk sedang nonaktif dan tidak dapat digunakan.',
                    ]);
                }

                $totalMasuk = (int) $produk->transaksis()
                    ->where('jenis_transaksi', 'masuk')
                    ->sum('jumlah');

                $totalKeluar = (int) $produk->transaksis()
                    ->where('jenis_transaksi', 'keluar')
                    ->sum('jumlah');

                $stokTersedia = $totalMasuk - $totalKeluar;
                $jumlahKeluar = (int) $validated['jumlah'];

                if ($jumlahKeluar > $stokTersedia) {
                    throw ValidationException::withMessages([
                        'jumlah' => sprintf(
                            'Stok tidak mencukupi. Stok tersedia %s tabung, sedangkan jumlah yang diminta %s tabung.',
                            number_format($stokTersedia, 0, ',', '.'),
                            number_format($jumlahKeluar, 0, ',', '.')
                        ),
                    ]);
                }

                if ($request->hasFile('dokumentasi')) {
                    $pathDokumentasi = $request->file('dokumentasi')
                        ->store('non-subsidi/barang-keluar', 'public');
                }

                $nomorTransaksi = 'NS-KELUAR-'
                    . date('Ymd', strtotime($validated['tanggal_transaksi']))
                    . '-'
                    . strtoupper(Str::random(6));

                NonSubsidiTransaksi::create([
                    'nomor_transaksi' => $nomorTransaksi,
                    'non_subsidi_produk_id' => $validated['non_subsidi_produk_id'],
                    'non_subsidi_permintaan_id' => null,
                    'submission_token' => $validated['submission_token'],
                    'jenis_transaksi' => 'keluar',
                    'tanggal_transaksi' => $validated['tanggal_transaksi'],
                    'jumlah' => $jumlahKeluar,
                    'pihak_nama' => $validated['pihak_nama'],
                    'pihak_kontak' => $validated['pihak_kontak'] ?? null,
                    'referensi' => $validated['referensi'] ?? null,
                    'keterangan' => $validated['keterangan'] ?? null,
                    'dokumentasi' => $pathDokumentasi,
                ]);
            });
        } catch (\Throwable $e) {
            if ($pathDokumentasi) {
                Storage::disk('public')->delete($pathDokumentasi);
            }

            throw $e;
        }

        return redirect()
            ->route('non-subsidi.barang-keluar.index')
            ->with('success', 'Transaksi barang keluar berhasil disimpan.');
    }

    /**
     * Form edit transaksi barang keluar.
     */
    public function edit(NonSubsidiTransaksi $transaksi)
    {
        abort_if(
            $transaksi->jenis_transaksi !== 'keluar',
            404
        );

        $transaksi->load([
            'produk',
            'permintaan',
        ]);

        // Sertakan produk aktif dan produk lama transaksi,
        // meskipun produk lama sekarang sudah nonaktif.
        $produks = NonSubsidiProduk::where('status', true)
            ->orWhere('id', $transaksi->non_subsidi_produk_id)
            ->orderBy('ukuran_kg')
            ->get();

        $jumlahTransaksiPermintaan = $transaksi->permintaan
            ? $transaksi->permintaan->transaksis()
                ->where('jenis_transaksi', 'keluar')
                ->count()
            : 0;

        return view('non-subsidi.barang-keluar.edit', compact(
            'transaksi',
            'produks',
            'jumlahTransaksiPermintaan'
        ));
    }

    /**
     * Memperbarui transaksi barang keluar.
     */
    public function update(Request $request, NonSubsidiTransaksi $transaksi)
    {
        abort_if(
            $transaksi->jenis_transaksi !== 'keluar',
            404
        );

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
            'pihak_nama.required' => 'Nama pelanggan atau penerima wajib diisi.',
            'dokumentasi.image' => 'Dokumentasi harus berupa gambar.',
            'dokumentasi.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'dokumentasi.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $pathDokumentasiBaru = null;
        $pathDokumentasiLama = $transaksi->dokumentasi;

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                $transaksi,
                &$pathDokumentasiBaru
            ) {
                // Kunci ulang transaksi untuk mencegah perubahan bersamaan.
                $dataTransaksi = NonSubsidiTransaksi::whereKey($transaksi->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($dataTransaksi->jenis_transaksi !== 'keluar') {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Transaksi ini bukan transaksi barang keluar.',
                    ]);
                }

                $permintaan = $dataTransaksi->permintaan()
                    ->lockForUpdate()
                    ->first();

                $produkLamaId = (int) $dataTransaksi->non_subsidi_produk_id;
                $produkBaruId = (int) $validated['non_subsidi_produk_id'];
                $jumlahBaru = (int) $validated['jumlah'];

                // Produk transaksi dari permintaan dapat diganti hanya
                // jika belum memiliki transaksi pemenuhan lainnya.
                if (
                    $permintaan &&
                    $produkLamaId !== $produkBaruId
                ) {
                    $jumlahTransaksiTerkait = $permintaan->transaksis()
                        ->where('jenis_transaksi', 'keluar')
                        ->count();

                    if ($jumlahTransaksiTerkait > 1) {
                        throw ValidationException::withMessages([
                            'non_subsidi_produk_id' =>
                                'Produk tidak dapat diganti karena permintaan ini memiliki beberapa transaksi pemenuhan.',
                        ]);
                    }
                }

                // Kunci semua produk terkait dalam urutan ID yang konsisten.
                $produkIds = array_unique([
                    $produkLamaId,
                    $produkBaruId,
                ]);

                sort($produkIds);

                $produkTerkunci = NonSubsidiProduk::whereIn('id', $produkIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $produkBaru = $produkTerkunci->get($produkBaruId);

                if (!$produkBaru) {
                    throw ValidationException::withMessages([
                        'non_subsidi_produk_id' => 'Produk tidak ditemukan.',
                    ]);
                }

                if (
                    !$produkBaru->status &&
                    $produkBaruId !== $produkLamaId
                ) {
                    throw ValidationException::withMessages([
                        'non_subsidi_produk_id' =>
                            'Produk tujuan sedang nonaktif.',
                    ]);
                }

                // Hitung stok produk baru dengan mengecualikan transaksi
                // yang sedang diedit dari total barang keluar.
                $totalMasuk = (int) $produkBaru->transaksis()
                    ->where('jenis_transaksi', 'masuk')
                    ->sum('jumlah');

                $totalKeluarLain = (int) $produkBaru->transaksis()
                    ->where('jenis_transaksi', 'keluar')
                    ->where('id', '!=', $dataTransaksi->id)
                    ->sum('jumlah');

                $stokTersedia = $totalMasuk - $totalKeluarLain;

                if ($jumlahBaru > $stokTersedia) {
                    throw ValidationException::withMessages([
                        'jumlah' => sprintf(
                            'Stok tidak mencukupi. Stok yang dapat digunakan untuk transaksi ini %s tabung.',
                            number_format($stokTersedia, 0, ',', '.')
                        ),
                    ]);
                }

                // Jika berasal dari permintaan, pastikan total pemenuhan
                // setelah diedit tidak melebihi jumlah yang diminta.
                if ($permintaan) {
                    $totalTransaksiLain = (int) $permintaan->transaksis()
                        ->where('jenis_transaksi', 'keluar')
                        ->where('id', '!=', $dataTransaksi->id)
                        ->sum('jumlah');

                    if (
                        $totalTransaksiLain + $jumlahBaru >
                        (int) $permintaan->jumlah_diminta
                    ) {
                        $sisaYangDapatDiedit = max(
                            0,
                            (int) $permintaan->jumlah_diminta - $totalTransaksiLain
                        );

                        throw ValidationException::withMessages([
                            'jumlah' =>
                                "Jumlah melebihi sisa yang dapat dialokasikan. Maksimal {$sisaYangDapatDiedit} tabung.",
                        ]);
                    }

                    // Jika hanya ada satu transaksi pemenuhan,
                    // produk permintaan boleh mengikuti produk transaksi.
                    if ($produkLamaId !== $produkBaruId) {
                        $permintaan->non_subsidi_produk_id = $produkBaruId;
                    }
                }

                // Simpan dokumentasi baru jika admin mengunggah file.
                if ($request->hasFile('dokumentasi')) {
                    $pathDokumentasiBaru = $request->file('dokumentasi')
                        ->store('non-subsidi/barang-keluar', 'public');
                }

                $dataTransaksi->update([
                    'non_subsidi_produk_id' => $produkBaruId,
                    'tanggal_transaksi' => $validated['tanggal_transaksi'],
                    'jumlah' => $jumlahBaru,
                    'pihak_nama' => $validated['pihak_nama'],
                    'pihak_kontak' => $validated['pihak_kontak'] ?? null,
                    'referensi' => $validated['referensi'] ?? null,
                    'keterangan' => $validated['keterangan'] ?? null,
                    'dokumentasi' => $pathDokumentasiBaru
                        ?? $dataTransaksi->dokumentasi,
                ]);

                // Hitung ulang jumlah terpenuhi berdasarkan seluruh
                // transaksi yang memiliki relasi ke permintaan ini.
                if ($permintaan) {
                    $totalTerpenuhi = (int) $permintaan->transaksis()
                        ->where('jenis_transaksi', 'keluar')
                        ->sum('jumlah');

                    $permintaan->jumlah_terpenuhi = $totalTerpenuhi;

                    if ($totalTerpenuhi >= $permintaan->jumlah_diminta) {
                        $permintaan->status = 'terpenuhi';
                    } elseif ($totalTerpenuhi > 0) {
                        $permintaan->status = 'sebagian';
                    } else {
                        $permintaan->status = 'menunggu';
                    }

                    $permintaan->save();
                }
            });
        } catch (\Throwable $e) {
            // Jika database gagal, hapus file baru agar tidak menjadi file yatim.
            if ($pathDokumentasiBaru) {
                Storage::disk('public')->delete($pathDokumentasiBaru);
            }

            throw $e;
        }

        // Hapus dokumentasi lama hanya setelah database berhasil diperbarui.
        if (
            $pathDokumentasiBaru &&
            $pathDokumentasiLama &&
            $pathDokumentasiBaru !== $pathDokumentasiLama
        ) {
            Storage::disk('public')->delete($pathDokumentasiLama);
        }

        return redirect()
            ->route('non-subsidi.barang-keluar.index')
            ->with('success', 'Transaksi barang keluar berhasil diperbarui.');
    }
}
