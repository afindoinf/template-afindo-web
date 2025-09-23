<?php

namespace Database\Factories;

use App\Models\MstBarang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MstBarang>
 */
class MstBarangFactory extends Factory
{
    protected $model = MstBarang::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $productTypes = [
            'Obat Keras', 'Obat Bebas', 'Obat Bebas Terbatas', 'Suplemen',
            'Alat Kesehatan', 'Kosmetik', 'Makanan Kesehatan'
        ];

        $brands = [
            'Kimia Farma', 'Kalbe', 'Dexa Medica', 'Sanbe', 'Phapros',
            'Tempo Scan', 'Combiphar', 'Novell', 'Mahakam Beta', 'Bernofarm'
        ];

        $packages = ['Strip', 'Botol', 'Tube', 'Sachet', 'Vial', 'Ampul', 'Kapsul'];

        return [
            'IDBarang' => function () {
                $model = new MstBarang();
                return $model->getKode();
            },
            'NamaBarang' => $this->faker->randomElement([
                'Paracetamol 500mg',
                'Amoxicillin 500mg',
                'Vitamin C 1000mg',
                'Betadine Solution',
                'Hansaplast',
                'Antangin JRG',
                'Bodrex',
                'Promag',
                'OBH Combi',
                'Mylanta'
            ]) . ' ' . $this->faker->randomElement(['Tab', 'Cap', 'Syr', 'Sol', 'Cr']),
            'Gambar1' => null,
            'Gambar2' => null,
            'Gambar3' => null,
            'Gambar4' => null,
            'KodeBarang' => $this->faker->unique()->bothify('BRG-####-???'),
            'IDProdukTipe' => null,
            'MinOrder' => $this->faker->numberBetween(1, 10),
            'UOM' => $this->faker->randomElement(['PCS', 'BOX', 'STRIP', 'BOTOL', 'TUBE']),
            'Brand' => $this->faker->randomElement($brands),
            'Package' => $this->faker->randomElement($packages),
            'Manufacture' => $this->faker->randomElement($brands),
            'NIE' => $this->faker->optional(0.7)->bothify('NIE-########'),
            'StatusRetur' => $this->faker->randomElement(['PRODUCT CAN BE RETURNED', 'PRODUCT CANNOT BE RETURNED']),
            'IsAktif' => 1,
        ];
    }


}
