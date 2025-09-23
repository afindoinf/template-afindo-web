<?php

namespace Database\Factories;

use App\Models\DiskonBarang;
use App\Models\MstBarang;
use App\Models\HargaSatuan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DiskonBarang>
 */
class DiskonBarangFactory extends Factory
{
    protected $model = DiskonBarang::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Generate quantity tiers for discounts
        $quantityTiers = [
            ['bawah' => 1, 'atas' => 10, 'diskon' => 0],
            ['bawah' => 11, 'atas' => 50, 'diskon' => 5],
            ['bawah' => 51, 'atas' => 100, 'diskon' => 10],
            ['bawah' => 101, 'atas' => 500, 'diskon' => 15],
            ['bawah' => 501, 'atas' => 999999, 'diskon' => 20],
        ];
        
        $selectedTier = $this->faker->randomElement($quantityTiers);
        
        return [
            'NoUrut' => 1, // Will be set properly in configure method
            'JumlahBawah' => $selectedTier['bawah'],
            'JumlahAtas' => $selectedTier['atas'],
            'ProsenDiskon' => $selectedTier['diskon'],
            'IsSeterusnya' => $selectedTier['atas'] >= 999999 ? 1 : 0,
            'IDSatuan' => null, // Will be set when creating
            'IDBarang' => null, // Will be set when creating
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterMaking(function (DiskonBarang $diskon) {
            // Set NoUrut if not already set
            if ($diskon->IDBarang && $diskon->IDSatuan) {
                $diskon->NoUrut = $diskon->getNoUrut($diskon->IDBarang, $diskon->IDSatuan);
            }
        });
    }

    /**
     * Create discount for specific product and unit
     */
    public function forProduct(string $idBarang, string $idSatuan): static
    {
        return $this->state(function (array $attributes) use ($idBarang, $idSatuan) {
            $diskonModel = new DiskonBarang();
            $noUrut = $diskonModel->getNoUrut($idBarang, $idSatuan);
            
            return [
                'IDBarang' => $idBarang,
                'IDSatuan' => $idSatuan,
                'NoUrut' => $noUrut,
            ];
        });
    }

    /**
     * Create quantity-based discount tiers
     */
    public function tier1(): static
    {
        return $this->state(fn (array $attributes) => [
            'JumlahBawah' => 1,
            'JumlahAtas' => 10,
            'ProsenDiskon' => 0,
            'IsSeterusnya' => 0,
        ]);
    }

    public function tier2(): static
    {
        return $this->state(fn (array $attributes) => [
            'JumlahBawah' => 11,
            'JumlahAtas' => 50,
            'ProsenDiskon' => 5,
            'IsSeterusnya' => 0,
        ]);
    }

    public function tier3(): static
    {
        return $this->state(fn (array $attributes) => [
            'JumlahBawah' => 51,
            'JumlahAtas' => 100,
            'ProsenDiskon' => 10,
            'IsSeterusnya' => 0,
        ]);
    }

    public function tier4(): static
    {
        return $this->state(fn (array $attributes) => [
            'JumlahBawah' => 101,
            'JumlahAtas' => 500,
            'ProsenDiskon' => 15,
            'IsSeterusnya' => 0,
        ]);
    }

    public function tier5(): static
    {
        return $this->state(fn (array $attributes) => [
            'JumlahBawah' => 501,
            'JumlahAtas' => 999999,
            'ProsenDiskon' => 20,
            'IsSeterusnya' => 1,
        ]);
    }

    /**
     * Create wholesale discount
     */
    public function wholesale(): static
    {
        return $this->state(fn (array $attributes) => [
            'JumlahBawah' => 100,
            'JumlahAtas' => 999999,
            'ProsenDiskon' => $this->faker->numberBetween(15, 25),
            'IsSeterusnya' => 1,
        ]);
    }

    /**
     * Create retail discount
     */
    public function retail(): static
    {
        return $this->state(fn (array $attributes) => [
            'JumlahBawah' => 1,
            'JumlahAtas' => 10,
            'ProsenDiskon' => $this->faker->numberBetween(0, 5),
            'IsSeterusnya' => 0,
        ]);
    }
}