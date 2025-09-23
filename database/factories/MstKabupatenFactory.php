<?php

namespace Database\Factories;

use App\Models\MstKabupaten;
use App\Models\MstProvinsi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MstKabupaten>
 */
class MstKabupatenFactory extends Factory
{
    protected $model = MstKabupaten::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Sample kabupaten data for different provinces
        $kabupatenData = [
            '31' => [ // DKI Jakarta
                ['id' => '01', 'nama' => 'Kepulauan Seribu'],
                ['id' => '71', 'nama' => 'Jakarta Selatan'],
                ['id' => '72', 'nama' => 'Jakarta Timur'],
                ['id' => '73', 'nama' => 'Jakarta Pusat'],
                ['id' => '74', 'nama' => 'Jakarta Barat'],
                ['id' => '75', 'nama' => 'Jakarta Utara'],
            ],
            '32' => [ // Jawa Barat
                ['id' => '01', 'nama' => 'Bogor'],
                ['id' => '02', 'nama' => 'Sukabumi'],
                ['id' => '03', 'nama' => 'Cianjur'],
                ['id' => '04', 'nama' => 'Bandung'],
                ['id' => '05', 'nama' => 'Garut'],
                ['id' => '06', 'nama' => 'Tasikmalaya'],
                ['id' => '07', 'nama' => 'Ciamis'],
                ['id' => '08', 'nama' => 'Kuningan'],
                ['id' => '09', 'nama' => 'Cirebon'],
                ['id' => '10', 'nama' => 'Majalengka'],
                ['id' => '71', 'nama' => 'Kota Bogor'],
                ['id' => '72', 'nama' => 'Kota Sukabumi'],
                ['id' => '73', 'nama' => 'Kota Bandung'],
                ['id' => '74', 'nama' => 'Kota Cirebon'],
                ['id' => '75', 'nama' => 'Kota Bekasi'],
                ['id' => '76', 'nama' => 'Kota Depok'],
                ['id' => '77', 'nama' => 'Kota Cimahi'],
                ['id' => '78', 'nama' => 'Kota Tasikmalaya'],
                ['id' => '79', 'nama' => 'Kota Banjar'],
            ],
            '33' => [ // Jawa Tengah
                ['id' => '01', 'nama' => 'Cilacap'],
                ['id' => '02', 'nama' => 'Banyumas'],
                ['id' => '03', 'nama' => 'Purbalingga'],
                ['id' => '04', 'nama' => 'Banjarnegara'],
                ['id' => '05', 'nama' => 'Kebumen'],
                ['id' => '06', 'nama' => 'Purworejo'],
                ['id' => '07', 'nama' => 'Wonosobo'],
                ['id' => '08', 'nama' => 'Magelang'],
                ['id' => '09', 'nama' => 'Boyolali'],
                ['id' => '10', 'nama' => 'Klaten'],
                ['id' => '71', 'nama' => 'Kota Magelang'],
                ['id' => '72', 'nama' => 'Kota Surakarta'],
                ['id' => '73', 'nama' => 'Kota Salatiga'],
                ['id' => '74', 'nama' => 'Kota Semarang'],
                ['id' => '75', 'nama' => 'Kota Pekalongan'],
                ['id' => '76', 'nama' => 'Kota Tegal'],
            ],
            '35' => [ // Jawa Timur
                ['id' => '01', 'nama' => 'Pacitan'],
                ['id' => '02', 'nama' => 'Ponorogo'],
                ['id' => '03', 'nama' => 'Trenggalek'],
                ['id' => '04', 'nama' => 'Tulungagung'],
                ['id' => '05', 'nama' => 'Blitar'],
                ['id' => '06', 'nama' => 'Kediri'],
                ['id' => '07', 'nama' => 'Malang'],
                ['id' => '08', 'nama' => 'Lumajang'],
                ['id' => '09', 'nama' => 'Jember'],
                ['id' => '10', 'nama' => 'Banyuwangi'],
                ['id' => '71', 'nama' => 'Kota Kediri'],
                ['id' => '72', 'nama' => 'Kota Blitar'],
                ['id' => '73', 'nama' => 'Kota Malang'],
                ['id' => '74', 'nama' => 'Kota Probolinggo'],
                ['id' => '75', 'nama' => 'Kota Pasuruan'],
                ['id' => '76', 'nama' => 'Kota Mojokerto'],
                ['id' => '77', 'nama' => 'Kota Madiun'],
                ['id' => '78', 'nama' => 'Kota Surabaya'],
                ['id' => '79', 'nama' => 'Kota Batu'],
            ]
        ];
        
        // Get available provinces or use default
        $availableProvinces = array_keys($kabupatenData);
        $selectedProvince = $this->faker->randomElement($availableProvinces);
        $kabupatenList = $kabupatenData[$selectedProvince];
        $selectedKabupaten = $this->faker->randomElement($kabupatenList);
        
        return [
            'IDKab' => $selectedKabupaten['id'],
            'NamaKab' => $selectedKabupaten['nama'],
            'IDProv' => $selectedProvince,
        ];
    }

    /**
     * Create kabupaten for specific province
     */
    public function forProvince(string $provinceId): static
    {
        return $this->state(function (array $attributes) use ($provinceId) {
            $kabupatenData = [
                '31' => [ // DKI Jakarta
                    ['id' => '01', 'nama' => 'Kepulauan Seribu'],
                    ['id' => '71', 'nama' => 'Jakarta Selatan'],
                    ['id' => '72', 'nama' => 'Jakarta Timur'],
                    ['id' => '73', 'nama' => 'Jakarta Pusat'],
                    ['id' => '74', 'nama' => 'Jakarta Barat'],
                    ['id' => '75', 'nama' => 'Jakarta Utara'],
                ],
                '32' => [ // Jawa Barat
                    ['id' => '01', 'nama' => 'Bogor'],
                    ['id' => '02', 'nama' => 'Sukabumi'],
                    ['id' => '03', 'nama' => 'Cianjur'],
                    ['id' => '04', 'nama' => 'Bandung'],
                    ['id' => '71', 'nama' => 'Kota Bogor'],
                    ['id' => '72', 'nama' => 'Kota Sukabumi'],
                    ['id' => '73', 'nama' => 'Kota Bandung'],
                    ['id' => '76', 'nama' => 'Kota Depok'],
                ],
            ];
            
            $kabupatenList = $kabupatenData[$provinceId] ?? $kabupatenData['32'];
            $selectedKabupaten = $this->faker->randomElement($kabupatenList);
            
            return [
                'IDKab' => $selectedKabupaten['id'],
                'NamaKab' => $selectedKabupaten['nama'],
                'IDProv' => $provinceId,
            ];
        });
    }
}