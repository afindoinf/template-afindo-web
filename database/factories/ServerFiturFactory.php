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
        static $counter = null;
        
        // Initialize counter if null
        if ($counter === null) {
            $data = ServerFitur::select("KodeFitur AS kode")->orderByRaw("KodeFitur DESC")->first();
            if ($data) {
                $counter = $data->kode + 1;
            } else {
                $counter = 1;
            }
        } else {
            $counter++;
        }
        
        $features = [
            [
                'nama' => 'Dashboard',
                'kelompok' => 'Main',
                'icon' => 'fas fa-tachometer-alt',
                'slug' => 'dashboard',
                'url' => '/dashboard',
                'method' => 'GET'
            ],
            [
                'nama' => 'Manajemen User',
                'kelompok' => 'User Management',
                'icon' => 'fas fa-users',
                'slug' => 'user-management',
                'url' => '/user',
                'method' => 'GET'
            ],
            [
                'nama' => 'Manajemen Barang',
                'kelompok' => 'Master Data',
                'icon' => 'fas fa-boxes',
                'slug' => 'barang-management',
                'url' => '/barang',
                'method' => 'GET'
            ],
            [
                'nama' => 'Manajemen Supplier',
                'kelompok' => 'Master Data',
                'icon' => 'fas fa-truck',
                'slug' => 'supplier-management',
                'url' => '/supplier',
                'method' => 'GET'
            ],
            [
                'nama' => 'Manajemen Customer',
                'kelompok' => 'Master Data',
                'icon' => 'fas fa-user-friends',
                'slug' => 'customer-management',
                'url' => '/customer',
                'method' => 'GET'
            ],
            [
                'nama' => 'Transaksi Pembelian',
                'kelompok' => 'Transaksi',
                'icon' => 'fas fa-shopping-cart',
                'slug' => 'pembelian',
                'url' => '/pembelian',
                'method' => 'GET'
            ],
            [
                'nama' => 'Transaksi Penjualan',
                'kelompok' => 'Transaksi',
                'icon' => 'fas fa-cash-register',
                'slug' => 'penjualan',
                'url' => '/penjualan',
                'method' => 'GET'
            ],
            [
                'nama' => 'Pelunasan Hutang',
                'kelompok' => 'Transaksi',
                'icon' => 'fas fa-money-bill-wave',
                'slug' => 'pelunasan-hutang',
                'url' => '/pelunasan-hutang',
                'method' => 'GET'
            ],
            [
                'nama' => 'Pelunasan Piutang',
                'kelompok' => 'Transaksi',
                'icon' => 'fas fa-hand-holding-usd',
                'slug' => 'pelunasan-piutang',
                'url' => '/pelunasan-piutang',
                'method' => 'GET'
            ],
            [
                'nama' => 'Laporan Penjualan',
                'kelompok' => 'Laporan',
                'icon' => 'fas fa-chart-line',
                'slug' => 'laporan-penjualan',
                'url' => '/laporan/penjualan',
                'method' => 'GET'
            ],
            [
                'nama' => 'Laporan Pembelian',
                'kelompok' => 'Laporan',
                'icon' => 'fas fa-chart-bar',
                'slug' => 'laporan-pembelian',
                'url' => '/laporan/pembelian',
                'method' => 'GET'
            ],
            [
                'nama' => 'Laporan Stok',
                'kelompok' => 'Laporan',
                'icon' => 'fas fa-warehouse',
                'slug' => 'laporan-stok',
                'url' => '/laporan/stok',
                'method' => 'GET'
            ],
            [
                'nama' => 'Setting Sistem',
                'kelompok' => 'System',
                'icon' => 'fas fa-cogs',
                'slug' => 'setting-sistem',
                'url' => '/setting',
                'method' => 'GET'
            ],
            [
                'nama' => 'Backup Data',
                'kelompok' => 'System',
                'icon' => 'fas fa-database',
                'slug' => 'backup-data',
                'url' => '/backup',
                'method' => 'POST'
            ]
        ];
        
        $selectedFeature = $this->faker->randomElement($features);
        
        return [
            'KodeFitur' => $counter,
            'NoUrut' => $this->faker->numberBetween(1, 100),
            'NamaFitur' => $selectedFeature['nama'],
            'KelompokFitur' => $selectedFeature['kelompok'],
            'IsAktif' => 1,
            'Icon' => $selectedFeature['icon'],
            'Slug' => $selectedFeature['slug'],
            'Url' => $selectedFeature['url'],
            'Method' => $selectedFeature['method'],
        ];
    }

    /**
     * Create specific feature groups
     */
    public function mainFeature(): static
    {
        return $this->state(fn (array $attributes) => [
            'KelompokFitur' => 'Main',
            'NoUrut' => $this->faker->numberBetween(1, 10),
        ]);
    }

    public function masterData(): static
    {
        return $this->state(fn (array $attributes) => [
            'KelompokFitur' => 'Master Data',
            'NoUrut' => $this->faker->numberBetween(11, 30),
        ]);
    }

    public function transaction(): static
    {
        return $this->state(fn (array $attributes) => [
            'KelompokFitur' => 'Transaksi',
            'NoUrut' => $this->faker->numberBetween(31, 60),
        ]);
    }

    public function report(): static
    {
        return $this->state(fn (array $attributes) => [
            'KelompokFitur' => 'Laporan',
            'NoUrut' => $this->faker->numberBetween(61, 80),
        ]);
    }

    public function system(): static
    {
        return $this->state(fn (array $attributes) => [
            'KelompokFitur' => 'System',
            'NoUrut' => $this->faker->numberBetween(81, 100),
        ]);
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