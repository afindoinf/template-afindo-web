<?php

namespace Database\Factories;

use App\Models\ItemTransaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ItemTransaksi>
 */
class ItemTransaksiFactory extends Factory
{
    protected $model = ItemTransaksi::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $qty = $this->faker->numberBetween(1, 20);
        $hargaNormal = $this->faker->numberBetween(5000, 50000);
        $diskonProsen = $this->faker->numberBetween(0, 15);
        $diskonNominal = $hargaNormal * $diskonProsen / 100;
        $hargaJadi = $hargaNormal - $diskonNominal;
        $total = $qty * $hargaJadi;
        
        return [
            'NoUrut' => 1, // Will be set when creating
            'QtyDebet' => $qty,
            'HargaNormal' => $hargaNormal,
            'Total' => $total,
            'NoTrans' => null, // Will be set when creating
            'Keterangan' => $this->faker->optional(0.3)->sentence(),
            'HargaJadi' => $hargaJadi,
            'QtyKredit' => 0,
            'IDSatuan' => 'PCS', // Default unit
            'IDBarang' => null, // Will be set when creating
            'Konversi' => 1,
            'KodeBatch' => $this->faker->optional(0.7)->bothify('BATCH-####-??'),
            'TglExp' => $this->faker->optional(0.8)->dateTimeBetween('now', '+2 years'),
            'NilaiHPP' => $hargaNormal * 0.8, // 80% of normal price as HPP
            'DiskonProsen' => $diskonProsen,
            'DiskonNominal' => $diskonNominal,
        ];
    }

    /**
     * Set specific quantity.
     */
    public function quantity(int $qty): static
    {
        return $this->state(function (array $attributes) use ($qty) {
            $hargaJadi = $attributes['HargaJadi'] ?? 10000;
            return [
                'QtyDebet' => $qty,
                'Total' => $qty * $hargaJadi,
            ];
        });
    }

    /**
     * Set specific price.
     */
    public function price(int $price): static
    {
        return $this->state(function (array $attributes) use ($price) {
            $qty = $attributes['QtyDebet'] ?? 1;
            $diskonProsen = $attributes['DiskonProsen'] ?? 0;
            $diskonNominal = $price * $diskonProsen / 100;
            $hargaJadi = $price - $diskonNominal;
            
            return [
                'HargaNormal' => $price,
                'HargaJadi' => $hargaJadi,
                'Total' => $qty * $hargaJadi,
                'NilaiHPP' => $price * 0.8,
                'DiskonNominal' => $diskonNominal,
            ];
        });
    }

    /**
     * Set specific discount.
     */
    public function discount(int $discountPercent): static
    {
        return $this->state(function (array $attributes) use ($discountPercent) {
            $hargaNormal = $attributes['HargaNormal'] ?? 10000;
            $qty = $attributes['QtyDebet'] ?? 1;
            $diskonNominal = $hargaNormal * $discountPercent / 100;
            $hargaJadi = $hargaNormal - $diskonNominal;
            
            return [
                'DiskonProsen' => $discountPercent,
                'DiskonNominal' => $diskonNominal,
                'HargaJadi' => $hargaJadi,
                'Total' => $qty * $hargaJadi,
            ];
        });
    }

    /**
     * Set unit type.
     */
    public function unit(string $unitId, int $konversi = 1): static
    {
        return $this->state(fn (array $attributes) => [
            'IDSatuan' => $unitId,
            'Konversi' => $konversi,
        ]);
    }

    /**
     * Set strip unit.
     */
    public function strip(): static
    {
        return $this->unit('STRIP', 10);
    }

    /**
     * Set box unit.
     */
    public function box(): static
    {
        return $this->unit('BOX', 100);
    }

    /**
     * Add expiry date.
     */
    public function withExpiry(): static
    {
        return $this->state(fn (array $attributes) => [
            'TglExp' => $this->faker->dateTimeBetween('+6 months', '+2 years'),
        ]);
    }

    /**
     * Add batch code.
     */
    public function withBatch(): static
    {
        return $this->state(fn (array $attributes) => [
            'KodeBatch' => $this->faker->bothify('BATCH-####-??'),
        ]);
    }
}