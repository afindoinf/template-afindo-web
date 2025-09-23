<?php

namespace Database\Factories;

use App\Models\MstInfo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MstInfo>
 */
class MstInfoFactory extends Factory
{
    protected $model = MstInfo::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $infoTitles = [
            'Promo Spesial Hari Ini',
            'Diskon Obat Vitamin 20%',
            'Produk Baru Tersedia',
            'Konsultasi Gratis dengan Apoteker',
            'Program Loyalitas Member',
            'Pengiriman Gratis Ongkir',
            'Stok Terbatas - Buruan Pesan',
            'Jadwal Operasional Terbaru',
            'Tips Kesehatan Harian',
            'Cara Penyimpanan Obat yang Benar',
            'Pentingnya Vaksinasi',
            'Manfaat Vitamin D',
            'Pencegahan Flu dan Batuk',
            'Perawatan Kulit Sehat',
            'Nutrisi untuk Ibu Hamil'
        ];
        
        return [
            'IDInfo' => function () {
                $model = new MstInfo();
                return $model->getKode();
            },
            'Judul' => $this->faker->randomElement($infoTitles),
            'IsAktif' => $this->faker->boolean(85),
            'Gambar' => $this->faker->optional(0.7)->imageUrl(400, 300, 'medical', true, 'info'),
        ];
    }



    /**
     * Create active info
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'IsAktif' => 1,
        ]);
    }

    /**
     * Create inactive info
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'IsAktif' => 0,
        ]);
    }
}