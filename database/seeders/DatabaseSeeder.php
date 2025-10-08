<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MstSatuan;
use App\Models\MstProdukTipe;
use App\Models\AksesLevel;
use App\Models\ServerFitur;
use App\Models\FiturLevel;
use App\Models\MstUser;
use App\Models\MstPerson;
use App\Models\MstBarang;
use App\Models\HargaSatuan;
use App\Models\DiskonBarang;
use App\Models\Transaksi;
use App\Models\ItemTransaksi;
use App\Models\MstInfo;
use App\Models\ServerSistem;
use App\Models\PenyesuaianStok;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('Starting database seeding...');

        DB::beginTransaction();

        try {
            // Clear existing data
            $this->clearExistingData();

            // Seed master data
            $this->seedMasterData();

            // Seed products and pricing
            $this->seedProductsAndPricing();

            // Seed transactions
            $this->seedTransactions();

            // Seed system data
            $this->seedSystemData();

            DB::commit();
            $this->command->info('Database seeding completed successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            $this->command->error('Error seeding database: ' . $e->getMessage());
            throw $e;
        }
    }

    private function clearExistingData(): void
    {
        $this->command->info('Checking existing data (insert if not exist mode)...');
        // Data yang sudah ada tidak akan dihapus, hanya akan menambahkan data baru jika belum ada
    }

    private function seedMasterData(): void
    {
        $this->command->info('Seeding master data...');

        // Create units from pbf.sql data
        $satuanData = [
            ['IDSatuan' => 'AMPUL', 'NamaSatuan' => 'AMPUL', 'KodeSatuan' => 'AMP', 'IsAktif' => 1],
            ['IDSatuan' => 'BOTOL', 'NamaSatuan' => 'BOTOL', 'KodeSatuan' => 'BOT', 'IsAktif' => 1],
            ['IDSatuan' => 'BOX', 'NamaSatuan' => 'BOX', 'KodeSatuan' => 'BOX', 'IsAktif' => 1],
            ['IDSatuan' => 'DOSE', 'NamaSatuan' => 'DOSE', 'KodeSatuan' => 'DOSE', 'IsAktif' => 1],
            ['IDSatuan' => 'GRAM', 'NamaSatuan' => 'GRAM', 'KodeSatuan' => 'GR', 'IsAktif' => 1],
            ['IDSatuan' => 'INHALER', 'NamaSatuan' => 'INHALER', 'KodeSatuan' => 'INH', 'IsAktif' => 1],
            ['IDSatuan' => 'KAPLET', 'NamaSatuan' => 'KAPLET', 'KodeSatuan' => 'KAPL', 'IsAktif' => 1],
            ['IDSatuan' => 'KAPSUL', 'NamaSatuan' => 'KAPSUL', 'KodeSatuan' => 'KAPS', 'IsAktif' => 1],
            ['IDSatuan' => 'LITER', 'NamaSatuan' => 'LITER', 'KodeSatuan' => 'L', 'IsAktif' => 1],
            ['IDSatuan' => 'MILILITER', 'NamaSatuan' => 'MILILITER', 'KodeSatuan' => 'ML', 'IsAktif' => 1],
            ['IDSatuan' => 'PATCH', 'NamaSatuan' => 'PATCH', 'KodeSatuan' => 'PATCH', 'IsAktif' => 1],
            ['IDSatuan' => 'PCS', 'NamaSatuan' => 'PIECES', 'KodeSatuan' => 'PCS', 'IsAktif' => 1],
            ['IDSatuan' => 'PLABOT', 'NamaSatuan' => 'PLABOT', 'KodeSatuan' => 'PLABOT', 'IsAktif' => 1],
            ['IDSatuan' => 'SACHET', 'NamaSatuan' => 'SACHET', 'KodeSatuan' => 'SACH', 'IsAktif' => 1],
            ['IDSatuan' => 'SALEP', 'NamaSatuan' => 'SALEP', 'KodeSatuan' => 'SLP', 'IsAktif' => 1],
            ['IDSatuan' => 'SIRUP', 'NamaSatuan' => 'SIRUP', 'KodeSatuan' => 'SIR', 'IsAktif' => 1],
            ['IDSatuan' => 'STRIP', 'NamaSatuan' => 'STRIP', 'KodeSatuan' => 'STRIP', 'IsAktif' => 1],
            ['IDSatuan' => 'SUPPOSITORIA', 'NamaSatuan' => 'SUPPOSITORIA', 'KodeSatuan' => 'SUPP', 'IsAktif' => 1],
            ['IDSatuan' => 'TABLET', 'NamaSatuan' => 'TABLET', 'KodeSatuan' => 'TAB', 'IsAktif' => 1],
            ['IDSatuan' => 'TETES', 'NamaSatuan' => 'TETES', 'KodeSatuan' => 'GTT', 'IsAktif' => 1],
            ['IDSatuan' => 'TUBE', 'NamaSatuan' => 'TUBE', 'KodeSatuan' => 'TUBE', 'IsAktif' => 1],
            ['IDSatuan' => 'UNIT', 'NamaSatuan' => 'UNIT', 'KodeSatuan' => 'IU', 'IsAktif' => 1],
            ['IDSatuan' => 'VIAL', 'NamaSatuan' => 'VIAL', 'KodeSatuan' => 'VIAL', 'IsAktif' => 1]
        ];

        foreach ($satuanData as $satuan) {
            MstSatuan::firstOrCreate(
                ['IDSatuan' => $satuan['IDSatuan']],
                $satuan
            );
        }

        // Skip creating provinces, kabupatens, kecamatans, and desas - data already exists

        // Create product types from pbf.sql data
        $produkTipeData = [
            ['IDProdukTipe' => 'TIP-2025-000001', 'NamaProdukTipe' => 'Reguler', 'IsAktif' => 1],
            ['IDProdukTipe' => 'TIP-2025-000002', 'NamaProdukTipe' => 'Obat Obat Tertentu / OOT', 'IsAktif' => 1],
            ['IDProdukTipe' => 'TIP-2025-000003', 'NamaProdukTipe' => 'Prekursor Farmasi', 'IsAktif' => 1],
            ['IDProdukTipe' => 'TIP-2025-000004', 'NamaProdukTipe' => 'Psikotropika', 'IsAktif' => 1],
            ['IDProdukTipe' => 'TIP-2025-000006', 'NamaProdukTipe' => 'Narkotika', 'IsAktif' => 1]
        ];

        foreach ($produkTipeData as $produkTipe) {
            MstProdukTipe::firstOrCreate(
                ['IDProdukTipe' => $produkTipe['IDProdukTipe']],
                $produkTipe
            );
        }
    }

    private function seedProductsAndPricing(): void
    {
        $this->command->info('Seeding products and pricing...');

        // Create suppliers and customers from pbf.sql data
        $personData = [
            ['IDPerson' => 'PL0001', 'NamaUsaha' => 'BioCare Distribusi', 'NoHP' => '087745678901', 'Alamat' => 'Jombang', 'IDDesa' => '3517082017', 'IDKec' => '351708', 'IDKab' => '3517', 'IDProv' => '35', 'TglRegistrasi' => '2025-07-09 13:31:58', 'Email' => null, 'Password' => null, 'KoorLat' => null, 'KoorLong' => null, 'NamaPIC' => 'Farida', 'IsSupplier' => 0, 'TglVerifikasi' => '2025-07-09 13:31:58', 'IsVerified' => 1, 'NPWP' => '12.345.678.9-001.123', 'FileNPWP' => '1752042718_Menu - Grafika Restaurant.pdf', 'KTP' => '3175091201900001', 'FileKTP' => '1752042718_Menu - Cafe &amp; Resto Gumitir.pdf', 'SIA' => 'SIA-01/PKM/2023', 'FileSIA' => '1752042718_Menu - Warung Ndeso Rajwa.pdf', 'SIPA' => 'SIPA-001/APT/2023', 'FileSIPA' => '1752042718_Menu - Warung Prasmanan Cak Put.pdf', 'CDOB' => 'CDOB/01/JKT/0001/2023', 'FileCDOB' => '1752042718_Menu - Yogi Cafe &amp; Resto.pdf', 'Spesimen' => 'SPESIMEN/001/A/2023', 'FileSpesimen' => '1752042718_Menu Breakfast - Thewisma Restaurant.pdf'],
            ['IDPerson' => 'PL0002', 'NamaUsaha' => 'Anugrah Farma Sejahtera', 'NoHP' => '085167890123', 'Alamat' => 'Jombang', 'IDDesa' => '3517082017', 'IDKec' => '351708', 'IDKab' => '3517', 'IDProv' => '35', 'TglRegistrasi' => '2025-07-09 13:38:10', 'Email' => null, 'Password' => null, 'KoorLat' => null, 'KoorLong' => null, 'NamaPIC' => 'Sara', 'IsSupplier' => 0, 'TglVerifikasi' => '2025-07-09 13:38:10', 'IsVerified' => 1, 'NPWP' => '98.765.432.1-002.456', 'FileNPWP' => '1752043090_Menu - Grafika Restaurant.pdf', 'KTP' => '3276011503850002', 'FileKTP' => '1752043090_Menu - Warung Prasmanan Cak Put.pdf', 'SIA' => 'SIA-02/BKS/2022', 'FileSIA' => '1752043090_Menu - Warung Ndeso Rajwa.pdf', 'SIPA' => 'SIPA-045/JKT/2024', 'FileSIPA' => '1752043090_Menu - Cafe &amp; Resto Gumitir.pdf', 'CDOB' => 'CDOB/02/BDG/0002/2024', 'FileCDOB' => '1752043090_Menu Breakfast - Thewisma Restaurant.pdf', 'Spesimen' => 'SPESIMEN/002/B/2024', 'FileSpesimen' => '1752043090_Menu - Yogi Cafe &amp; Resto.pdf'],
            ['IDPerson' => 'PL0003', 'NamaUsaha' => 'CV. Sehat Prima Distribusi', 'NoHP' => '089911223344', 'Alamat' => 'Jombang', 'IDDesa' => '3517082017', 'IDKec' => '351708', 'IDKab' => '3517', 'IDProv' => '35', 'TglRegistrasi' => '2025-07-14 00:00:00', 'Email' => null, 'Password' => null, 'KoorLat' => null, 'KoorLong' => null, 'NamaPIC' => 'Ulil', 'IsSupplier' => 0, 'TglVerifikasi' => '2025-07-14 14:02:14', 'IsVerified' => 1, 'NPWP' => '21.234.567.8-111.222', 'FileNPWP' => '1752476534_ktppria.png', 'KTP' => '3315123101790003', 'FileKTP' => '1752476534_ktppria.png', 'SIA' => 'SIA/123/SBY/2023', 'FileSIA' => '1752476534_ktppria.png', 'SIPA' => 'SIPA/124/SBY/2023', 'FileSIPA' => '1752476534_ktppria.png', 'CDOB' => 'CDOB-045/SBY/2023', 'FileCDOB' => '1752476534_ktppria.png', 'Spesimen' => 'SP-003-CJ', 'FileSpesimen' => '1752476534_ktppria.png'],
            ['IDPerson' => 'SP0001', 'NamaUsaha' => 'PharmaLink Nusantara', 'NoHP' => '089612345678', 'Alamat' => 'Jombang', 'IDDesa' => '3517082017', 'IDKec' => '351708', 'IDKab' => '3517', 'IDProv' => '35', 'TglRegistrasi' => '2025-07-09 12:59:29', 'Email' => 'farhan@testing.com', 'Password' => null, 'KoorLat' => null, 'KoorLong' => null, 'NamaPIC' => 'Farhan', 'IsSupplier' => 1, 'TglVerifikasi' => null, 'IsVerified' => null, 'NPWP' => null, 'FileNPWP' => null, 'KTP' => null, 'FileKTP' => null, 'SIA' => null, 'FileSIA' => null, 'SIPA' => null, 'FileSIPA' => null, 'CDOB' => null, 'FileCDOB' => null, 'Spesimen' => null, 'FileSpesimen' => null],
            ['IDPerson' => 'SP0002', 'NamaUsaha' => 'Medisource Globalindo', 'NoHP' => '083890123457', 'Alamat' => 'Jombang', 'IDDesa' => '3517082017', 'IDKec' => '351708', 'IDKab' => '3517', 'IDProv' => '35', 'TglRegistrasi' => '2025-07-09 13:02:42', 'Email' => 'budi@testing.com', 'Password' => null, 'KoorLat' => null, 'KoorLong' => null, 'NamaPIC' => 'Budi', 'IsSupplier' => 1, 'TglVerifikasi' => null, 'IsVerified' => null, 'NPWP' => null, 'FileNPWP' => null, 'KTP' => null, 'FileKTP' => null, 'SIA' => null, 'FileSIA' => null, 'SIPA' => null, 'FileSIPA' => null, 'CDOB' => null, 'FileCDOB' => null, 'Spesimen' => null, 'FileSpesimen' => null],
            ['IDPerson' => 'SP0003', 'NamaUsaha' => 'PT. Citra Farma Logistik', 'NoHP' => '088123456789', 'Alamat' => 'Jombang', 'IDDesa' => '3517082017', 'IDKec' => '351708', 'IDKab' => '3517', 'IDProv' => '35', 'TglRegistrasi' => '2025-07-15 00:00:00', 'Email' => 'nurul@testing.com', 'Password' => null, 'KoorLat' => null, 'KoorLong' => null, 'NamaPIC' => 'Nurul', 'IsSupplier' => 1, 'TglVerifikasi' => null, 'IsVerified' => null, 'NPWP' => null, 'FileNPWP' => null, 'KTP' => null, 'FileKTP' => null, 'SIA' => null, 'FileSIA' => null, 'SIPA' => null, 'FileSIPA' => null, 'CDOB' => null, 'FileCDOB' => null, 'Spesimen' => null, 'FileSpesimen' => null],
            ['IDPerson' => 'SP0004', 'NamaUsaha' => 'PharmaNusa Medika', 'NoHP' => '087899098321', 'Alamat' => 'Jombang', 'IDDesa' => '3517082017', 'IDKec' => '351708', 'IDKab' => '3517', 'IDProv' => '35', 'TglRegistrasi' => '2025-07-17 00:00:00', 'Email' => 'bima@testing.com', 'Password' => null, 'KoorLat' => null, 'KoorLong' => null, 'NamaPIC' => 'Bima', 'IsSupplier' => 1, 'TglVerifikasi' => null, 'IsVerified' => null, 'NPWP' => null, 'FileNPWP' => null, 'KTP' => null, 'FileKTP' => null, 'SIA' => null, 'FileSIA' => null, 'SIPA' => null, 'FileSIPA' => null, 'CDOB' => null, 'FileCDOB' => null, 'Spesimen' => null, 'FileSpesimen' => null]
        ];

        foreach ($personData as $person) {
            MstPerson::firstOrCreate(
                ['IDPerson' => $person['IDPerson']],
                $person
            );
        }

        // Create products with sequence
        $this->seedMstBarang();
        $products = MstBarang::with('hargaSatuan')->get();

        // Create pricing for each product (insert if not exist)
        foreach ($products as $product) {
            // Default PCS unit pricing
            $existingPCS = HargaSatuan::where('IDBarang', $product->IDBarang)
                ->where('IDSatuan', 'PCS')
                ->first();
            if (!$existingPCS) {
                HargaSatuan::factory()->default()->create([
                    'IDBarang' => $product->IDBarang,
                ]);
            }

            // Strip unit pricing (70% chance)
            $existingStrip = HargaSatuan::where('IDBarang', $product->IDBarang)
                ->where('IDSatuan', 'STRIP')
                ->first();
            if (!$existingStrip && fake()->boolean(70)) {
                HargaSatuan::factory()->strip()->create([
                    'IDBarang' => $product->IDBarang,
                ]);
            }

            // Box unit pricing (40% chance)
            $existingBox = HargaSatuan::where('IDBarang', $product->IDBarang)
                ->where('IDSatuan', 'BOX')
                ->first();
            if (!$existingBox && fake()->boolean(40)) {
                HargaSatuan::factory()->box()->create([
                    'IDBarang' => $product->IDBarang,
                ]);
            }

            // Create discounts for some products
            $existingDiscounts = DiskonBarang::where('IDBarang', $product->IDBarang)->count();
            if ($existingDiscounts == 0 && fake()->boolean(60)) {
                $hargaSatuans = HargaSatuan::where('IDBarang', $product->IDBarang)->get();
                foreach ($hargaSatuans as $harga) {
                    DiskonBarang::factory()->tier1()->create([
                        'IDBarang' => $product->IDBarang,
                        'IDSatuan' => $harga->IDSatuan,
                    ]);

                    if (fake()->boolean(50)) {
                        DiskonBarang::factory()->tier2()->create([
                            'IDBarang' => $product->IDBarang,
                            'IDSatuan' => $harga->IDSatuan,
                        ]);
                    }
                }
            }
        }
    }

    private function seedTransactions(): void
    {
        $this->command->info('Seeding transactions...');

        $suppliers = MstPerson::where('IsSupplier', 1)->get();
        $customers = MstPerson::where('IsSupplier', 0)->get();
        $products = MstBarang::with('hargaSatuan')->get();

        // Create purchase transactions with sequence
        $this->seedTransaksiPembelian($suppliers, $products);

        // Create sales transactions with sequence
        $this->seedTransaksiPenjualan($customers, $products);

        // Create debt payment transactions with sequence
        $this->seedTransaksiBayarHutang();

        // Create receivable payment transactions with sequence
        $this->seedTransaksiTerimaPiutang();

        // Create stock adjustments with sequence
        $this->seedPenyesuaianStok($products);

        // Create return sales transactions with sequence
        $this->seedReturJual($customers, $products);
    }

    private function seedSystemData(): void
    {
        $this->command->info('Seeding system data...');

        // Create system information with sequence
        $this->seedMstInfo();

        // Create access level with sequence
        $this->seedAksesLevel();

        // Seed MstUser with admin user
        $this->seedMstUser();

        //Seed server fitur
        $this->seedServerFitur();

        //Seed fiturlevel
        $this->seedFiturLevel();

    }

    /**
     * Seed AksesLevel with default roles (insert if not exist)
     */
    private function seedAksesLevel(): void
    {
        $accessLevels = [
            [
                'KodeLevel' => 1,
                'NamaLevel' => 'Administrator',
                'IsAktif' => 1
            ],
            [
                'KodeLevel' => 2,
                'NamaLevel' => 'Manager',
                'IsAktif' => 1
            ],
            [
                'KodeLevel' => 3,
                'NamaLevel' => 'Supervisor',
                'IsAktif' => 1
            ],
            [
                'KodeLevel' => 4,
                'NamaLevel' => 'Staff',
                'IsAktif' => 1
            ],
            [
                'KodeLevel' => 5,
                'NamaLevel' => 'Operator',
                'IsAktif' => 1
            ]
        ];

        foreach ($accessLevels as $level) {
            if (!AksesLevel::where('KodeLevel', $level['KodeLevel'])->exists()) {
                AksesLevel::create($level);
                $this->command->info("Created {$level['NamaLevel']} role.");
            }
        }
    }

    /**
     * Seed MstUser with admin user (insert if not exist)
     */
    private function seedMstUser(): void
    {
        // Check if admin user already exists
        if (!MstUser::where('IDUser', 'USR-2025-000001')->exists()) {
            // Create admin user using factory with specific values
            MstUser::factory()
                ->state([
                    'IDUser' => 'USR-2025-000001',
                    'NamaLengkap' => 'Administrator',
                    'UserName' => 'admin',
                    'Email' => 'develop.afindo@gmail.com',
                    'Password' => '$2y$12$tNLe1FNiA/5vIoEkWnTnDuxxsj0/m76dsgmyssHS1HdyOcKm5yvmm',
                    'Alamat' => 'Jl. Wachid Hasyim No 137 Jombang, Jawa Timur Indonesia - 61411',
                    'NoHP' => '085706008846',
                    'IsAktif' => 1,
                    'KodeLevel' => 1,
                    'StatusUser' => 'ACTIVE',
                    'TglDaftar' => now(),
                ])
                ->create();

            $this->command->info('Admin user created successfully.');
        } else {
            $this->command->info('Admin user already exists, skipping...');
        }
    }



    /**
     * Seed MstBarang dengan sequence (insert if not exist)
     */
    private function seedMstBarang(): void
    {
        // Cek apakah sudah ada data MstBarang
        $existingCount = MstBarang::count();
        if ($existingCount >= 200) {
            $this->command->info('MstBarang data already exists, skipping...');
            return;
        }

        // Dapatkan nomor terakhir dari IDBarang
        $prefix = 'S';
        $lastRecord = MstBarang::where('IDBarang', 'like', $prefix . '%')
            ->orderByRaw("CAST(SUBSTRING(IDBarang, 2) AS UNSIGNED) DESC")
            ->first();

        $startNumber = $lastRecord ? ((int) substr($lastRecord->IDBarang, 1)) + 1 : 1;
        $countToCreate = 200 - $existingCount;

        MstBarang::factory()
            ->count($countToCreate)
            ->sequence(function ($sequence) use ($prefix, $startNumber) {
                $currentNumber = $startNumber + $sequence->index;
                return [
                    'IDBarang' => $prefix . str_pad($currentNumber, 4, '0', STR_PAD_LEFT)
                ];
            })
            ->create();
    }

    /**
     * Seed Transaksi Pembelian dengan sequence (insert if not exist)
     */
    private function seedTransaksiPembelian($suppliers, $products): void
    {
        // Cek apakah sudah ada transaksi pembelian
        $existingCount = Transaksi::where('JenisTrans', 'PEMBELIAN')->count();
        if ($existingCount >= 200) {
            $this->command->info('Transaksi Pembelian data already exists, skipping...');
            return;
        }

        // Dapatkan nomor terakhir dari KodeManual untuk PEMBELIAN
        $monthYear = date('my');
        $lastRecord = Transaksi::where('JenisTrans', 'PEMBELIAN')
            ->where('KodeManual', 'like', '%/BL/S/' . $monthYear)
            ->orderBy('KodeManual', 'desc')
            ->first();

        $startNumber = 1;
        if ($lastRecord) {
            $parts = explode('/', $lastRecord->KodeManual);
            if (count($parts) >= 4) {
                $currentNumber = intval($parts[0]);
                $startNumber = $currentNumber + 1;
            }
        }

        $countToCreate = 200 - $existingCount;
        $suppliersToProcess = $suppliers->take($countToCreate);

        foreach ($suppliersToProcess as $index => $supplier) {
            $currentNumber = $startNumber + $index;
            $kodeManual = str_pad($currentNumber, 5, '0', STR_PAD_LEFT) . '/BL/S/' . $monthYear;

            // Cek apakah transaksi dengan KodeManual ini sudah ada
            $existingTransaction = Transaksi::where('KodeManual', $kodeManual)->first();
            if ($existingTransaction) {
                continue;
            }

            // Generate realistic purchase data
            $tanggalTrans = fake()->dateTimeBetween('2025-06-20', '2025-07-20');
            $umurTempo = fake()->numberBetween(7, 30);
            $tglJatuhTempo = (clone $tanggalTrans)->modify("+{$umurTempo} days");

            $transaction = Transaksi::factory()->pembelian()->create([
                'KodeManual' => $kodeManual,
                'IDPerson' => $supplier->IDPerson,
                'TanggalTrans' => $tanggalTrans,
                'NoFaktur' => 'FKT-' . fake()->numerify('####') . '-' . fake()->bothify('????'),
                'UmurTempo' => $umurTempo,
                'TglJatuhTempo' => $tglJatuhTempo,
                'StatusTrans' => 'SELESAI',
                'StatusFaktur' => 'BELUM LUNAS',
                'IsBayar' => 0,
                'TipeTrans' => 'OFFLINE',
            ]);

            // Add items to purchase with realistic calculations
            $itemCount = fake()->numberBetween(1, 5);
            $selectedProducts = $products->random($itemCount);
            $totalTagihan = 0;

            foreach ($selectedProducts as $itemIndex => $product) {
                $hargaSatuan = $product->hargaSatuan->where('IsDefault', 1)->first();
                if (!$hargaSatuan) {
                    $hargaSatuan = $product->hargaSatuan->first();
                }

                if ($hargaSatuan) {
                    $qty = fake()->numberBetween(1, 20);
                    $hargaBeli = $hargaSatuan->HargaBeli;
                    $total = $qty * $hargaBeli;
                    $totalTagihan += $total;

                    // Add realistic discount for purchase
                    $diskonProsen = fake()->numberBetween(0, 5);
                    $diskonNominal = $hargaBeli * $diskonProsen / 100;
                    $hargaJadi = $hargaBeli - $diskonNominal;
                    $total = $qty * $hargaJadi;
                    $totalTagihan += $total;

                    ItemTransaksi::factory()->create([
                        'NoUrut' => $itemIndex + 1,
                        'NoTrans' => $transaction->NoTrans,
                        'IDBarang' => $product->IDBarang,
                        'IDSatuan' => $hargaSatuan->IDSatuan,
                        'QtyDebet' => $qty,
                        'HargaNormal' => $hargaBeli,
                        'HargaJadi' => $hargaJadi,
                        'Total' => $total,
                        'Konversi' => $hargaSatuan->Konversi ?? 1,
                        'NilaiHPP' => $hargaBeli,
                        'DiskonProsen' => $diskonProsen,
                        'DiskonNominal' => $diskonNominal,
                        'KodeBatch' => fake()->optional(0.3)->bothify('BATCH-####'),
                        'TglExp' => fake()->optional(0.2)->dateTimeBetween('now', '+2 years'),
                    ]);
                }
            }

            // Update transaction total
            $transaction->update([
                'TotalTagihan' => $totalTagihan,
                'NominalKredit' => $totalTagihan,
                'TotalHarga' => $totalTagihan,
                'Tagihan' => $totalTagihan,
            ]);
        }
    }

    /**
     * Seed Transaksi Penjualan dengan sequence (insert if not exist)
     */
    private function seedTransaksiPenjualan($customers, $products): void
    {
        // Cek apakah sudah ada transaksi penjualan
        $existingCount = Transaksi::where('JenisTrans', 'PENJUALAN')->count();
        if ($existingCount >= 200) {
            $this->command->info('Transaksi Penjualan data already exists, skipping...');
            return;
        }

        // Dapatkan nomor terakhir dari KodeManual untuk PENJUALAN
        $monthYear = date('my');
        $lastRecord = Transaksi::where('JenisTrans', 'PENJUALAN')
            ->where('KodeManual', 'like', '%/JL/S/' . $monthYear)
            ->orderBy('KodeManual', 'desc')
            ->first();

        $startNumber = 1;
        if ($lastRecord) {
            $parts = explode('/', $lastRecord->KodeManual);
            if (count($parts) >= 4) {
                $currentNumber = intval($parts[0]);
                $startNumber = $currentNumber + 1;
            }
        }

        $countToCreate = 200 - $existingCount;
        $customersToProcess = $customers->take($countToCreate);

        foreach ($customersToProcess as $index => $customer) {
            $currentNumber = $startNumber + $index;
            $kodeManual = str_pad($currentNumber, 5, '0', STR_PAD_LEFT) . '/JL/S/' . $monthYear;

            // Cek apakah transaksi dengan KodeManual ini sudah ada
            $existingTransaction = Transaksi::where('KodeManual', $kodeManual)->first();
            if ($existingTransaction) {
                continue;
            }

            // Generate realistic sales data
            $tanggalTrans = fake()->dateTimeBetween('2025-06-20', '2025-07-20');
            $metodeBayar = fake()->randomElement(['COD', 'KREDIT']);
            $umurTempo = ($metodeBayar == 'COD') ? 0 : fake()->numberBetween(7, 30);
            $tglJatuhTempo = (clone $tanggalTrans)->modify("+{$umurTempo} days");
            $statusFaktur = ($metodeBayar == 'COD') ? 'LUNAS' : 'BELUM LUNAS';
            $isBayar = ($metodeBayar == 'COD') ? 1 : 0;

            $transaction = Transaksi::factory()->penjualan()->create([
                'KodeManual' => $kodeManual,
                'IDPerson' => $customer->IDPerson,
                'TanggalTrans' => $tanggalTrans,
                'NoFakturPajak' => 'FP-' . fake()->numerify('####') . '-' . fake()->bothify('????'),
                'MetodeBayar' => $metodeBayar,
                'UmurTempo' => $umurTempo,
                'TglJatuhTempo' => $tglJatuhTempo,
                'StatusTrans' => 'SELESAI',
                'StatusFaktur' => $statusFaktur,
                'IsBayar' => $isBayar,
                'TipeTrans' => 'OFFLINE',
            ]);

            // Add items to sale with realistic calculations
            $itemCount = fake()->numberBetween(1, 3);
            $selectedProducts = $products->random($itemCount);
            $totalTagihan = 0;

            foreach ($selectedProducts as $itemIndex => $product) {
                $hargaSatuan = $product->hargaSatuan->where('IsDefault', 1)->first();
                if (!$hargaSatuan) {
                    $hargaSatuan = $product->hargaSatuan->first();
                }

                if ($hargaSatuan) {
                    $qty = fake()->numberBetween(1, 10);
                    $hargaJual = $hargaSatuan->HargaJual;
                    $diskonProsen = fake()->numberBetween(0, 10);
                    $diskonNominal = $hargaJual * $diskonProsen / 100;
                    $hargaJadi = $hargaJual - $diskonNominal;
                    $total = $qty * $hargaJadi;
                    $totalTagihan += $total;

                    ItemTransaksi::factory()->create([
                        'NoUrut' => $itemIndex + 1,
                        'NoTrans' => $transaction->NoTrans,
                        'IDBarang' => $product->IDBarang,
                        'IDSatuan' => $hargaSatuan->IDSatuan,
                        'QtyKredit' => $qty, // Use QtyKredit for sales
                        'HargaNormal' => $hargaJual,
                        'HargaJadi' => $hargaJadi,
                        'Total' => $total,
                        'Konversi' => $hargaSatuan->Konversi ?? 1,
                        'NilaiHPP' => $hargaSatuan->NilaiHPP, // Estimate HPP
                        'DiskonProsen' => $diskonProsen,
                        'DiskonNominal' => $diskonNominal,
                        'KodeBatch' => fake()->optional(0.3)->bothify('BATCH-####'),
                        'TglExp' => fake()->optional(0.2)->dateTimeBetween('now', '+2 years'),
                    ]);
                }
            }

            // Add PPN if applicable
            $ppnProsen = fake()->randomElement([0, 11]);
            $ppnNominal = $totalTagihan * $ppnProsen / 100;
            $totalDenganPPN = $totalTagihan + $ppnNominal;

            // Update transaction total
            $transaction->update([
                'TotalTagihan' => $totalDenganPPN,
                'NominalDebet' => $totalDenganPPN,
                'TotalHarga' => $totalTagihan,
                'Tagihan' => $totalDenganPPN,
                'PPNProsen' => $ppnProsen,
                'PPNNominal' => $ppnNominal,
            ]);
        }
    }

    /**
     * Seed Transaksi Bayar Hutang dengan sequence (insert if not exist)
     */
    private function seedTransaksiBayarHutang(): void
    {
        // Cek apakah sudah ada transaksi bayar hutang
        $existingCount = Transaksi::where('JenisTrans', 'BAYAR HUTANG')->count();
        if ($existingCount >= 50) {
            $this->command->info('Transaksi Bayar Hutang data already exists, skipping...');
            return;
        }

        // Ambil transaksi pembelian yang belum lunas
        $unpaidPurchases = Transaksi::where('JenisTrans', 'PEMBELIAN')
            ->where('StatusFaktur', 'BELUM LUNAS')
            ->get();

        if ($unpaidPurchases->isEmpty()) {
            $this->command->info('No unpaid purchases found for debt payment...');
            return;
        }

        // Pay some of the debts (realistic approach)
        $paymentCount = min(50 - $existingCount, $unpaidPurchases->count());
        $purchasesToPay = $unpaidPurchases->random($paymentCount);

        // Dapatkan nomor terakhir dari KodeManual untuk BAYAR HUTANG
        $monthYear = date('my');
        $lastRecord = Transaksi::where('JenisTrans', 'BAYAR HUTANG')
            ->where('KodeManual', 'like', '%/BH/S/' . $monthYear)
            ->orderBy('KodeManual', 'desc')
            ->first();

        $startNumber = 1;
        if ($lastRecord) {
            $parts = explode('/', $lastRecord->KodeManual);
            if (count($parts) >= 4) {
                $currentNumber = intval($parts[0]);
                $startNumber = $currentNumber + 1;
            }
        }

        foreach ($purchasesToPay as $index => $purchase) {
            $currentNumber = $startNumber + $index;
            $kodeManual = str_pad($currentNumber, 5, '0', STR_PAD_LEFT) . '/BH/S/' . $monthYear;

            // Cek apakah transaksi dengan KodeManual ini sudah ada
            $existingTransaction = Transaksi::where('KodeManual', $kodeManual)->first();
            if ($existingTransaction) {
                continue;
            }

            // Payment date should be after purchase date
            $paymentDate = fake()->dateTimeBetween($purchase->TanggalTrans, '2025-07-20');

            // Generate realistic payment data
            $jenisBayar = fake()->randomElement(['TUNAI', 'TRANSFER']);
            $buktiBayar = ($jenisBayar == 'TRANSFER') ? 'bukti_' . time() . '_' . fake()->uuid() . '.jpg' : null;

            $payment = Transaksi::factory()->bayarHutang()->create([
                'KodeManual' => $kodeManual,
                'IDPerson' => $purchase->IDPerson,
                'TanggalTrans' => $paymentDate,
                'NoReferensi' => $purchase->NoTrans,
                'TotalTagihan' => $purchase->TotalTagihan,
                'JenisBayar' => $jenisBayar,
                'BuktiBayar' => $buktiBayar,
                'IsBayar' => 1,
                'StatusFaktur' => 'LUNAS',
                'IsVerified' => 1,
                'UserVerify' => 1, // Assuming admin user ID is 1
                'TglVerify' => $paymentDate,
            ]);

            // Update original purchase as paid
            $purchase->update([
                'StatusFaktur' => 'LUNAS',
                'IsBayar' => 1,
            ]);
        }
    }

    /**
     * Seed Transaksi Terima Piutang dengan sequence (insert if not exist)
     */
    private function seedTransaksiTerimaPiutang(): void
    {
        // Cek apakah sudah ada transaksi terima piutang
        $existingCount = Transaksi::where('JenisTrans', 'TERIMA PIUTANG')->count();
        if ($existingCount >= 50) {
            $this->command->info('Transaksi Terima Piutang data already exists, skipping...');
            return;
        }

        // Ambil transaksi penjualan yang belum lunas
        $unpaidSales = Transaksi::where('JenisTrans', 'PENJUALAN')
            ->where('StatusFaktur', 'BELUM LUNAS')
            ->get();

        if ($unpaidSales->isEmpty()) {
            $this->command->info('No unpaid sales found for receivable payment...');
            return;
        }

        // Receive some of the receivables (realistic approach)
        $paymentCount = min(50 - $existingCount, $unpaidSales->count());
        $salesToPay = $unpaidSales->random($paymentCount);

        // Dapatkan nomor terakhir dari KodeManual untuk TERIMA PIUTANG
        $monthYear = date('my');
        $lastRecord = Transaksi::where('JenisTrans', 'TERIMA PIUTANG')
            ->where('KodeManual', 'like', '%/TP/S/' . $monthYear)
            ->orderBy('KodeManual', 'desc')
            ->first();

        $startNumber = 1;
        if ($lastRecord) {
            $parts = explode('/', $lastRecord->KodeManual);
            if (count($parts) >= 4) {
                $currentNumber = intval($parts[0]);
                $startNumber = $currentNumber + 1;
            }
        }

        foreach ($salesToPay as $index => $sale) {
            $currentNumber = $startNumber + $index;
            $kodeManual = str_pad($currentNumber, 5, '0', STR_PAD_LEFT) . '/TP/S/' . $monthYear;

            // Cek apakah transaksi dengan KodeManual ini sudah ada
            $existingTransaction = Transaksi::where('KodeManual', $kodeManual)->first();
            if ($existingTransaction) {
                continue;
            }

            // Payment date should be after sale date
            $paymentDate = fake()->dateTimeBetween($sale->TanggalTrans, '2025-07-20');

            // Generate realistic payment data
            $jenisBayar = fake()->randomElement(['TUNAI', 'TRANSFER']);
            $buktiBayar = ($jenisBayar == 'TRANSFER') ? 'bukti_' . time() . '_' . fake()->uuid() . '.jpg' : null;

            $payment = Transaksi::factory()->terimaPiutang()->create([
                'KodeManual' => $kodeManual,
                'IDPerson' => $sale->IDPerson,
                'TanggalTrans' => $paymentDate,
                'NoReferensi' => $sale->NoTrans,
                'TotalTagihan' => $sale->TotalTagihan,
                'JenisBayar' => $jenisBayar,
                'BuktiBayar' => $buktiBayar,
                'IsBayar' => 1,
                'StatusFaktur' => 'LUNAS',
                'IsVerified' => 1,
                'UserVerify' => 1, // Assuming admin user ID is 1
                'TglVerify' => $paymentDate,
            ]);

            // Update original sale as paid
            $sale->update([
                'StatusFaktur' => 'LUNAS',
                'IsBayar' => 1,
            ]);
        }
    }

    /**
     * Seed PenyesuaianStok dengan sequence (insert if not exist)
     */
    private function seedPenyesuaianStok($products): void
    {
        // Cek apakah sudah ada data PenyesuaianStok
        $existingCount = PenyesuaianStok::count();
        if ($existingCount >= 200) {
            $this->command->info('PenyesuaianStok data already exists, skipping...');
            return;
        }

        // Dapatkan nomor terakhir dari NoPenyesuaian
        $monthYear = date('my');
        $prefix = 'STK-' . $monthYear;
        $lastRecord = PenyesuaianStok::where('NoPenyesuaian', 'like', $prefix . '%')
            ->orderByRaw("CAST(SUBSTRING(NoPenyesuaian, " . (strlen($prefix) + 2) . ") AS UNSIGNED) DESC")
            ->first();

        $startNumber = 1;
        if ($lastRecord) {
            $lastNumber = (int) substr($lastRecord->NoPenyesuaian, strlen($prefix) + 1);
            $startNumber = $lastNumber + 1;
        }

        $countToCreate = 200 - $existingCount;
        $productsToProcess = $products->take($countToCreate);

        foreach ($productsToProcess as $index => $product) {
            $harga = $product->hargaSatuan->first();
            if ($harga) {
                $currentNumber = $startNumber + $index;
                $noPenyesuaian = $prefix . '-' . str_pad($currentNumber, 4, '0', STR_PAD_LEFT);

                // Cek apakah penyesuaian dengan NoPenyesuaian ini sudah ada
                $existingPenyesuaian = PenyesuaianStok::where('NoPenyesuaian', $noPenyesuaian)->first();
                if ($existingPenyesuaian) {
                    continue;
                }

                // Generate realistic stock adjustment data
                $tglPenyesuaian = fake()->dateTimeBetween('2025-06-20', '2025-07-20');
                $stokLama = fake()->numberBetween(0, 100);
                $stokBaru = fake()->numberBetween(0, 150);
                $kodeBatch = fake()->optional(0.3)->bothify('BATCH-####');
                $tglExp = fake()->optional(0.2)->dateTimeBetween('now', '+2 years');

                PenyesuaianStok::factory()->create([
                    'NoPenyesuaian' => $noPenyesuaian,
                    'IDBarang' => $product->IDBarang,
                    'IDSatuan' => $harga->IDSatuan,
                    'TglPenyesuaian' => $tglPenyesuaian,
                    'Stok' => $stokBaru,
                    'StokLama' => $stokLama,
                    'KodeBatch' => $kodeBatch,
                    'Konversi' => $harga->Konversi ?? 1,
                    'TglExp' => $tglExp,
                ]);
            }
        }
    }

    /**
     * Seed Retur Jual dengan sequence (insert if not exist)
     */
    private function seedReturJual($customers, $products): void
    {
        // Cek apakah sudah ada transaksi retur jual
        $existingCount = Transaksi::where('JenisTrans', 'RETUR JUAL')->count();
        if ($existingCount >= 30) {
            $this->command->info('Transaksi Retur Jual data already exists, skipping...');
            return;
        }

        // Ambil transaksi penjualan yang sudah lunas untuk diretur
        $paidSales = Transaksi::where('JenisTrans', 'PENJUALAN')
            ->where('StatusFaktur', 'LUNAS')
            ->with('itemTransaksi')
            ->get();

        if ($paidSales->isEmpty()) {
            $this->command->info('No paid sales found for return...');
            return;
        }

        // Create some returns (realistic approach - only small percentage of sales are returned)
        $returnCount = min(30 - $existingCount, $paidSales->count(), 30);
        $salesToReturn = $paidSales->random($returnCount);

        // Dapatkan nomor terakhir dari KodeManual untuk RETUR JUAL
        $monthYear = date('my');
        $lastRecord = Transaksi::where('JenisTrans', 'RETUR JUAL')
            ->where('KodeManual', 'like', '%/RJ/S/' . $monthYear)
            ->orderBy('KodeManual', 'desc')
            ->first();

        $startNumber = 1;
        if ($lastRecord) {
            $parts = explode('/', $lastRecord->KodeManual);
            if (count($parts) >= 4) {
                $currentNumber = intval($parts[0]);
                $startNumber = $currentNumber + 1;
            }
        }

        foreach ($salesToReturn as $index => $sale) {
            $currentNumber = $startNumber + $index;
            $kodeManual = str_pad($currentNumber, 5, '0', STR_PAD_LEFT) . '/RJ/S/' . $monthYear;

            // Cek apakah transaksi dengan KodeManual ini sudah ada
            $existingTransaction = Transaksi::where('KodeManual', $kodeManual)->first();
            if ($existingTransaction) {
                continue;
            }

            // Return date should be after sale date
            $returnDate = fake()->dateTimeBetween($sale->TanggalTrans, '2025-07-20');

            // Generate realistic return data
            $isVerified = fake()->boolean(70); // 70% chance of being verified
            $userVerify = $isVerified ? 1 : null; // Assuming admin user ID is 1
            $tglVerify = $isVerified ? $returnDate : null;

            // Generate unique NoTrans for return
            $datePrefix = 'TR' . date('ymd');
            $lastNoTrans = Transaksi::where('NoTrans', 'like', $datePrefix . '%')
                ->orderBy('NoTrans', 'desc')
                ->first();

            $nextNumber = 1;
            if ($lastNoTrans) {
                $lastNumber = intval(substr($lastNoTrans->NoTrans, -4));
                $nextNumber = $lastNumber + 1;
            }

            $noTransReturn = $datePrefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $return = Transaksi::create([
                'NoTrans' => $noTransReturn,
                'KodeManual' => $kodeManual,
                'IDPerson' => $sale->IDPerson,
                'TanggalTrans' => $returnDate,
                'NoReferensi' => $sale->NoTrans,
                'TotalTagihan' => $sale->TotalTagihan * 0.5, // Return partial amount
                'JenisTrans' => 'RETUR JUAL',
                'JenisBayar' => 'TUNAI',
                'MetodeBayar' => 'TUNAI',
                'StatusTrans' => 'SELESAI',
                'StatusFaktur' => 'LUNAS',
                'IsBayar' => 1,
                'TipeTrans' => 'OFFLINE',
                'IsVerifRetur' => $isVerified ? 1 : 0,
                'UserVerifRetur' => $userVerify,
                'TglVerifRetur' => $tglVerify,
                'PPNProsen' => $sale->PPNProsen ?? 0,
                'PPNNominal' => ($sale->PPNNominal ?? 0) * 0.5,
                'DiskonProsen' => $sale->DiskonProsen ?? 0,
                'DiskonNominal' => ($sale->DiskonNominal ?? 0) * 0.5,
            ]);

            // Add return items (return some items from original sale)
            $originalItems = $sale->itemTransaksi;
            if ($originalItems->isNotEmpty()) {
                $itemsToReturn = $originalItems->random(min(2, $originalItems->count()));

                foreach ($itemsToReturn as $itemIndex => $originalItem) {
                    $returnQty = $originalItem->QtyKredit * 0.5; // Return 50% of original quantity
                    $returnTotal = $originalItem->Total * 0.5;

                    ItemTransaksi::create([
                        'NoUrut' => $itemIndex + 1,
                        'NoTrans' => $return->NoTrans,
                        'IDBarang' => $originalItem->IDBarang,
                        'IDSatuan' => $originalItem->IDSatuan,
                        'QtyKredit' => $returnQty,
                        'HargaNormal' => $originalItem->HargaNormal,
                        'HargaJadi' => $originalItem->HargaJadi,
                        'Total' => $returnTotal,
                        'Konversi' => $originalItem->Konversi ?? 1,
                        'NilaiHPP' => $originalItem->NilaiHPP ?? 0,
                        'DiskonProsen' => $originalItem->DiskonProsen ?? 0,
                        'DiskonNominal' => ($originalItem->DiskonNominal ?? 0) * 0.5,
                        'KodeBatch' => $originalItem->KodeBatch,
                        'TglExp' => $originalItem->TglExp,
                    ]);
                }
            }
        }
    }

    /**
     * Seed MstInfo dengan sequence (insert if not exist)
     */
    private function seedMstInfo(): void
    {
        // Cek apakah sudah ada data MstInfo
        $existingCount = MstInfo::count();
        if ($existingCount >= 7) {
            $this->command->info('MstInfo data already exists, skipping...');
            return;
        }

        // Dapatkan nomor terakhir dari IDInfo sesuai format INF-YYYYMMDD-XXXX
        $tahun = date("Ymd");
        $lastRecord = MstInfo::where('IDInfo', 'like', '%' . $tahun . '%')
            ->orderByRaw("RIGHT(IDInfo, 4) DESC")
            ->first();

        $startNumber = 1;
        if ($lastRecord) {
            $startNumber = ((int) substr($lastRecord->IDInfo, -4)) + 1;
        }

        $activeCount = min(5, 7 - $existingCount);
        $inactiveCount = max(0, 7 - $existingCount - $activeCount);

        // Create active info records
        if ($activeCount > 0) {
            MstInfo::factory()
                ->active()
                ->count($activeCount)
                ->sequence(function ($sequence) use ($tahun, $startNumber) {
                    $currentNumber = $startNumber + $sequence->index;
                    return [
                        'IDInfo' => 'INF-' . $tahun . '-' . str_pad($currentNumber, 4, '0', STR_PAD_LEFT)
                    ];
                })
                ->create();
        }

        // Create inactive info records
        if ($inactiveCount > 0) {
            $inactiveStartNumber = $startNumber + $activeCount;
            MstInfo::factory()
                ->inactive()
                ->count($inactiveCount)
                ->sequence(function ($sequence) use ($tahun, $inactiveStartNumber) {
                    $currentNumber = $inactiveStartNumber + $sequence->index;
                    return [
                        'IDInfo' => 'INF-' . $tahun . '-' . str_pad($currentNumber, 4, '0', STR_PAD_LEFT)
                    ];
                })
                ->create();
        }
    }

    /**
     * Seed ServerFitur with predefined features (insert if not exist)
     */
    private function seedServerFitur(): void
    {
        // Check if ServerFitur data already exists
        if (ServerFitur::count() > 0) {
            $this->command->info('ServerFitur data already exists. Skipping seeding.');
            return;
        }

        $features = ServerFitur::factory()->definition();
        ServerFitur::insert($features);

        $totalFeatures = ServerFitur::count();

        $this->command->info('ServerFitur seeded successfully with ' . $totalFeatures . ' features.');
    }

    /**
     * Seed FiturLevel with default access permissions (insert if not exist)
     */
    private function seedFiturLevel(): void
    {
        // Check if FiturLevel data already exists
        $existingCount = FiturLevel::count();
        if ($existingCount > 0) {
            $this->command->info('FiturLevel data already exists, skipping...');
            return;
        }

        // Get all access levels and server features
        $accessLevels = AksesLevel::where('IsAktif', 1)->get();
        $serverFiturs = ServerFitur::where('IsAktif', 1)->get();

        if ($accessLevels->isEmpty() || $serverFiturs->isEmpty()) {
            $this->command->info('No access levels or server features found, skipping FiturLevel seeding...');
            return;
        }

        $fiturLevelData = [];

        foreach ($accessLevels as $level) {
            foreach ($serverFiturs as $fitur) {
                // Administrator (KodeLevel = 1) gets access to all features
                // Other levels get limited access based on feature groups
                $hasAccess = false;

                if ($level->KodeLevel == 1) {
                    // Administrator has access to all features
                    $hasAccess = true;
                } else {
                    // Other levels have limited access
                    switch ($fitur->KelompokFitur) {
                        case 'Main':
                            $hasAccess = true; // All levels can access main features
                            break;
                        case 'Master Data':
                            $hasAccess = in_array($level->KodeLevel, [1, 2]); // Admin and Manager
                            break;
                        case 'Transaksi':
                            $hasAccess = in_array($level->KodeLevel, [1, 2, 3]); // Admin, Manager, Staff
                            break;
                        case 'Laporan':
                            $hasAccess = in_array($level->KodeLevel, [1, 2]); // Admin and Manager
                            break;
                        case 'System':
                            $hasAccess = ($level->KodeLevel == 1); // Only Administrator
                            break;
                        default:
                            $hasAccess = false;
                    }
                }

                if ($hasAccess) {
                    $fiturLevelData[] = [
                        'KodeLevel' => $level->KodeLevel,
                        'KodeFitur' => $fitur->KodeFitur,
                        'ViewData' => 1,
                        'AddData' => ($level->KodeLevel == 1) ? 1 : 0, // Only admin can add
                        'EditData' => ($level->KodeLevel <= 2) ? 1 : 0, // Admin and manager can edit
                        'DeleteData' => ($level->KodeLevel == 1) ? 1 : 0, // Only admin can delete
                        'PrintData' => 1 // All levels can print
                    ];
                }
            }
        }

        // Insert all FiturLevel records
        foreach ($fiturLevelData as $data) {
            FiturLevel::firstOrCreate(
                [
                    'KodeLevel' => $data['KodeLevel'],
                    'KodeFitur' => $data['KodeFitur']
                ],
                $data
            );
        }

        $this->command->info('FiturLevel seeded successfully with ' . count($fiturLevelData) . ' permission records.');
    }
}
