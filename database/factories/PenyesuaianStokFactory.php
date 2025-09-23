<?php

namespace Database\Factories;

use App\Models\PenyesuaianStok;
use App\Models\MstBarang;
use App\Models\MstSatuan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PenyesuaianStok>
 */
class PenyesuaianStokFactory extends Factory
{
    protected $model = PenyesuaianStok::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $stokLama = $this->faker->numberBetween(0, 1000);
        $adjustment = $this->faker->numberBetween(-100, 200);
        $stokBaru = max(0, $stokLama + $adjustment);
        
        return [
            'NoPenyesuaian' => function () {
                $model = new PenyesuaianStok();
                return $model->getKodeTrans();
            },
            'IDBarang' => function () {
                return MstBarang::inRandomOrder()->first()?->IDBarang ?? 'BRG-001';
            },
            'IDSatuan' => function () {
                return MstSatuan::inRandomOrder()->first()?->IDSatuan ?? 'PCS';
            },
            'KodeBatch' => $this->faker->bothify('BATCH-####-??'),
            'Konversi' => $this->faker->randomElement([1, 10, 12, 24, 50, 100]),
            'TglExp' => $this->faker->dateTimeBetween('+6 months', '+3 years'),
            'TglPenyesuaian' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'Stok' => $stokBaru,
            'StokLama' => $stokLama,
        ];
    }



    /**
     * Create stock increase adjustment
     */
    public function stockIncrease(): static
    {
        return $this->state(function (array $attributes) {
            $stokLama = $this->faker->numberBetween(0, 500);
            $increase = $this->faker->numberBetween(50, 300);
            
            return [
                'StokLama' => $stokLama,
                'Stok' => $stokLama + $increase,
            ];
        });
    }

    /**
     * Create stock decrease adjustment
     */
    public function stockDecrease(): static
    {
        return $this->state(function (array $attributes) {
            $stokLama = $this->faker->numberBetween(100, 1000);
            $decrease = $this->faker->numberBetween(10, min(100, $stokLama));
            
            return [
                'StokLama' => $stokLama,
                'Stok' => $stokLama - $decrease,
            ];
        });
    }

    /**
     * Create zero stock adjustment
     */
    public function zeroStock(): static
    {
        return $this->state(function (array $attributes) {
            $stokLama = $this->faker->numberBetween(1, 100);
            
            return [
                'StokLama' => $stokLama,
                'Stok' => 0,
            ];
        });
    }

    /**
     * Create adjustment for specific product and unit
     */
    public function forProduct(string $idBarang, string $idSatuan): static
    {
        return $this->state(fn (array $attributes) => [
            'IDBarang' => $idBarang,
            'IDSatuan' => $idSatuan,
        ]);
    }

    /**
     * Create recent adjustment (within last month)
     */
    public function recent(): static
    {
        return $this->state(fn (array $attributes) => [
            'TglPenyesuaian' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ]);
    }

    /**
     * Create expired product adjustment
     */
    public function expiredProduct(): static
    {
        return $this->state(function (array $attributes) {
            $stokLama = $this->faker->numberBetween(10, 100);
            
            return [
                'TglExp' => $this->faker->dateTimeBetween('-6 months', '-1 month'),
                'StokLama' => $stokLama,
                'Stok' => 0, // Usually expired products are removed
            ];
        });
    }
}