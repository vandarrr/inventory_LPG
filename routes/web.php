
<?php

use App\Http\Controllers\NonSubsidiSawController;
use App\Http\Controllers\NonSubsidiPermintaanController;
use App\Http\Controllers\NonSubsidiBarangKeluarController;
use App\Http\Controllers\NonSubsidiBarangMasukController;
use App\Http\Controllers\NonSubsidiProdukController;
use App\Http\Controllers\DataProdukController;
use App\Http\Controllers\StokReturnController;
use App\Http\Controllers\StokPangkalanController;
use App\Http\Controllers\DataPangkalanController;
use App\Http\Controllers\ExportLaporanTransaksiController;
use App\Http\Controllers\KartuStokController;
use App\Http\Controllers\KategoriProdukController;
use App\Http\Controllers\LaporanKenaikanHargaController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\StokBarangController;
use App\Http\Controllers\TransaksiKeluarController;
use App\Http\Controllers\TransaksiMasukController;
use App\Http\Controllers\TransaksiReturController;
use App\Http\Controllers\VarianProdukController;
use App\Http\Controllers\TransaksiPangkalanController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('auth.landing');
})->name('landing');

Auth::routes();

Route::get('/home', [
    App\Http\Controllers\HomeController::class,
    'index'
])->name('home');

/*
|--------------------------------------------------------------------------
| Route yang Membutuhkan Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Get Data
    |--------------------------------------------------------------------------
    */


    /*
|--------------------------------------------------------------------------
| LPG NON-SUBSIDI
|--------------------------------------------------------------------------
*/

    Route::prefix('non-subsidi')->name('non-subsidi.')->group(function () {

        Route::resource('produk', NonSubsidiProdukController::class)
            ->parameters(['produk' => 'produk'
        ])->except(['show']);

        Route::get('/barang-masuk', [
            NonSubsidiBarangMasukController::class,
            'index'
        ])->name('barang-masuk.index');

        Route::get('/barang-masuk/create', [
            NonSubsidiBarangMasukController::class,
            'create'
        ])->name('barang-masuk.create');

        Route::post('/barang-masuk', [
            NonSubsidiBarangMasukController::class,
            'store'
        ])->name('barang-masuk.store');

        Route::get('/barang-keluar', [
            NonSubsidiBarangKeluarController::class,
            'index'
        ])->name('barang-keluar.index');

        Route::get('/barang-keluar/create', [
            NonSubsidiBarangKeluarController::class,
            'create'
        ])->name('barang-keluar.create');

        Route::post('/barang-keluar', [
            NonSubsidiBarangKeluarController::class,
            'store'
        ])->name('barang-keluar.store');

        Route::get('/barang-keluar/{transaksi}/edit', [
            NonSubsidiBarangKeluarController::class,
            'edit'
        ])->name('barang-keluar.edit');

        Route::put('/barang-keluar/{transaksi}', [
            NonSubsidiBarangKeluarController::class,
            'update'
        ])->name('barang-keluar.update');

        Route::get('/permintaan', [
            NonSubsidiPermintaanController::class,
            'index'
        ])->name('permintaan.index');

        Route::get('/permintaan/create', [
            NonSubsidiPermintaanController::class,
            'create'
        ])->name('permintaan.create');

        Route::post('/permintaan', [
            NonSubsidiPermintaanController::class,
            'store'
        ])->name('permintaan.store');

        Route::get('/permintaan/{permintaan}/penuhi', [
            NonSubsidiPermintaanController::class,
            'fulfillForm'
        ])->name('permintaan.fulfill-form');

        Route::post('/permintaan/{permintaan}/penuhi', [
            NonSubsidiPermintaanController::class,
            'fulfill'
        ])->name('permintaan.fulfill');

        Route::patch('/permintaan/{permintaan}/batalkan', [
            NonSubsidiPermintaanController::class,
            'cancel'
        ])->name('permintaan.cancel');

        // Analisis SAW
        Route::get('/analisis-saw', [NonSubsidiSawController::class, 'index'])
            ->name('saw.index');

    });


    Route::get('/stok-return', [
        StokReturnController::class,
        'index'
    ])->name('stok-return.index');

    Route::get('/stok-pangkalan', [
        StokPangkalanController::class,
        'index'
    ])->name('stok-pangkalan.index');



    Route::prefix('get-data')->name('get-data.')->group(function () {

        Route::get('/varian-produk', [
            VarianProdukController::class,
            'getAllVarianJson'
        ])->name('varian-produk');

        Route::get('/transaksi-keluar', [
            TransaksiKeluarController::class,
            'getTransaksiKeluar'
        ])->name('transaksi-keluar');

        Route::get('/transaksi-keluar/{nomor_transaksi}', [
            TransaksiKeluarController::class,
            'getTransaksiKeluarItems'
        ])->name('transaksi-keluar-items');

        Route::get('/transaksi-keluar-detail/{id}', [
            TransaksiKeluarController::class,
            'getDetail'
        ]);

        Route::get('/transaksi-masuk', [
            TransaksiMasukController::class,
            'getTransaksiMasuk'
        ])->name('transaksi-masuk');

        Route::get('/transaksi-masuk-detail/{id}', [
            TransaksiMasukController::class,
            'getDetail'
        ]);
    });

    /*
    |--------------------------------------------------------------------------
    | Export Laporan
    |--------------------------------------------------------------------------
    */

    Route::post(
        'export-laporan-transaksi',
        [ExportLaporanTransaksiController::class, 'exportLaporanTransaksi']
    )->name('export-laporan-transaksi');

    Route::post('/transaksi/export-all', [
        ExportLaporanTransaksiController::class,
        'exportSemua'
    ])->name('transaksi.export-all');

    /*
    |--------------------------------------------------------------------------
    | Laporan Kenaikan Harga
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'laporan-kenaikan-harga',
        LaporanKenaikanHargaController::class
    )->only(['index', 'update']);

    /*
    |--------------------------------------------------------------------------
    | Master Data
    |--------------------------------------------------------------------------
    */

    Route::prefix('master-data')->name('master-data.')->group(function () {

        Route::resource(
            'kategori-produk',
            KategoriProdukController::class
        );

        Route::resource(
            'produk',
            DataProdukController::class
        )->only(['index', 'update', 'show']);

        Route::resource(
            'varian-produk',
            VarianProdukController::class
        )->only(['store', 'update', 'destroy']);

        Route::resource(
            'stok-barang',
            StokBarangController::class
        )->only(['index']);

        Route::resource(
            'pangkalan',
            DataPangkalanController::class
        );
    });

    /*
    |--------------------------------------------------------------------------
    | Kartu Stok
    |--------------------------------------------------------------------------
    */

    Route::get('/kartu-stok/{nomor_sku}', [
        KartuStokController::class,
        'kartuStok'
    ])->name('kartu-stok');

    /*
    |--------------------------------------------------------------------------
    | Transaksi Lama
    |--------------------------------------------------------------------------
    | Dipertahankan agar fitur lama tidak langsung terputus.
    */

    Route::resource(
        'transaksi-masuk',
        TransaksiMasukController::class
    )->only(['index', 'create', 'store', 'show']);

    Route::resource(
        'transaksi-keluar',
        TransaksiKeluarController::class
    )->only(['index', 'create', 'store', 'show']);

    Route::resource(
        'transaksi-retur',
        TransaksiReturController::class
    )->only(['index', 'create', 'store', 'show']);

    /*
    |--------------------------------------------------------------------------
    | Route Pembersihan Transaksi Lama
    |--------------------------------------------------------------------------
    */

    Route::delete('/transaksi-masuk-clean', [
        TransaksiMasukController::class,
        'cleanHistory'
    ])->name('transaksi-masuk.clean');

    Route::delete('/transaksi-keluar/clean', [
        TransaksiKeluarController::class,
        'clean'
    ])->name('transaksi-keluar.clean');

    Route::delete('/transaksi-retur/clean', [
        TransaksiReturController::class,
        'clean'
    ])->name('transaksi-retur.clean');

    
/*
|--------------------------------------------------------------------------
| Transaksi Pangkalan
|--------------------------------------------------------------------------
*/

Route::prefix('pangkalan')->name('pangkalan.')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | History Gabungan
    |--------------------------------------------------------------------------
    */

    Route::get('/history', [
        TransaksiPangkalanController::class,
        'history'
    ])->name('history.index');

    Route::get('/history/export-excel', [
        TransaksiPangkalanController::class,
        'exportExcel'
    ])->name('history.export-excel');

    Route::get('/history/export-pdf', [
        TransaksiPangkalanController::class,
        'exportPdf'
    ])->name('history.export-pdf');

    Route::delete('/history/{id}', [
        TransaksiPangkalanController::class,
        'destroyHistory'
    ])->name('history.destroy');

    /*
    |--------------------------------------------------------------------------
    | Transaksi Pangkalan Masuk
    |--------------------------------------------------------------------------
    */

    Route::get('/transaksi-masuk', [
        TransaksiPangkalanController::class,
        'masuk'
    ])->name('transaksi-masuk.index');

    Route::get('/transaksi-masuk/create', [
        TransaksiPangkalanController::class,
        'createMasuk'
    ])->name('transaksi-masuk.create');

    Route::post('/transaksi-masuk', [
        TransaksiPangkalanController::class,
        'storeMasuk'
    ])->name('transaksi-masuk.store');

    Route::get('/transaksi-masuk/{transaksiPangkalan}/edit', [
        TransaksiPangkalanController::class,
        'editMasuk'
    ])->name('transaksi-masuk.edit');

    Route::put('/transaksi-masuk/{transaksiPangkalan}', [
        TransaksiPangkalanController::class,
        'updateMasuk'
    ])->name('transaksi-masuk.update');

    Route::get('/transaksi-masuk/{transaksiPangkalan}/pdf', [
        TransaksiPangkalanController::class,
        'pdfMasuk'
    ])->name('transaksi-masuk.pdf');

    Route::get('/transaksi-masuk/{transaksiPangkalan}', [
        TransaksiPangkalanController::class,
        'show'
    ])->name('transaksi-masuk.show');

    Route::delete('/transaksi-masuk/{transaksiPangkalan}', [
        TransaksiPangkalanController::class,
        'destroy'
    ])->name('transaksi-masuk.destroy');

    /*
    |--------------------------------------------------------------------------
    | Transaksi Pangkalan Keluar
    |--------------------------------------------------------------------------
    */

    Route::get('/transaksi-keluar', [
        TransaksiPangkalanController::class,
        'keluar'
    ])->name('transaksi-keluar.index');

    Route::get('/transaksi-keluar/create', [
        TransaksiPangkalanController::class,
        'createKeluar'
    ])->name('transaksi-keluar.create');

    Route::post('/transaksi-keluar', [
        TransaksiPangkalanController::class,
        'storeKeluar'
    ])->name('transaksi-keluar.store');

    Route::get('/transaksi-keluar/{transaksiPangkalan}/edit', [
        TransaksiPangkalanController::class,
        'editKeluar'
    ])->name('transaksi-keluar.edit');

    Route::put('/transaksi-keluar/{transaksiPangkalan}', [
        TransaksiPangkalanController::class,
        'updateKeluar'
    ])->name('transaksi-keluar.update');

    Route::get('/transaksi-keluar/{transaksiPangkalan}/pdf', [
        TransaksiPangkalanController::class,
        'pdfKeluar'
    ])->name('transaksi-keluar.pdf');

    Route::get('/transaksi-keluar/{transaksiPangkalan}', [
        TransaksiPangkalanController::class,
        'showKeluar'
    ])->name('transaksi-keluar.show');

    Route::delete('/transaksi-keluar/{transaksiPangkalan}', [
        TransaksiPangkalanController::class,
        'destroyKeluar'
    ])->name('transaksi-keluar.destroy');

});


    /*
    |--------------------------------------------------------------------------
    | Transaksi Return
    |--------------------------------------------------------------------------
    | Stok Return dipisahkan dari stok alokasi Pertamina.
    */

    Route::prefix('return')->name('return.')->group(function () {

        // Return Masuk

        Route::get('/transaksi-masuk', [
            TransaksiReturController::class,
            'masuk'
        ])->name('transaksi-masuk.index');

        Route::get('/transaksi-masuk/create', [
            TransaksiReturController::class,
            'createMasuk'
        ])->name('transaksi-masuk.create');

        Route::post('/transaksi-masuk', [
            TransaksiReturController::class,
            'storeMasuk'
        ])->name('transaksi-masuk.store');

        Route::get('/transaksi-masuk/{transaksiReturn}', [
            TransaksiReturController::class,
            'showMasuk'
        ])->name('transaksi-masuk.show');

        Route::delete('/transaksi-masuk/{transaksiReturn}', [
            TransaksiReturController::class,
            'destroyMasuk'
        ])->name('transaksi-masuk.destroy');

        // History Return Gabungan

        Route::get('/history', [
            TransaksiReturController::class,
            'history'
        ])->name('history.index');

        // Export Excel

        Route::get('/history/export-excel', [
            TransaksiReturController::class,
            'exportExcel'
        ])->name('history.export-excel');

        // Export PDF

        Route::get('/history/export-pdf', [
            TransaksiReturController::class,
            'exportPdf'
        ])->name('history.export-pdf');

        // Hapus transaksi dari History Return
        // Berlaku untuk Return Masuk dan Return Keluar.

        Route::delete('/history/{id}', [
            TransaksiReturController::class,
            'destroyHistory'
        ])->name('history.destroy');

        // Return Keluar

        Route::get('/transaksi-keluar', [
            TransaksiReturController::class,
            'keluar'
        ])->name('transaksi-keluar.index');

        Route::get('/transaksi-keluar/create', [
            TransaksiReturController::class,
            'createKeluar'
        ])->name('transaksi-keluar.create');

        Route::post('/transaksi-keluar', [
            TransaksiReturController::class,
            'storeKeluar'
        ])->name('transaksi-keluar.store');

        Route::get('/transaksi-keluar/{transaksiReturn}', [
            TransaksiReturController::class,
            'showKeluar'
        ])->name('transaksi-keluar.show');

        Route::delete('/transaksi-keluar/{transaksiReturn}', [
            TransaksiReturController::class,
            'destroyKeluar'
        ])->name('transaksi-keluar.destroy');

        
        Route::get(
            '/transaksi-masuk/{transaksiReturn}/pdf',
            [TransaksiReturController::class, 'pdfMasuk']
        )->name('transaksi-masuk.pdf');

        Route::get(
            '/transaksi-keluar/{transaksiReturn}/pdf',
            [TransaksiReturController::class, 'pdfKeluar']
        )->name('transaksi-keluar.pdf');

        
/*
|--------------------------------------------------------------------------
| EDIT RETURN MASUK
|--------------------------------------------------------------------------
*/
Route::get(
    '/transaksi-masuk/{transaksiReturn}/edit',
    [TransaksiReturController::class, 'editMasuk']
)->name('transaksi-masuk.edit');

Route::put(
    '/transaksi-masuk/{transaksiReturn}',
    [TransaksiReturController::class, 'updateMasuk']
)->name('transaksi-masuk.update');

/*
|--------------------------------------------------------------------------
| EDIT RETURN KELUAR
|--------------------------------------------------------------------------
*/
Route::get(
    '/transaksi-keluar/{transaksiReturn}/edit',
    [TransaksiReturController::class, 'editKeluar']
)->name('transaksi-keluar.edit');

Route::put(
    '/transaksi-keluar/{transaksiReturn}',
    [TransaksiReturController::class, 'updateKeluar']
)->name('transaksi-keluar.update');


    });
});
