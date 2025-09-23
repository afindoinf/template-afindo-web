<?php

namespace Database\Factories;

use App\Models\MstSatuan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MstSatuan>
 */
class MstSatuanFactory extends Factory
{
    protected $model = MstSatuan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $usedCodes = [];
        
        $units = [
            ['nama' => 'Botol', 'kode' => 'BTL'],
            ['nama' => 'Tube', 'kode' => 'TUBE'],
            ['nama' => 'Sachet', 'kode' => 'SCH'],
            ['nama' => 'Vial', 'kode' => 'VIAL'],
            ['nama' => 'Ampul', 'kode' => 'AMP'],
            ['nama' => 'Kapsul', 'kode' => 'KAPS'],
            ['nama' => 'Tablet', 'kode' => 'TAB'],
            ['nama' => 'Sirup', 'kode' => 'SYR'],
            ['nama' => 'Salep', 'kode' => 'SAL'],
            ['nama' => 'Krim', 'kode' => 'KRM'],
            ['nama' => 'Tetes', 'kode' => 'TTS'],
            ['nama' => 'Spray', 'kode' => 'SPR'],
            ['nama' => 'Gram', 'kode' => 'GR'],
            ['nama' => 'Kilogram', 'kode' => 'KG'],
            ['nama' => 'Liter', 'kode' => 'LTR'],
            ['nama' => 'Mililiter', 'kode' => 'ML']
        ];
        
        // Filter out already used codes
        $availableUnits = array_filter($units, function($unit) use ($usedCodes) {
            return !in_array($unit['kode'], $usedCodes);
        });
        
        // If no available units, generate a random one
        if (empty($availableUnits)) {
            $randomCode = 'UNIT' . $this->faker->unique()->numberBetween(1000, 9999);
            return [
                'IDSatuan' => $randomCode,
                'NamaSatuan' => 'Unit ' . $randomCode,
                'KodeSatuan' => $randomCode,
                'IsAktif' => 1,
            ];
        }
        
        $selectedUnit = $this->faker->randomElement($availableUnits);
        $usedCodes[] = $selectedUnit['kode'];
        
        return [
            'IDSatuan' => $selectedUnit['kode'],
            'NamaSatuan' => $selectedUnit['nama'],
            'KodeSatuan' => $selectedUnit['kode'],
            'IsAktif' => 1,
        ];
    }

    /**
     * Create specific unit types
     */
    public function pcs(): static
    {
        return $this->state(fn (array $attributes) => [
            'IDSatuan' => 'PCS',
            'NamaSatuan' => 'Pieces',
            'KodeSatuan' => 'PCS',
        ]);
    }

    public function box(): static
    {
        return $this->state(fn (array $attributes) => [
            'IDSatuan' => 'BOX',
            'NamaSatuan' => 'Box',
            'KodeSatuan' => 'BOX',
        ]);
    }

    public function strip(): static
    {
        return $this->state(fn (array $attributes) => [
            'IDSatuan' => 'STRIP',
            'NamaSatuan' => 'Strip',
            'KodeSatuan' => 'STRIP',
        ]);
    }
}