<?php

namespace Database\Factories;

use App\Models\MstProdukTipe;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MstProdukTipe>
 */
class MstProdukTipeFactory extends Factory
{
    protected $model = MstProdukTipe::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $productTypes = [
            'Obat Keras',
            'Obat Bebas',
            'Obat Bebas Terbatas',
            'Suplemen Kesehatan',
            'Vitamin & Mineral',
            'Alat Kesehatan',
            'Kosmetik & Perawatan',
            'Makanan Kesehatan',
            'Herbal & Tradisional',
            'Peralatan Medis',
            'Antiseptik & Disinfektan',
            'Kontrasepsi',
            'Susu & Nutrisi',
            'Perawatan Bayi',
            'Perawatan Luka',
            'Diagnostik',
            'Injeksi & Infus',
            'Radiologi',
            'Laboratorium',
            'Dental Care'
        ];
        
        return [
            'IDProdukTipe' => function () {
                $model = new MstProdukTipe();
                return $model->getKode();
            },
            'NamaProdukTipe' => $this->faker->unique()->randomElement($productTypes),
            'IsAktif' => 1,
        ];
    }

    /**
     * Create specific product types
     */
    public function obatKeras(): static
    {
        return $this->state(fn (array $attributes) => [
            'NamaProdukTipe' => 'Obat Keras',
        ]);
    }

    public function obatBebas(): static
    {
        return $this->state(fn (array $attributes) => [
            'NamaProdukTipe' => 'Obat Bebas',
        ]);
    }

    public function suplemen(): static
    {
        return $this->state(fn (array $attributes) => [
            'NamaProdukTipe' => 'Suplemen Kesehatan',
        ]);
    }

    public function alatKesehatan(): static
    {
        return $this->state(fn (array $attributes) => [
            'NamaProdukTipe' => 'Alat Kesehatan',
        ]);
    }

    public function kosmetik(): static
    {
        return $this->state(fn (array $attributes) => [
            'NamaProdukTipe' => 'Kosmetik & Perawatan',
        ]);
    }
}