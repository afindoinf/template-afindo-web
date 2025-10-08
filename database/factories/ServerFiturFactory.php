<?php

namespace Database\Factories;

use App\Models\ServerFitur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServerFitur>
 */
class ServerFiturFactory extends Factory
{
    protected $model = ServerFitur::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $manajemenFeature = ['User', 'Hak Akses', 'Tipe Produk', 'Barang', 'Informasi', 'Supplier', 'Member'];
        $transaksiFeature = ['Penyesuaian Stok', 'Pembelian Barang', 'Penjualan Barang', 'Monitoring Pesanan', 'Penyiapan Barang', 'Pengiriman Pesanan', 'Pelunasan Hutang', 'Pelunasan Piutang', 'Verifikasi Retur Jual'];
        $laporanFeature = ['Laporan Pembelian', 'Laporan Penjualan', 'Laporan Hutang', 'Laporan Piutang', 'Laporan Pendapatan', 'Laporan Penjualan Member', 'Laporan Stok Barang', 'Laporan Retur Jual'];
        $features = [
            // Main Features
            [
                'nama' => 'Dashboard',
                'kelompok' => null,
                'icon' => 'fas fa-tachometer-alt',
                'slug' => 'dashboard',
                'url' => 'App\Http\Controllers\HomeController',
                'method' => 'auto'
            ],
            // Master Data Features
            [
                'nama' => 'Manajemen User',
                'kelompok' => 'Master Data',
                'icon' => 'fas fa-users',
                'slug' => 'manajemen-user',
                'url' => 'App\Http\Controllers\Manajemen\UserController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Manajemen Hak Akses',
                'kelompok' => 'Master Data',
                'icon' => 'fas fa-lock',
                'slug' => 'manajemen-hak-akses',
                'url' => 'App\Http\Controllers\Manajemen\HakAksesController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Manajemen Tipe Produk',
                'kelompok' => 'Master Data',
                'icon' => 'fas fa-tags',
                'slug' => 'manajemen-tipe-produk',
                'url' => 'App\Http\Controllers\Manajemen\TipeProdukController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Manajemen Barang',
                'kelompok' => 'Master Data',
                'icon' => 'fas fa-boxes',
                'slug' => 'manajemen-barang',
                'url' => 'App\Http\Controllers\Manajemen\BarangController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Manajemen Informasi',
                'kelompok' => 'Master Data',
                'icon' => 'fas fa-user-friends',
                'slug' => 'manajemen-informasi',
                'url' => 'App\Http\Controllers\Manajemen\InformasiController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Manajemen Supplier',
                'kelompok' => 'Master Data',
                'icon' => 'fas fa-truck',
                'slug' => 'manajemen-supplier',
                'url' => 'App\Http\Controllers\Manajemen\SupplierController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Manajemen Member',
                'kelompok' => 'Master Data',
                'icon' => 'fas fa-user-friends',
                'slug' => 'manajemen-member',
                'url' => 'App\Http\Controllers\Manajemen\MemberController',
                'method' => 'auto'
            ],
            // Transaction Features
            [
                'nama' => 'Penyesuaian Stok',
                'kelompok' => 'Transaksi',
                'icon' => 'fas fa-balance-scale',
                'slug' => 'transaksi-penyesuaian-stok',
                'url' => 'App\Http\Controllers\Transaksi\PenyesuaianStokController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Pembelian Barang',
                'kelompok' => 'Transaksi',
                'icon' => 'fas fa-shopping-cart',
                'slug' => 'transaksi-pembelian',
                'url' => 'App\Http\Controllers\Transaksi\PembelianController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Penjualan Barang',    
                'kelompok' => 'Transaksi',
                'icon' => 'fas fa-cash-register',
                'slug' => 'transaksi-penjualan',
                'url' => 'App\Http\Controllers\Transaksi\PenjualanController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Monitoring Pesanan',    
                'kelompok' => 'Transaksi',
                'icon' => 'fas fa-money-bill-wave',
                'slug' => 'monitoring-pesanan',
                'url' => 'App\Http\Controllers\Transaksi\MonitoringPesananController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Penyiapan Barang',    
                'kelompok' => 'Transaksi',
                'icon' => 'fas fa-hand-holding-usd',
                'slug' => 'penyiapan-barang',
                'url' => 'App\Http\Controllers\Transaksi\PenyiapanBarangController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Pengiriman Pesanan',    
                'kelompok' => 'Transaksi',
                'icon' => 'fas fa-balance-scale',
                'slug' => 'pengiriman-pesanan',
                'url' => 'App\Http\Controllers\Transaksi\PengirimanPesananController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Pelunasan Hutang',    
                'kelompok' => 'Transaksi',
                'icon' => 'fas fa-hand-holding-usd',
                'slug' => 'pelunasan-hutang',
                'url' => 'App\Http\Controllers\Transaksi\PelunasanHutangController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Pelunasan Piutang',    
                'kelompok' => 'Transaksi',
                'icon' => 'fas fa-hand-holding-usd',
                'slug' => 'pelunasan-piutang',
                'url' => 'App\Http\Controllers\Transaksi\PelunasanPiutangController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Verifikasi Retur Jual',
                'kelompok' => 'Transaksi',
                'icon' => 'fas fa-undo',
                'slug' => 'verifikasi-retur-jual',
                'url' => 'App\Http\Controllers\Transaksi\ReturJualController',
                'method' => 'auto'
            ],
            // Report Features
            [
                'nama' => 'Laporan Pembelian',
                'kelompok' => 'Laporan',
                'icon' => 'fas fa-chart-bar',
                'slug' => 'laporan-pembelian',
                'url' => 'App\Http\Controllers\Laporan\LaporanPembelianController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Laporan Penjualan',
                'kelompok' => 'Laporan',
                'icon' => 'fas fa-chart-line',
                'slug' => 'laporan-penjualan',
                'url' => 'App\Http\Controllers\Laporan\LaporanPenjualanController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Laporan Hutang',
                'kelompok' => 'Laporan',
                'icon' => 'fas fa-file-invoice-dollar',
                'slug' => 'laporan-hutang',
                'url' => 'App\Http\Controllers\Laporan\LaporanHutangController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Laporan Piutang',
                'kelompok' => 'Laporan',
                'icon' => 'fas fa-file-invoice',
                'slug' => 'laporan-piutang',
                'url' => 'App\Http\Controllers\Laporan\LaporanPiutangController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Laporan Pendapatan',
                'kelompok' => 'Laporan',
                'icon' => 'fas fa-coins',
                'slug' => 'laporan-pendapatan',
                'url' => 'App\Http\Controllers\Laporan\LaporanPendapatanController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Laporan Penjualan Member',
                'kelompok' => 'Laporan',
                'icon' => 'fas fa-warehouse',
                'slug' => 'laporan-penjualan-member',
                'url' => 'App\Http\Controllers\Laporan\LaporanPenjualanMemberController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Laporan Stok Barang',
                'kelompok' => 'Laporan',
                'icon' => 'fas fa-warehouse',
                'slug' => 'laporan-stok',
                'url' => 'App\Http\Controllers\Laporan\LaporanStokController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Laporan Retur Jual',
                'kelompok' => 'Laporan',
                'icon' => 'fas fa-exchange-alt',
                'slug' => 'laporan-retur',
                'url' => 'App\Http\Controllers\Laporan\LaporanReturController',
                'method' => 'auto'
            ],
            // System Features
            [
                'nama' => 'Manajemen Sistem',
                'kelompok' => 'System',
                'icon' => 'fas fa-cogs',
                'slug' => 'setting-sistem',
                'url' => 'App\Http\Controllers\SistemController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Manajemen Backup',
                'kelompok' => 'System',
                'icon' => 'fas fa-database',
                'slug' => 'backup-data',
                'url' => 'App\Http\Controllers\BackupController',
                'method' => 'auto'
            ],
            [
                'nama' => 'Manajemen Hak Akses',
                'kelompok' => 'System',
                'icon' => 'fas fa-user-shield',
                'slug' => 'akses-level',
                'url' => 'App\Http\Controllers\HakAksesController',
                'method' => 'auto'
            ]
        ];
        
        $fullFeatures = [];
        foreach ($features as $key => $feature) {
            $fullFeatures[] = [
                'KodeFitur' => $key + 1,
                'NoUrut' => $key + 1,
                'NamaFitur' => $feature['nama'],
                'KelompokFitur' => $feature['kelompok'],
                'IsAktif' => 1,
                'Icon' => $feature['icon'],
                'Slug' => $feature['slug'],
                'Url' => $feature['url'],
                'Method' => $feature['method'],
            ];
        }
        return $fullFeatures;
    }

    /**
     * Create inactive feature
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'IsAktif' => 0,
        ]);
    }
}