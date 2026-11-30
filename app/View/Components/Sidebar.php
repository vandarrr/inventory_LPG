<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Sidebar extends Component
{
    public $links;

    public function __construct()
    {
        $this->links = [

            /*
            |--------------------------------------------------------------------------
            | DASHBOARD
            |--------------------------------------------------------------------------
            */

            [
                'label' => 'Dashboard',
                'route' => 'home',
                'is_active' => request()->routeIs('home'),
                'icon' => 'fas fa-home',
                'is_dropdown' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | PERSEDIAAN
            |--------------------------------------------------------------------------
            */

            [
                'label' => 'Persediaan',
                'route' => '#',
                'is_active' => request()->routeIs(
                    'master-data.produk.*',
                    'master-data.varian-produk.*',
                    'stok-pangkalan.*',
                    'stok-return.*'
                ),
                'icon' => 'fas fa-boxes',
                'is_dropdown' => true,

                'items' => [

                    [
                        'label' => 'Data Produk',
                        'route' => 'master-data.produk.index',
                        'is_active' => request()->routeIs(
                            'master-data.produk.*',
                            'master-data.varian-produk.*'
                        ),
                    ],

                    [
                        'label' => 'Stok Pangkalan',
                        'route' => 'stok-pangkalan.index',
                        'is_active' => request()->routeIs('stok-pangkalan.*'),
                    ],

                    [
                        'label' => 'Stok Return',
                        'route' => 'stok-return.index',
                        'is_active' => request()->routeIs('stok-return.*'),
                    ],

                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | DATA PANGKALAN
            |--------------------------------------------------------------------------
            */

            [
                'label' => 'Data Pangkalan',
                'route' => 'master-data.pangkalan.index',
                'is_active' => request()->routeIs(
                    'master-data.pangkalan.*'
                ),
                'icon' => 'fas fa-store',
                'is_dropdown' => false,
            ],

            /*
            |--------------------------------------------------------------------------
            | TRANSAKSI PANGKALAN
            |--------------------------------------------------------------------------
            */

            [
                'label' => 'Pangkalan',
                'route' => '#',
                'is_active' => request()->routeIs('pangkalan.*'),
                'icon' => 'fas fa-truck',
                'is_dropdown' => true,

                'items' => [

                    [
                        'label' => 'Transaksi Masuk',
                        'route' => 'pangkalan.transaksi-masuk.index',
                        'is_active' => request()->routeIs(
                            'pangkalan.transaksi-masuk.*'
                        ),
                    ],

                    [
                        'label' => 'Transaksi Keluar',
                        'route' => 'pangkalan.transaksi-keluar.index',
                        'is_active' => request()->routeIs(
                            'pangkalan.transaksi-keluar.*'
                        ),
                    ],

                    [
                        'label' => 'History',
                        'route' => 'pangkalan.history.index',
                        'is_active' => request()->routeIs(
                            'pangkalan.history.*'
                        ),
                    ],

                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | TRANSAKSI RETURN
            |--------------------------------------------------------------------------
            */

            [
                'label' => 'Return',
                'route' => '#',
                'is_active' => request()->routeIs('return.*'),
                'icon' => 'fas fa-exchange-alt',
                'is_dropdown' => true,

                'items' => [

                    [
                        'label' => 'Transaksi Masuk - Truk',
                        'route' => 'return.transaksi-masuk.index',
                        'is_active' => request()->routeIs(
                            'return.transaksi-masuk.*'
                        ),
                    ],

                    [
                        'label' => 'Transaksi Keluar - PickUp',
                        'route' => 'return.transaksi-keluar.index',
                        'is_active' => request()->routeIs(
                            'return.transaksi-keluar.*'
                        ),
                    ],

                    [
                        'label' => 'History',
                        'route' => 'return.history.index',
                        'is_active' => request()->routeIs(
                            'return.history.*'
                        ),
                    ],

                ],
            ],


            /*
            |--------------------------------------------------------------------------
            | LPG NON-SUBSIDI
            |--------------------------------------------------------------------------
            */

            [
                'label' => 'LPG Non-Subsidi',
                'route' => '#',
                'is_active' => request()->routeIs('non-subsidi.*'),
                'icon' => 'fas fa-fire',
                'is_dropdown' => true,

                'items' => [

                    [
                        'label' => 'Data Produk',
                        'route' => 'non-subsidi.produk.index',
                        'is_active' => request()->routeIs(
                            'non-subsidi.produk.*'
                        ),
                    ],

                    [
                        'label' => 'Barang Masuk',
                        'route' => 'non-subsidi.barang-masuk.index',
                        'is_active' => request()->routeIs(
                            'non-subsidi.barang-masuk.*'
                        ),
                    ],

                    [
                        'label' => 'Barang Keluar',
                        'route' => 'non-subsidi.barang-keluar.index',
                        'is_active' => request()->routeIs(
                            'non-subsidi.barang-keluar.*'
                        ),
                    ],

                    [
                        'label' => 'Permintaan Pelanggan',
                        'route' => 'non-subsidi.permintaan.index',
                        'is_active' => request()->routeIs(
                            'non-subsidi.permintaan.*'
                        ),
                    ],

                    [
                        'label' => 'Analisis SAW',
                        'route' => 'non-subsidi.saw.index',
                        'is_active' => request()->routeIs('non-subsidi.saw.*'),
                    ],

                ],
            ],



        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.sidebar');
    }
}
