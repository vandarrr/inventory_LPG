<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use App\Models\NonSubsidiPermintaan;
use App\Models\NonSubsidiProduk;
use App\Models\NonSubsidiTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class NonSubsidiPermintaanController extends Controller
{
    /**
     * Daftar permintaan pelanggan.
     */
    public function index(Request $request)
    {
        $query = NonSubsidiPermintaan::with('produk');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('produk_id')) {
            $query->where(
                'non_subsidi_produk_id',
                $request->produk_id
            );
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal_permintaan',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'tanggal_permintaan',
                '<=',
                $request->tanggal_akhir
            );
        }

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_permintaan', 'like', "%{$keyword}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$keyword}%")
                    ->orWhere('kontak_pelanggan', 'like', "%{$keyword}%");
            });
        }

        $totalPermintaan = (clone $query)->count();

        $totalDiminta = (clone $query)
            ->where('status', '!=', 'dibatalkan')
            ->sum('jumlah_diminta');

        $totalSisa = (clone $query)
            ->where('status', '!=', 'dibatalkan')
            ->get()
            ->sum(fn ($item) => $item->sisa_permintaan);

        $permintaans = $query
            ->orderByDesc('tanggal_permintaan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $produks = NonSubsidiProduk::where('status', true)
            ->orderBy('ukuran_kg')
            ->get();

        return view('non-subsidi.permintaan.index', compact(
            'permintaans',
            'produks',
            'totalPermintaan',
            'totalDiminta',
            'totalSisa'
        ));
    }

    /**
     * Form tambah permintaan.
     */
    public function create()
    {
        $produks = NonSubsidiProduk::where('status', true)
            ->orderBy('ukuran_kg')
            ->get();

        return view('non-subsidi.permintaan.create', compact('produks'));
    }

    /**
     * Simpan permintaan pelanggan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'non_subsidi_produk_id' => [
                'required',
                'exists:non_subsidi_produks,id',
            ],
            'tanggal_permintaan' => [
                'required',
                'date',
            ],
            'nama_pelanggan' => [
                'required',
                'string',
                'max:150',
            ],
            'kontak_pelanggan' => [
                'nullable',
                'string',
                'max:30',
            ],
            'jumlah_diminta' => [
                'required',
                'integer',
                'min:1',
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
        ], [
            'non_subsidi_produk_id.required' => 'Pilih produk terlebih dahulu.',
            'non_subsidi_produk_id.exists' => 'Produk tidak ditemukan.',
            'tanggal_permintaan.required' => 'Tanggal permintaan wajib diisi.',
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'jumlah_diminta.required' => 'Jumlah permintaan wajib diisi.',
            'jumlah_diminta.min' => 'Jumlah permintaan minimal 1 tabung.',
        ]);

        $produk = NonSubsidiProduk::findOrFail(
            $validated['non_subsidi_produk_id']
        );

        if (!$produk->status) {
            return back()
                ->withInput()
                ->with('error', 'Produk sedang nonaktif.');
        }

        $permintaan = NonSubsidiPermintaan::create([
            'nomor_permintaan' => 'NS-REQ-'
                . date('Ymd', strtotime($validated['tanggal_permintaan']))
                . '-'
                . strtoupper(Str::random(6)),

            'non_subsidi_produk_id' => $validated['non_subsidi_produk_id'],
            'tanggal_permintaan' => $validated['tanggal_permintaan'],
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'kontak_pelanggan' => $validated['kontak_pelanggan'] ?? null,
            'jumlah_diminta' => $validated['jumlah_diminta'],
            'jumlah_terpenuhi' => 0,
            'status' => 'menunggu',
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('non-subsidi.permintaan.index')
            ->with('success', 'Permintaan pelanggan berhasil dicatat.');
    }

    /**
     * Form pemenuhan permintaan.
     */
    /**
 * Form pemenuhan permintaan.
 */
public function fulfillForm(NonSubsidiPermintaan $permintaan)
{
    $permintaan->load('produk');

    if ($permintaan->status === 'dibatalkan') {
        return redirect()
            ->route('non-subsidi.permintaan.index')
            ->with('error', 'Permintaan yang dibatalkan tidak dapat diproses.');
    }

    if ($permintaan->sisa_permintaan <= 0) {
        return redirect()
            ->route('non-subsidi.permintaan.index')
            ->with('error', 'Permintaan ini sudah terpenuhi.');
    }

    $produk = NonSubsidiProduk::withSum([
        'transaksis as total_masuk' => function ($query) {
            $query->where('jenis_transaksi', 'masuk');
        },
    ], 'jumlah')
        ->withSum([
            'transaksis as total_keluar' => function ($query) {
                $query->where('jenis_transaksi', 'keluar');
            },
        ], 'jumlah')
        ->findOrFail($permintaan->non_subsidi_produk_id);

    $stokTersedia = (int) ($produk->total_masuk ?? 0)
        - (int) ($produk->total_keluar ?? 0);

    // Token unik untuk mencegah pengiriman formulir yang sama berulang kali.
    $submissionToken = (string) Str::uuid();

    return view('non-subsidi.permintaan.fulfill', compact(
        'permintaan',
        'produk',
        'stokTersedia',
        'submissionToken'
    ));
}

    /**
     * Memenuhi permintaan sekaligus membuat transaksi barang keluar.
     */
    /**
 * Memenuhi permintaan sekaligus membuat transaksi barang keluar.
 */
public function fulfill(Request $request, NonSubsidiPermintaan $permintaan)
{
    $validated = $request->validate([
        'tanggal_transaksi' => [
            'required',
            'date',
        ],
        'jumlah_dipenuhi' => [
            'required',
            'integer',
            'min:1',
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
        'submission_token' => [
            'required',
            'uuid',
            Rule::unique('non_subsidi_transaksis', 'submission_token'),
        ],
    ], [
        'tanggal_transaksi.required' => 'Tanggal pemenuhan wajib diisi.',
        'jumlah_dipenuhi.required' => 'Jumlah pemenuhan wajib diisi.',
        'jumlah_dipenuhi.min' => 'Jumlah pemenuhan minimal 1 tabung.',
        'submission_token.required' => 'Token formulir tidak ditemukan. Silakan muat ulang halaman.',
        'submission_token.unique' => 'Formulir ini sudah pernah dikirim. Silakan periksa riwayat transaksi.',
    ]);

    DB::transaction(function () use ($validated, $permintaan) {

        // Kunci permintaan agar tidak dipenuhi bersamaan.
        $dataPermintaan = NonSubsidiPermintaan::whereKey($permintaan->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($dataPermintaan->status === 'dibatalkan') {
            throw ValidationException::withMessages([
                'jumlah_dipenuhi' => 'Permintaan ini sudah dibatalkan.',
            ]);
        }

        // Hitung ulang pemenuhan berdasarkan transaksi yang terhubung.
        $totalSudahTerpenuhi = $dataPermintaan->transaksis()
            ->where('jenis_transaksi', 'keluar')
            ->sum('jumlah');

        $sisaPermintaan = max(
            0,
            $dataPermintaan->jumlah_diminta - $totalSudahTerpenuhi
        );

        $jumlahDipenuhi = (int) $validated['jumlah_dipenuhi'];

        if ($sisaPermintaan <= 0) {
            throw ValidationException::withMessages([
                'jumlah_dipenuhi' => 'Permintaan ini sudah terpenuhi.',
            ]);
        }

        if ($jumlahDipenuhi > $sisaPermintaan) {
            throw ValidationException::withMessages([
                'jumlah_dipenuhi' => "Jumlah pemenuhan melebihi sisa permintaan ({$sisaPermintaan} tabung).",
            ]);
        }

        // Kunci produk dan periksa stok terbaru.
        $produk = NonSubsidiProduk::whereKey(
            $dataPermintaan->non_subsidi_produk_id
        )->lockForUpdate()->firstOrFail();

        if (!$produk->status) {
            throw ValidationException::withMessages([
                'jumlah_dipenuhi' => 'Produk sedang nonaktif.',
            ]);
        }

        $totalMasuk = (int) $produk->transaksis()
            ->where('jenis_transaksi', 'masuk')
            ->sum('jumlah');

        $totalKeluar = (int) $produk->transaksis()
            ->where('jenis_transaksi', 'keluar')
            ->sum('jumlah');

        $stokTersedia = $totalMasuk - $totalKeluar;

        if ($jumlahDipenuhi > $stokTersedia) {
            throw ValidationException::withMessages([
                'jumlah_dipenuhi' => "Stok tidak mencukupi. Stok tersedia {$stokTersedia} tabung.",
            ]);
        }

        $nomorTransaksi = 'NS-KELUAR-'
            . date('Ymd', strtotime($validated['tanggal_transaksi']))
            . '-'
            . strtoupper(Str::random(6));

        // Simpan transaksi sekaligus relasinya ke permintaan.
        $dataPermintaan->transaksis()->create([
            'nomor_transaksi' => $nomorTransaksi,
            'non_subsidi_produk_id' => $produk->id,
            'submission_token' => $validated['submission_token'],
            'jenis_transaksi' => 'keluar',
            'tanggal_transaksi' => $validated['tanggal_transaksi'],
            'jumlah' => $jumlahDipenuhi,
            'pihak_nama' => $dataPermintaan->nama_pelanggan,
            'pihak_kontak' => $dataPermintaan->kontak_pelanggan,
            'referensi' => $validated['referensi']
                ?? $dataPermintaan->nomor_permintaan,
            'keterangan' => $validated['keterangan']
                ?? 'Pemenuhan permintaan pelanggan '
                    . $dataPermintaan->nomor_permintaan,
            'dokumentasi' => null,
        ]);

        // Hitung ulang jumlah terpenuhi setelah transaksi tersimpan.
        $totalTerpenuhi = $dataPermintaan->transaksis()
            ->where('jenis_transaksi', 'keluar')
            ->sum('jumlah');

        $dataPermintaan->jumlah_terpenuhi = $totalTerpenuhi;

        if ($totalTerpenuhi >= $dataPermintaan->jumlah_diminta) {
            $dataPermintaan->status = 'terpenuhi';
        } elseif ($totalTerpenuhi > 0) {
            $dataPermintaan->status = 'sebagian';
        } else {
            $dataPermintaan->status = 'menunggu';
        }

        $dataPermintaan->save();
    });

    return redirect()
        ->route('non-subsidi.permintaan.index')
        ->with('success', 'Permintaan berhasil dipenuhi dan transaksi barang keluar sudah dicatat.');
}

    /**
     * Batalkan permintaan yang belum terpenuhi seluruhnya.
     */
    public function cancel(NonSubsidiPermintaan $permintaan)
    {
        if ($permintaan->jumlah_terpenuhi > 0) {
            return back()->with(
                'error',
                'Permintaan yang sudah dipenuhi sebagian tidak dapat dibatalkan. Selesaikan sisa permintaan atau lakukan prosedur koreksi.'
            );
        }

        if ($permintaan->status === 'terpenuhi') {
            return back()->with(
                'error',
                'Permintaan yang sudah terpenuhi tidak dapat dibatalkan.'
            );
        }

        if ($permintaan->status === 'dibatalkan') {
            return back()->with(
                'error',
                'Permintaan ini sudah dibatalkan.'
            );
        }

        $permintaan->update([
            'status' => 'dibatalkan',
        ]);

        return redirect()
            ->route('non-subsidi.permintaan.index')
            ->with('success', 'Permintaan pelanggan berhasil dibatalkan.');
    }
}
