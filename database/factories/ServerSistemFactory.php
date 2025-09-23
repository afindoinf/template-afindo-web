<?php

namespace Database\Factories;

use App\Models\ServerSistem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServerSistem>
 */
class ServerSistemFactory extends Factory
{
    protected $model = ServerSistem::class;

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
            $data = ServerSistem::select("NoSetting AS id")->orderByRaw("CAST(SUBSTRING(NoSetting, 4) AS UNSIGNED) DESC")->first();
            if ($data) {
                $lastNumber = (int) substr($data->id, 3);
                $counter = $lastNumber + 1;
            } else {
                $counter = 1;
            }
        } else {
            $counter++;
        }
        
        $systemSettings = [
            ['nama' => 'Nama Apotek', 'value1' => 'Apotek Sehat Sejahtera', 'value2' => null, 'value3' => null],
            ['nama' => 'Alamat Apotek', 'value1' => 'Jl. Kesehatan No. 123', 'value2' => 'Jakarta Pusat', 'value3' => '10110'],
            ['nama' => 'No. Telepon', 'value1' => '021-12345678', 'value2' => '021-87654321', 'value3' => null],
            ['nama' => 'Email', 'value1' => 'info@apoteksehat.com', 'value2' => 'admin@apoteksehat.com', 'value3' => null],
            ['nama' => 'Jam Operasional', 'value1' => '08:00', 'value2' => '22:00', 'value3' => 'Senin-Minggu'],
            ['nama' => 'SIPA', 'value1' => 'SIPA-2024-001', 'value2' => '2024-12-31', 'value3' => 'Aktif'],
            ['nama' => 'SIA', 'value1' => 'SIA-2024-001', 'value2' => '2024-12-31', 'value3' => 'Aktif'],
            ['nama' => 'Apoteker Penanggung Jawab', 'value1' => 'Apt. Dr. Ahmad Setiawan', 'value2' => 'STRA-2024-001', 'value3' => null],
            ['nama' => 'Pajak PPN', 'value1' => '11', 'value2' => '%', 'value3' => null],
            ['nama' => 'Mata Uang', 'value1' => 'IDR', 'value2' => 'Rupiah', 'value3' => null],
            ['nama' => 'Format Tanggal', 'value1' => 'dd/mm/yyyy', 'value2' => null, 'value3' => null],
            ['nama' => 'Backup Otomatis', 'value1' => '1', 'value2' => 'Harian', 'value3' => '02:00'],
            ['nama' => 'Notifikasi Stok Minimum', 'value1' => '1', 'value2' => '10', 'value3' => 'unit'],
            ['nama' => 'Notifikasi Expired', 'value1' => '1', 'value2' => '30', 'value3' => 'hari'],
            ['nama' => 'Auto Generate Kode', 'value1' => '1', 'value2' => null, 'value3' => null],
        ];
        
        $setting = $this->faker->randomElement($systemSettings);
        
        return [
            'NoSetting' => $counter,
            'NamaSetting' => $setting['nama'],
            'Value1' => $setting['value1'],
            'Value2' => $setting['value2'],
            'Value3' => $setting['value3'],
        ];
    }

    /**
     * Create pharmacy info settings
     */
    public function pharmacyInfo(): static
    {
        return $this->state(fn (array $attributes) => [
            'NamaSetting' => 'Nama Apotek',
            'Value1' => 'Apotek Sehat Sejahtera',
            'Value2' => null,
            'Value3' => null,
        ]);
    }

    /**
     * Create tax settings
     */
    public function taxSettings(): static
    {
        return $this->state(fn (array $attributes) => [
            'NamaSetting' => 'Pajak PPN',
            'Value1' => '11',
            'Value2' => '%',
            'Value3' => null,
        ]);
    }

    /**
     * Create notification settings
     */
    public function notificationSettings(): static
    {
        return $this->state(fn (array $attributes) => [
            'NamaSetting' => 'Notifikasi Stok Minimum',
            'Value1' => '1',
            'Value2' => '10',
            'Value3' => 'unit',
        ]);
    }

    /**
     * Create backup settings
     */
    public function backupSettings(): static
    {
        return $this->state(fn (array $attributes) => [
            'NamaSetting' => 'Backup Otomatis',
            'Value1' => '1',
            'Value2' => 'Harian',
            'Value3' => '02:00',
        ]);
    }
}