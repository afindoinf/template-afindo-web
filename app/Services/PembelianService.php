<?php

namespace App\Services;

use App\Models\HargaSatuan;
use App\Models\ItemTransaksi;
use App\Models\MstBarang;
use App\Models\MstPerson;
use App\Models\ServerSistem;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Stevebauman\Purify\Facades\Purify;
use Yajra\DataTables\Facades\DataTables;

class PembelianService
{
    protected $transaksiModel;
    protected $itemTransaksiModel;
    protected $hargaSatuanModel;
    protected $mstBarangModel;
    protected $mstPersonModel;
    protected $serverSistemModel;

    public function __construct(
        Transaksi $transaksiModel,
        ItemTransaksi $itemTransaksiModel,
        HargaSatuan $hargaSatuanModel,
        MstBarang $mstBarangModel,
        MstPerson $mstPersonModel,
        ServerSistem $serverSistemModel
    ) {
        $this->transaksiModel = $transaksiModel;
        $this->itemTransaksiModel = $itemTransaksiModel;
        $this->hargaSatuanModel = $hargaSatuanModel;
        $this->mstBarangModel = $mstBarangModel;
        $this->mstPersonModel = $mstPersonModel;
        $this->serverSistemModel = $serverSistemModel;
    }
    
    public function getFormData(?string $noTrans = null): array
    {
        $x = [];

        if ($noTrans) {
            $data = $this->transaksiModel->where('NoTrans', $noTrans)->first();

            if ($data) {
                if ($data->TanggalTrans) {
                    $data->TanggalTrans = $data->TanggalTrans->format('Y-m-d');
                }
                $x['data'] = $data;
            }

            $x['itemList'] = $this->itemTransaksiModel->with([
                'mstBarang' => function ($q) {
                    $q->select('IDBarang', 'NamaBarang');
                }
            ])
            ->select('itemtransaksi.*')
            ->where('itemtransaksi.NoTrans', $noTrans)
            ->get()
            ->map(function ($item) {
                $item->setAttribute('NamaBarang', optional($item->mstBarang)->NamaBarang);
                return $item;
            });
        } else {
            $x['UmurTempo'] = $this->serverSistemModel->where('NamaSetting', 'TEMPO KREDIT')->value('Value1');
            $x['PPNProsen'] = $this->serverSistemModel->where('NamaSetting', 'PPN')->value('Value1');
        }

        $x['personList'] = $this->mstPersonModel->select('IDPerson', 'NamaUsaha')
            ->where('IsSupplier', 1)
            ->get();

        $x['barangList'] = $this->hargaSatuanModel->with([
            'mstBarang' => function ($q) {
                $q->select('IDBarang', 'NamaBarang', 'IsAktif')
                    ->where('IsAktif', 1);
            }
        ])
        ->select('hargasatuan.*')
        ->whereHas('mstBarang', function ($q) {
            $q->where('IsAktif', 1);
        })
        ->orderBy('hargasatuan.Konversi')
        ->get()
        ->map(function ($item) {
            $item->setAttribute('NamaBarang', optional($item->mstBarang)->NamaBarang);
            return $item;
        });

        return $x;
    }

    public function getListData(array $params)
    {
        $tgl = Purify::clean($params['tanggal'] ?? '');
        if ($tgl != '') {
            $tgl = explode(' - ', $tgl);
            $tglawal = date('Y-m-d', strtotime($tgl[0]));
            $tglakhir = date('Y-m-d', strtotime($tgl[1]));
        } else {
            $tglawal = date('Y-m-d', strtotime('-1 month'));
            $tglakhir = date('Y-m-d');
        }

        $query = $this->transaksiModel->with([
            'mstPerson' => function ($q) {
                $q->select('IDPerson', 'NamaUsaha');
            }
        ])
        ->pembelian()
        ->dateRange($tglawal, $tglakhir)
        ->select(
            'transaksi.NoTrans',
            'transaksi.KodeManual',
            'transaksi.TanggalTrans',
            'transaksi.IDPerson',
            'transaksi.TotalHarga',
            'transaksi.NominalDebet',
            'transaksi.BuktiBayar',
            'transaksi.IsVerified',
            'transaksi.UserVerify',
            'transaksi.TglVerify',
            'transaksi.IsBayar',
            'transaksi.IsDisiapkan',
            'transaksi.UserDisiapkan',
            'transaksi.TglDisiapkan',
            'transaksi.IsDikirim',
            'transaksi.UserKirim',
            'transaksi.TglKirim',
            'transaksi.UserKurirPengirim',
            'transaksi.IsSerahCust',
            'transaksi.TglSerahCust',
            'transaksi.StatusTrans',
            'transaksi.Ongkir',
            'transaksi.TotalTagihan',
            'transaksi.TipeTrans',
            'transaksi.TipeKirim',
            'transaksi.JenisTrans',
            'transaksi.NoReferensi',
            'transaksi.NominalKredit',
            'transaksi.KetVerify',
            'transaksi.KetCust',
            'transaksi.MetodeBayar',
            'transaksi.NoFaktur',
            'transaksi.StatusFaktur',
            'transaksi.TglPenagihan',
            'transaksi.NominalRetur',
            'transaksi.TagihanSetelahRetur',
            'transaksi.IsVerifRetur',
            'transaksi.TglVerifRetur',
            'transaksi.UserVerifRetur',
            'transaksi.NoFakturPajak',
            'transaksi.UmurTempo',
            'transaksi.TglJatuhTempo',
            'transaksi.DiskonProsen',
            'transaksi.DiskonNominal',
            'transaksi.DiskonCOD',
            'transaksi.PPNProsen',
            'transaksi.PPNNominal',
            'transaksi.FileFakturPajak',
            'transaksi.AlasanRetur',
            DB::raw('IF(transaksi.MetodeBayar = "COD", transaksi.JenisBayar, t1.JenisBayar) AS JenisBayar'),
            DB::raw('IF(transaksi.MetodeBayar = "COD", transaksi.TanggalTrans, t1.TanggalTrans) AS TglBayar')
        )
        ->leftJoin('transaksi AS t1', 'transaksi.NoReferensi', '=', 't1.NoTrans');

        $supplier = Purify::clean($params['supplier'] ?? '');
        if ($supplier != '') {
            $query->ofPerson(my_decrypt($supplier));
        }

        $status = Purify::clean($params['status'] ?? '');
        if ($status != '') {
            $query->ofStatus($status);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('NamaUsaha', function ($row) {
                return optional($row->mstPerson)->NamaUsaha;
            })
            ->editColumn('StatusFaktur', function ($row) {
                return ($row->StatusFaktur ?? '') == 'LUNAS'
                    ? '<span class="badge rounded-pill bg-label-success">LUNAS</span>'
                    : '<span class="badge rounded-pill bg-label-warning">BELUM LUNAS</span>';
            })
            ->editColumn('TglBayar', function ($row) {
                return $row->TglBayar ? date('d-m-Y', strtotime($row->TglBayar)) : '';
            })
            ->editColumn('TglJatuhTempo', function ($row) {
                return date('d-m-Y', strtotime($row->TglJatuhTempo));
            })
            ->editColumn('TotalTagihan', function ($row) {
                return displayNominal($row->TotalTagihan, '');
            })
            ->editColumn('TanggalTrans', function ($row) {
                return date('d-m-Y', strtotime($row->TanggalTrans));
            })
            ->addColumn('action', function ($row) {
                $button = '';
                $button .= '<a style="padding:3px;" class="text-primary" href="' . url('transaksi-pembelian/create/' . my_encrypt($row->NoTrans)) . '"><i class="bx bx-edit"></i> </a>';
                return $button;
            })
            ->setRowData([
                'data-id' => function ($row) {
                    return my_encrypt($row->NoTrans);
                },
            ])
            ->rawColumns(['action', 'StatusFaktur'])
            ->make(true);
    }
    
    public function generateKode(): array
    {
        try {
            $monthYear = date('my');

            $latestTrans = $this->transaksiModel->where('JenisTrans', 'PEMBELIAN')
                ->where('KodeManual', 'like', '%/BL/S/' . $monthYear)
                ->orderBy('KodeManual', 'desc')
                ->first();

            $nextNumber = 1;
            if ($latestTrans) {
                $parts = explode('/', $latestTrans->KodeManual);
                if (count($parts) >= 4) {
                    $currentNumber = intval($parts[0]);
                    $nextNumber = $currentNumber + 1;
                }
            }

            $formattedNumber = str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            $kode = $formattedNumber . '/BL/S/' . $monthYear;

            return [
                'success' => true,
                'kode' => $kode,
                'code' => 200,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Gagal generate kode: ' . $e->getMessage(),
                'code' => 500,
            ];
        }
    }
    
    public function store(array $raw): array
    {
        try {
            $data = $this->sanitizeData($raw);

            $validator = $this->validateStoreData($data);
            if ($validator->fails()) {
                return [
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors' => $validator->errors(),
                    'code' => 422,
                ];
            }

            $discountValidation = $this->validateDiscounts($data);
            if (!$discountValidation['valid']) {
                return [
                    'success' => false,
                    'message' => $discountValidation['message'],
                    'code' => 422,
                ];
            }

            DB::beginTransaction();

            $isEdit = !empty($data['NoTrans']);
            $noTrans = $isEdit ? $data['NoTrans'] : $this->generateTransId();

            $tanggalTrans = \DateTime::createFromFormat('d/m/Y', $data['TanggalTrans']);
            if (!$tanggalTrans) {
                throw new \Exception('Format tanggal tidak valid.');
            }

            $tglJatuhTempo = clone $tanggalTrans;
            $tglJatuhTempo->add(new \DateInterval('P' . $data['UmurTempo'] . 'D'));

            $kodeManual = $data['KodeManual'];
            if (!$isEdit && empty($kodeManual)) {
                $kodeManual = $this->generateKode()['kode'];
            }

            $calculations = $this->calculateTotals($data);

            $transactionData = [
                'NoTrans' => $noTrans,
                'KodeManual' => $kodeManual,
                'TanggalTrans' => $tanggalTrans->format('Y-m-d'),
                'IDPerson' => $data['IDPerson'],
                'NoFaktur' => $data['NoFaktur'],
                'UmurTempo' => $data['UmurTempo'],
                'TglJatuhTempo' => $tglJatuhTempo->format('Y-m-d'),
                'DiskonProsen' => $calculations['globalDiskonPersen'],
                'DiskonNominal' => $calculations['globalDiskonNominal'],
                'PPNProsen' => $calculations['ppnProsen'],
                'PPNNominal' => $calculations['ppnNominal'],
                'TotalHarga' => $calculations['totalHarga'],
                'TotalSetelahDiskon' => $calculations['totalSetelahDiskon'],
                'TotalTagihan' => $calculations['totalTagihan'],
                'NominalKredit' => $calculations['totalTagihan'],
                'JenisTrans' => 'PEMBELIAN',
                'JenisBayar' => 'TUNAI',
                'MetodeBayar' => 'KREDIT',
                'StatusTrans' => 'SELESAI',
                'StatusFaktur' => 'BELUM LUNAS',
                'IsBayar' => 0,
                'TipeTrans' => 'OFFLINE',
            ];

            if ($isEdit) {
                $this->transaksiModel->where('NoTrans', $noTrans)->update($transactionData);
                $this->itemTransaksiModel->where('NoTrans', $noTrans)->delete();
            } else {
                $this->transaksiModel->create($transactionData);
            }

            $this->saveItems($noTrans, $data, $calculations);

            DB::commit();

            return [
                'success' => true,
                'message' => $isEdit ? 'Data transaksi pembelian berhasil diperbarui!' : 'Data transaksi pembelian berhasil disimpan!',
                'data' => [
                    'NoTrans' => $noTrans,
                    'KodeManual' => $kodeManual,
                    'calculations' => $calculations,
                ],
                'code' => 200,
            ];
        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'code' => 500,
            ];
        }
    }
    
    public function delete(array $raw): array
    {
        DB::beginTransaction();
        try {
            $deleteParams = Purify::clean($raw);
            $NoTrans = isset($deleteParams['id']) ? Purify::clean(my_decrypt($deleteParams['id'])) : null;

            if (!$NoTrans) {
                return [
                    'status' => false,
                    'message' => 'Mohon maaf data tidak ditemukan.',
                    'code' => 404,
                ];
            }

            $itemsDeleted = $this->itemTransaksiModel->where('NoTrans', $NoTrans)->delete();

            if ($itemsDeleted !== false) {
                $transDeleted = $this->transaksiModel->where('NoTrans', $NoTrans)->delete();

                if ($transDeleted) {
                    DB::commit();
                    return [
                        'status' => true,
                        'message' => 'Berhasil menghapus data.',
                        'code' => 200,
                    ];
                }
            }

            return [
                'status' => false,
                'message' => 'Mohon maaf gagal menghapus data.',
                'code' => 400,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'status' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'code' => 500,
            ];
        }
    }
    
    protected function calculateTotals(array $data): array
    {
        $totalHarga = 0;
        $totalItemDiskonNominal = 0;
        $itemCount = count($data['IDBarang']);

        $globalDiskonPersen = $data['DiskonGlobalPersen'] ?? 0;
        $globalDiskonNominal = $data['DiskonGlobalNominal'] ?? 0;
        $hasGlobalDiscount = ($globalDiskonPersen > 0 || $globalDiskonNominal > 0);

        $itemCalculations = [];

        for ($i = 0; $i < $itemCount; $i++) {
            $qty = $data['QtyDebet'][$i];
            $harga = $data['HargaNormal'][$i];
            $hargaJadi = $qty * $harga;
            $totalHarga += $hargaJadi;

            $diskonPersen = $data['DiskonProsen'][$i] ?? 0;
            $diskonNominal = $data['DiskonNominal'][$i] ?? 0;

            if ($diskonPersen > 0) {
                $diskonNominal = ($hargaJadi * $diskonPersen) / 100;
            }

            $totalItemDiskonNominal += $diskonNominal;

            $itemCalculations[$i] = [
                'HargaJadi' => $hargaJadi,
                'DiskonNominal' => $diskonNominal,
                'Total' => $hargaJadi - $diskonNominal,
            ];
        }

        $totalSetelahDiskon = $totalHarga;

        if (!$hasGlobalDiscount && $totalItemDiskonNominal > 0) {
            $totalSetelahDiskon = $totalSetelahDiskon - $totalItemDiskonNominal;
        } elseif ($hasGlobalDiscount) {
            if ($globalDiskonPersen > 0) {
                $totalSetelahDiskon = $totalSetelahDiskon - ($totalSetelahDiskon * ($globalDiskonPersen / 100));
            }
            if ($globalDiskonNominal > 0) {
                $totalSetelahDiskon = $totalSetelahDiskon - $globalDiskonNominal;
            }
        }

        $ppnProsen = $data['PPNProsen'] ?? 0;
        $ppnNominal = ($ppnProsen * $totalSetelahDiskon) / 100;
        $totalTagihan = $totalSetelahDiskon + $ppnNominal;

        return [
            'totalHarga' => $totalHarga,
            'totalSetelahDiskon' => $totalSetelahDiskon,
            'ppnProsen' => $ppnProsen,
            'ppnNominal' => $ppnNominal,
            'totalTagihan' => $totalTagihan,
            'globalDiskonPersen' => $globalDiskonPersen,
            'globalDiskonNominal' => $globalDiskonNominal,
            'itemCalculations' => $itemCalculations,
        ];
    }
    
    protected function saveItems(string $noTrans, array $data, array $calculations): void
    {
        $itemCount = count($data['IDBarang']);

        for ($i = 0; $i < $itemCount; $i++) {
            $expDate = null;
            if (!empty($data['TglExp'][$i])) {
                $expDateTime = \DateTime::createFromFormat('d/m/Y', $data['TglExp'][$i]);
                if ($expDateTime) {
                    $expDate = $expDateTime->format('Y-m-d');
                }
            }

            $itemData = [
                'NoUrut' => $i + 1,
                'NoTrans' => $noTrans,
                'IDBarang' => $data['IDBarang'][$i],
                'IDSatuan' => $data['IDSatuan'][$i] ?? '',
                'Konversi' => $data['Konversi'][$i] ?? 1,
                'QtyDebet' => $data['QtyDebet'][$i],
                'HargaNormal' => $data['HargaNormal'][$i],
                'DiskonProsen' => $data['DiskonProsen'][$i] ?? 0,
                'DiskonNominal' => $calculations['itemCalculations'][$i]['DiskonNominal'],
                'Total' => $calculations['itemCalculations'][$i]['Total'],
                'HargaJadi' => $calculations['itemCalculations'][$i]['HargaJadi'],
                'KodeBatch' => $data['KodeBatch'][$i] ?? '',
                'TglExp' => $expDate,
                'NilaiHPP' => $data['HargaNormal'][$i],
            ];

            $this->itemTransaksiModel->create($itemData);

            $this->hargaSatuanModel->where('IDBarang', $data['IDBarang'][$i])
                ->where('IDSatuan', $data['IDSatuan'][$i])
                ->update(['HargaBeli' => $data['HargaNormal'][$i]]);
        }
    }
    
    protected function validateStoreData(array $data)
    {
        $rules = [
            'TanggalTrans' => 'required|string',
            'KodeManual' => 'required|string|max:50',
            'IDPerson' => 'required|string',
            'NoFaktur' => 'required|string|max:100',
            'UmurTempo' => 'required|integer|min:0',
            'IDBarang' => 'required|array|min:1',
            'IDBarang.*' => 'required|string',
            'QtyDebet' => 'required|array',
            'QtyDebet.*' => 'required|numeric|min:0.01',
            'HargaNormal' => 'required|array',
            'HargaNormal.*' => 'required|numeric|min:0',
            'DiskonProsen' => 'array',
            'DiskonProsen.*' => 'nullable|numeric|min:0|max:100',
            'DiskonNominal' => 'array',
            'DiskonNominal.*' => 'nullable|numeric|min:0',
            'DiskonGlobalPersen' => 'nullable|numeric|min:0|max:100',
            'DiskonGlobalNominal' => 'nullable|numeric|min:0',
            'PPNProsen' => 'nullable|numeric|min:0|max:100',
        ];

        $messages = [
            'required' => ':attribute harus diisi.',
            'string' => ':attribute harus berupa teks.',
            'numeric' => ':attribute harus berupa angka.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute maksimal :max.',
            'array' => ':attribute harus berupa array.',
            'IDBarang.min' => 'Minimal harus ada 1 item barang.',
            'QtyDebet.*.min' => 'Qty harus lebih dari 0.',
            'HargaNormal.*.min' => 'Harga harus 0 atau lebih.',
            'DiskonProsen.*.max' => 'Diskon persentase maksimal 100%.',
            'DiskonGlobalPersen.max' => 'Diskon global persentase maksimal 100%.',
            'PPNProsen.max' => 'PPN maksimal 100%.',
        ];

        return Validator::make($data, $rules, $messages);
    }
    
    protected function validateDiscounts(array $data): array
    {
        $hasItemDiscount = false;
        $hasGlobalDiscount = false;

        if (isset($data['DiskonProsen'])) {
            foreach ($data['DiskonProsen'] as $diskonPersen) {
                if (!empty($diskonPersen) && $diskonPersen > 0) {
                    $hasItemDiscount = true;
                    break;
                }
            }
        }

        if (!$hasItemDiscount && isset($data['DiskonNominal'])) {
            foreach ($data['DiskonNominal'] as $diskonNominal) {
                if (!empty($diskonNominal) && $diskonNominal > 0) {
                    $hasItemDiscount = true;
                    break;
                }
            }
        }

        $globalDiskonPersen = $data['DiskonGlobalPersen'] ?? 0;
        $globalDiskonNominal = $data['DiskonGlobalNominal'] ?? 0;
        if ($globalDiskonPersen > 0 || $globalDiskonNominal > 0) {
            $hasGlobalDiscount = true;
        }

        if ($hasItemDiscount && $hasGlobalDiscount) {
            return [
                'valid' => false,
                'message' => 'Tidak dapat menggunakan diskon item dan diskon global secara bersamaan. Pilih salah satu jenis diskon.',
            ];
        }

        if (isset($data['DiskonProsen']) && isset($data['DiskonNominal'])) {
            $itemCount = count($data['IDBarang']);
            for ($i = 0; $i < $itemCount; $i++) {
                $diskonPersen = $data['DiskonProsen'][$i] ?? 0;
                $diskonNominal = $data['DiskonNominal'][$i] ?? 0;
                if ($diskonPersen > 0 && $diskonNominal > 0) {
                    return [
                        'valid' => false,
                        'message' => 'Pada item ke-' . ($i + 1) . ', tidak dapat menggunakan diskon persentase dan nominal secara bersamaan. Pilih salah satu jenis diskon.',
                    ];
                }
            }
        }

        if ($globalDiskonPersen > 0 && $globalDiskonNominal > 0) {
            return [
                'valid' => false,
                'message' => 'Tidak dapat menggunakan diskon global persentase dan nominal secara bersamaan. Pilih salah satu jenis diskon.',
            ];
        }

        return ['valid' => true];
    }
    
    protected function sanitizeData(array $data): array
    {
        $sanitized = [];
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = array_map(function ($v) {
                    return is_string($v) ? Purify::clean($v) : $v;
                }, $value);
            } else {
                $sanitized[$key] = is_string($value) ? Purify::clean($value) : $value;
            }
        }
        return $sanitized;
    }
    
    protected function generateTransId(): string
    {
        $monthYear = date('my');
        $prefix = 'TRX-' . $monthYear;

        $lastTrans = $this->transaksiModel->where('NoTrans', 'like', $prefix . '%')
            ->orderBy('NoTrans', 'desc')
            ->first();

        $kode = 1;
        if ($lastTrans) {
            $lastCode = substr($lastTrans->NoTrans, -7);
            $kode = intval($lastCode) + 1;
        }

        $formattedCode = str_pad($kode, 7, '0', STR_PAD_LEFT);
        return $prefix . '-' . $formattedCode;
    }
}
