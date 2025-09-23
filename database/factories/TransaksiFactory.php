<?php

namespace Database\Factories;

use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaksi>
 */
class TransaksiFactory extends Factory
{
    protected $model = Transaksi::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tanggalTrans = $this->faker->dateTimeBetween('-1 year', 'now');
        $umurTempo = $this->faker->numberBetween(0, 30);
        $tglJatuhTempo = (clone $tanggalTrans)->modify("+{$umurTempo} days");
        
        $totalTagihan = $this->faker->numberBetween(100000, 5000000);
        $ppnProsen = $this->faker->randomElement([0, 11]); // 0% or 11% PPN
        $ppnNominal = $totalTagihan * $ppnProsen / 100;
        
        return [
            'NoTrans' => function () {
                $model = new Transaksi();
                return $model->getKodeTrans();
            },
            'TanggalTrans' => $tanggalTrans,
            'IDPerson' => null, // Will be set when creating
            'TotalHarga' => $totalTagihan - $ppnNominal,
            'Promo' => 0,
            'Tagihan' => $totalTagihan,
            'NominalDebet' => 0,
            'BuktiBayar' => null,
            'IsVerified' => $this->faker->boolean(80),
            'UserVerify' => null,
            'TglVerify' => $this->faker->optional(0.8)->dateTimeBetween($tanggalTrans, 'now'),
            'IsBayar' => $this->faker->boolean(70),
            'IsDisiapkan' => $this->faker->boolean(60),
            'UserDisiapkan' => null,
            'TglDisiapkan' => $this->faker->optional(0.6)->dateTimeBetween($tanggalTrans, 'now'),
            'IsDikirim' => $this->faker->boolean(50),
            'UserKirim' => null,
            'TglKirim' => $this->faker->optional(0.5)->dateTimeBetween($tanggalTrans, 'now'),
            'UserKurirPengirim' => null,
            'IsSerahCust' => $this->faker->boolean(40),
            'TglSerahCust' => $this->faker->optional(0.4)->dateTimeBetween($tanggalTrans, 'now'),
            'StatusTrans' => $this->faker->randomElement(['SELESAI', 'PENDING', 'BATAL']),
            'JenisBayar' => $this->faker->randomElement(['TUNAI', 'TRANSFER', 'KREDIT']),
            'Ongkir' => $this->faker->numberBetween(0, 50000),
            'TotalTagihan' => $totalTagihan,
            'TipeTrans' => 'OFFLINE',
            'TipeKirim' => $this->faker->randomElement(['PICKUP', 'DELIVERY', 'EKSPEDISI']),
            'JenisTrans' => 'PENJUALAN', // Default, will be overridden
            'NoReferensi' => null,
            'NominalKredit' => $totalTagihan,
            'KetVerify' => null,
            'KetCust' => $this->faker->optional(0.3)->sentence(),
            'MetodeBayar' => $this->faker->randomElement(['TUNAI', 'KREDIT']),
            'NoFaktur' => $this->faker->optional(0.8)->bothify('FKT-####-????'),
            'StatusFaktur' => $this->faker->randomElement(['LUNAS', 'BELUM LUNAS']),
            'TglPenagihan' => $this->faker->optional(0.3)->dateTimeBetween($tanggalTrans, 'now'),
            'NominalRetur' => 0,
            'TagihanSetelahRetur' => $totalTagihan,
            'QtyRetur' => 0,
            'IsVerifRetur' => 0,
            'TglVerifRetur' => null,
            'UserVerifRetur' => null,
            'NoFakturPajak' => $this->faker->optional(0.6)->bothify('FP-####-????'),
            'UmurTempo' => $umurTempo,
            'TglJatuhTempo' => $tglJatuhTempo,
            'DiskonProsen' => $this->faker->numberBetween(0, 10),
            'DiskonNominal' => $this->faker->numberBetween(0, 50000),
            'DiskonCOD' => 0,
            'PPNProsen' => $ppnProsen,
            'PPNNominal' => $ppnNominal,
            'FileFakturPajak' => null,
            'AlasanRetur' => null,
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Transaksi $transaksi) {
            // Generate manual code based on transaction type
            switch ($transaksi->JenisTrans) {
                case 'PEMBELIAN':
                    $transaksi->KodeManual = $transaksi->getKodePembelian();
                    break;
                case 'PENJUALAN':
                    $transaksi->KodeManual = $transaksi->getKodePenjualan();
                    break;
                case 'BAYAR HUTANG':
                    $transaksi->KodeManual = $transaksi->getKodeBayarHutang();
                    break;
                case 'TERIMA PIUTANG':
                    $transaksi->KodeManual = $transaksi->getKodeBayarPiutang();
                    break;
                case 'RETUR JUAL':
                    // KodeManual for return sales will be set manually in seeder
                    break;
            }
            
            $transaksi->save();
        });
    }

    /**
     * Indicate that this is a purchase transaction.
     */
    public function pembelian(): static
    {
        return $this->state(fn (array $attributes) => [
            'JenisTrans' => 'PEMBELIAN',
            'JenisBayar' => 'KREDIT',
            'MetodeBayar' => 'KREDIT',
            'StatusFaktur' => 'BELUM LUNAS',
        ]);
    }

    /**
     * Indicate that this is a sales transaction.
     */
    public function penjualan(): static
    {
        return $this->state(fn (array $attributes) => [
            'JenisTrans' => 'PENJUALAN',
            'StatusTrans' => 'SELESAI',
        ]);
    }

    /**
     * Indicate that this is a debt payment transaction.
     */
    public function bayarHutang(): static
    {
        return $this->state(fn (array $attributes) => [
            'JenisTrans' => 'BAYAR HUTANG',
            'JenisBayar' => 'TUNAI',
            'MetodeBayar' => 'TUNAI',
            'StatusTrans' => 'SELESAI',
            'StatusFaktur' => 'LUNAS',
        ]);
    }

    /**
     * Indicate that this is a receivables payment transaction.
     */
    public function terimaPiutang(): static
    {
        return $this->state(fn (array $attributes) => [
            'JenisTrans' => 'TERIMA PIUTANG',
            'JenisBayar' => 'TUNAI',
            'MetodeBayar' => 'TUNAI',
            'StatusTrans' => 'SELESAI',
            'StatusFaktur' => 'LUNAS',
        ]);
    }

    /**
     * Indicate that this is a return sales transaction.
     */
    public function returJual(): static
    {
        return $this->state(fn (array $attributes) => [
            'JenisTrans' => 'RETUR JUAL',
            'JenisBayar' => 'TUNAI',
            'MetodeBayar' => 'TUNAI',
            'StatusTrans' => 'SELESAI',
            'StatusFaktur' => 'LUNAS',
            'IsBayar' => 1,
            'TipeTrans' => 'OFFLINE',
        ]);
    }

    /**
     * Indicate that this transaction is paid.
     */
    public function lunas(): static
    {
        return $this->state(fn (array $attributes) => [
            'StatusFaktur' => 'LUNAS',
            'IsBayar' => 1,
        ]);
    }

    /**
     * Indicate that this transaction is unpaid.
     */
    public function belumLunas(): static
    {
        return $this->state(fn (array $attributes) => [
            'StatusFaktur' => 'BELUM LUNAS',
            'IsBayar' => 0,
        ]);
    }
}