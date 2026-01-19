<?php

namespace App\Services;

use App\Models\AksesLevel;
use App\Models\FiturLevel; // Assuming this model exists or using DB table 'fiturlevel' via Query Builder
use Illuminate\Support\Facades\DB;
use Exception;
use Stevebauman\Purify\Facades\Purify;
use Yajra\DataTables\Facades\DataTables;

class HakAksesService
{
    protected $aksesLevel;

    public function __construct(AksesLevel $aksesLevel)
    {
        $this->aksesLevel = $aksesLevel;
    }

    public function getDatatable(array $params): array
    {
        try {
            $cari = Purify::clean($params['cari'] ?? '');

            $queryParams = [];
            if ($cari != '') {
                $queryParams['orLike'] = [
                    ['NamaLevel', $cari],
                ];
            }

            $queryParams['where'][] = ['IsAktif', '=', 1];

            // Note: In a real Service pattern cleaning the datatable logic from View specific HTML generation is better, 
            // but for now I will keep the logical part of fetching data here. 
            // The controller currently passes a closure 'pre_datatable' to getRows. 
            // Ideally, we return the query or raw data, and let Controller format it, OR handle it all here if using Yajra directly.

            // However, sticking to the existing MyModel pattern:
            return $this->aksesLevel->getRows($queryParams);
        } catch (Exception $e) {
            return [
                'status'  => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
                'code'    => 500,
                'data'    => null
            ];
        }
    }

    public function getForm(?string $kodeLevelEncrypted = null): array
    {
        try {
            $data = [];

            if ($kodeLevelEncrypted) {
                $kodeLevel = Purify::clean(my_decrypt($kodeLevelEncrypted));
                $data['data'] = $this->aksesLevel->getRow([
                    'where' => [
                        'KodeLevel' => $kodeLevel,
                    ],
                ])['data'];

                $data['fitur'] = $this->aksesLevel->getRows([
                    'from' => 'serverfitur',
                    'join' => [
                        [
                            'table' => 'fiturlevel',
                            'on' => ['serverfitur.KodeFitur', 'fiturlevel.KodeFitur'],
                            'param' => 'left',
                        ],
                    ],
                    'where' => [
                        'fiturlevel.KodeLevel' => $kodeLevel,
                        'serverfitur.IsAktif' => 1,
                    ],
                ])['data'];
            } else {
                $data['fitur'] = $this->aksesLevel->getRows([
                    'from' => 'serverfitur',
                    'where' => [
                        'IsAktif' => 1,
                    ],
                    'select' => "KodeFitur, NamaFitur, '0' as ViewData, '0' as AddData, '0' as EditData, '0' as DeleteData, '0' as PrintData",
                ])['data'];
            }

            return [
                'status' => true,
                'message' => 'Berhasil mengambil data form',
                'data' => $data,
                'code' => 200
            ];
        } catch (Exception $e) {
            return [
                'status'  => false,
                'message' => 'Gagal memuat form: ' . $e->getMessage(),
                'code'    => 500,
                'data'    => null
            ];
        }
    }

    public function store(array $validatedData): array
    {
        DB::beginTransaction();
        try {
            // Sanitasi sudah dilakukan oleh FormRequest atau Controller sebelum masuk sini, 
            // tapi kita lakukan purify lagi untuk safety jika raw array masuk.
            $cleanData = Purify::clean($validatedData);

            $kodeLevelEncrypted = $cleanData['KodeLevel'] ?? null;
            $kodeLevel = $kodeLevelEncrypted ? my_decrypt($kodeLevelEncrypted) : null;

            $isEdit = !empty($kodeLevel);

            if (!$isEdit) {
                $kodeLevel = $this->aksesLevel->createIdInt('KodeLevel', 'akseslevel');
            }

            // Prepare Data Master
            $masterData = [
                'NamaLevel' => $cleanData['NamaLevel'],
                'IsAktif' => 1
            ];

            if (!$isEdit) {
                $masterData['KodeLevel'] = $kodeLevel;
                $this->aksesLevel->insertData($masterData);
            } else {
                $this->aksesLevel->updateData($masterData, ['KodeLevel' => $kodeLevel]);
            }

            // Prepare Data Detail (Fitur)
            $fiturLevel = [];
            $kodefitur = $cleanData['KodeFitur'] ?? [];
            $viewdata = $cleanData['ViewData'] ?? [];
            $addData = $cleanData['AddData'] ?? [];
            $editData = $cleanData['EditData'] ?? [];
            $deleteData = $cleanData['DeleteData'] ?? [];
            $printData = $cleanData['PrintData'] ?? [];

            // Disini logic mapping array dari form agak tricky karena checkbox HTML array indexnya bisa lompat atau tidak terkirim jika uncheck.
            // Asumsi dari UI mengirim array lengkap atau logic mapping indexnya sesuai.
            // Review logic controller lama: foreach ($kodefitur as $key => $value)

            foreach ($kodefitur as $key => $value) {
                $fiturLevel[] = [
                    'KodeLevel' => $kodeLevel,
                    'KodeFitur' => $value,
                    // Menggunakan isset/null coalescing karena checkbox unchecked tidak terkirim di standard Request
                    // Tapi di controller lama logikanya: $viewdata[$key] ?? 0
                    'ViewData' => isset($viewdata[$key]) ? 1 : 0,
                    'AddData' => isset($addData[$key]) ? 1 : 0,
                    'EditData' => isset($editData[$key]) ? 1 : 0,
                    'DeleteData' => isset($deleteData[$key]) ? 1 : 0,
                    'PrintData' => isset($printData[$key]) ? 1 : 0,
                ];
            }

            // Replace existing fitur
            if (!empty($fiturLevel)) {
                $this->aksesLevel->deleteData(['KodeLevel' => $kodeLevel], 'fiturlevel');
                $this->aksesLevel->insertData($fiturLevel, 'fiturlevel');
            }

            DB::commit();

            return [
                'status'  => true,
                'message' => $isEdit ? 'Berhasil memperbarui data' : 'Berhasil menyimpan data',
                'data'    => null,
                'code'    => 200
            ];
        } catch (Exception $e) {
            DB::rollBack();
            return [
                'status'  => false,
                'message' => 'Gagal menyimpan data: ' . $e->getMessage(),
                'code'    => 500,
                'data'    => null
            ];
        }
    }

    public function delete(string $encryptedId): array
    {
        try {
            $kodeLevel = my_decrypt($encryptedId);

            if (empty($kodeLevel)) {
                throw new Exception("ID tidak valid");
            }

            $result = $this->aksesLevel->updateData(
                ['IsAktif' => 0],
                ['KodeLevel' => $kodeLevel]
            );

            if ($result === false) {
                throw new Exception("Gagal menghapus data di database");
            }

            return [
                'status'  => true,
                'message' => 'Data berhasil dihapus',
                'code'    => 200,
                'data'    => null
            ];
        } catch (Exception $e) {
            return [
                'status'  => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'code'    => 500,
                'data'    => null
            ];
        }
    }
}
