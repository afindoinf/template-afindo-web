<?php

namespace Database\Factories;

use App\Models\HargaSatuan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HargaSatuan>
 */
class HargaSatuanFactory extends Factory
{
    protected $model = HargaSatuan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $hargaBeli = $this->faker->numberBetween(5000, 100000);
        $margin = $this->faker->numberBetween(20, 50); // 20-50% margin
        $hargaJual = $hargaBeli + ($hargaBeli * $margin / 100);
        
        $satuanOptions = [
            ['id' => 'PCS', 'nama' => 'Pieces', 'konversi' => 1],
            ['id' => 'STRIP', 'nama' => 'Strip', 'konversi' => 10],
            ['id' => 'BOX', 'nama' => 'Box', 'konversi' => 100],
        ];
        
        $satuan = $this->faker->randomElement($satuanOptions);
        
        return [
            'IDSatuan' => $satuan['id'],
            'IDBarang' => null, // Will be set when creating
            'HargaJual' => round($hargaJual * $satuan['konversi']),
            'HargaBeli' => round($hargaBeli * $satuan['konversi']),
            'Konversi' => $satuan['konversi'],
            'IsDefault' => $satuan['konversi'] == 1 ? 1 : 0, // PCS is default
            'NamaSatuan' => $satuan['nama'],
            'NilaiHPP' => round($hargaBeli * $satuan['konversi'] * 0.9), // 90% of purchase price
            'LastHargaBeli' => round($hargaBeli * $satuan['konversi']),
        ];
    }

    /**
     * Indicate that this is the default unit.
     */
    public function default(): static
    {
        return $this->state(fn (array $attributes) => [
            'IsDefault' => 1,
            'Konversi' => 1,
            'IDSatuan' => 'PCS',
            'NamaSatuan' => 'Pieces',
        ]);
    }

    /**
     * Create strip unit pricing.
     */
    public function strip(): static
    {
        return $this->state(function (array $attributes) {
            $basePriceJual = $attributes['HargaJual'] ?? 10000;
            $basePriceBeli = $attributes['HargaBeli'] ?? 8000;
            
            return [
                'IDSatuan' => 'STRIP',
                'NamaSatuan' => 'Strip',
                'Konversi' => 10,
                'HargaJual' => $basePriceJual * 10,
                'HargaBeli' => $basePriceBeli * 10,
                'NilaiHPP' => $basePriceBeli * 10 * 0.9,
                'LastHargaBeli' => $basePriceBeli * 10,
                'IsDefault' => 0,
            ];
        });
    }

    /**
     * Create box unit pricing.
     */
    public function box(): static
    {
        return $this->state(function (array $attributes) {
            $basePriceJual = $attributes['HargaJual'] ?? 10000;
            $basePriceBeli = $attributes['HargaBeli'] ?? 8000;
            
            return [
                'IDSatuan' => 'BOX',
                'NamaSatuan' => 'Box',
                'Konversi' => 100,
                'HargaJual' => $basePriceJual * 100,
                'HargaBeli' => $basePriceBeli * 100,
                'NilaiHPP' => $basePriceBeli * 100 * 0.9,
                'LastHargaBeli' => $basePriceBeli * 100,
                'IsDefault' => 0,
            ];
        });
    }
}