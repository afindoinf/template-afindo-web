<?php

namespace App\Http\Controllers\Manajemen;

use App\Http\Controllers\Controller;
use App\Models\ServerSistem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class SettingController extends Controller
{
    private $menu = 'Sistem Setting';

    private $serverSistem;

    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->serverSistem = new ServerSistem;
        $this->akses = $this->getAkses();
    }

    public function getIndex(Request $request)
    {
        $columns = [
            [
                'data' => 'DT_RowIndex',
                'orderable' => false,
                'searchable' => false,
                'name' => 'No',
                'class' => 'text-center',
                'cetak' => true,
                'width' => '5%',
            ],
            [
                'data' => 'NamaSetting',
                'name' => 'Nama Setting',
                'cetak' => true,
            ],
            [
                'data' => 'Value1',
                'name' => 'Value 1',
                'cetak' => true,
            ],
            [
                'orderable' => false,
                'class' => 'text-center',
                'data' => 'action',
                'name' => '#',
                'cetak' => false,
                'width' => '10%',
            ],
        ];

        $buttons = [];

        $config = [
            'ajaxUrl' => url('sistem-setting/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Manajemen Setting',
        ];

        $columnsBank = [
            [
                'data' => 'DT_RowIndex',
                'orderable' => false,
                'searchable' => false,
                'name' => 'No',
                'class' => 'text-center',
                'cetak' => true,
                'width' => '5%',
            ],
            [
                'data' => 'NamaSetting',
                'name' => 'Nama Bank',
                'cetak' => true,
            ],
            [
                'data' => 'Value1',
                'name' => 'Atas Nama Bank',
                'cetak' => true,
            ],
            [
                'data' => 'Value2',
                'name' => 'Nomor Rekening',
                'cetak' => true,
            ],
            [
                'orderable' => false,
                'class' => 'text-center',
                'data' => 'action',
                'name' => '#',
                'cetak' => false,
                'width' => '10%',
            ],
        ];

        $buttonsBank = [];
        if ($this->akses->AddData) {
            $buttonsBank[] = [
                'type' => 'add',
                'label' => 'Tambah Data',
                'url' => 'javascript:openAddBankModal()',
            ];
        }

        $configBank = [
            'ajaxUrl' => url('sistem-setting/listdata-bank'),
            'columns' => $columnsBank,
            'buttons' => $buttonsBank,
            'title' => 'Manajemen Setting Bank',
        ];

        $columnsPerusahaan = [
            [
                'data' => 'DT_RowIndex',
                'orderable' => false,
                'searchable' => false,
                'name' => 'No',
                'class' => 'text-center',
                'cetak' => true,
                'width' => '5%',
            ],
            [
                'data' => 'NamaSetting',
                'name' => 'Nama Setting',
                'cetak' => true,
            ],
            [
                'data' => 'Value1',
                'name' => 'Value',
                'cetak' => true,
            ],
            [
                'data' => 'aktif',
                'name' => 'Aktif',
                'cetak' => true,
            ],
            [
                'orderable' => false,
                'class' => 'text-center',
                'data' => 'action',
                'name' => '#',
                'cetak' => false,
                'width' => '10%',
            ],
        ];

        $configPerusahaan = [
            'ajaxUrl' => url('sistem-setting/listdata-perusahaan'),
            'columns' => $columnsPerusahaan,
            'buttons' => $buttons,
            'title' => 'Manajemen Setting Perusahaan',
        ];

        return view('manajemen.setting.index', [
            'config' => $config,
            'configBank' => $configBank,
            'configPerusahaan' => $configPerusahaan,
            'title' => 'Manajemen Setting',
        ]);
    }

    public function xgetListdata(Request $request)
    {
        $params = $request->all();

        $cari = Purify::clean($params['cari']) ?? '';
        unset($params['cari']);
        if ($cari != '') {
            $params['orLike'] = [
                ['NamaSetting', $cari],
            ];
        }

        $params['where'] = [
            ['Value3', '!=', 'bank'],
            ['Value3', '!=', 'perusahaan'],
        ];

        $params['pre_datatable'] = function ($datatable) {
            return $datatable->addColumn('action', function ($row) {
                $button = '';
                if ($this->akses->EditData) {
                    $button .= '<a style="padding:5px;" class="text-primary" href="#" onclick="editSetting(\'' . my_encrypt($row->NoSetting) . '\', \'' . addslashes($row->NamaSetting) . '\', \'' . addslashes($row->Value1) . '\', \'' . addslashes($row->Value3) . '\')" data-bs-toggle="modal" data-bs-target="#editModal"><i class="' . ($row->Value3 == 'file' ? 'bx bx-file' : 'bx bx-edit') . '"></i> Edit</a>';
                }

                return $button;
            })->setRowData([
                'data-id' => function ($row) {
                    return my_encrypt($row->NoSetting);
                },
            ])->rawColumns(['action']);
        };

        return $this->serverSistem->getRows($params);
    }

    public function xgetListdataBank(Request $request)
    {
        $params = $request->all();

        $cari = Purify::clean($params['cari']) ?? '';
        unset($params['cari']);
        if ($cari != '') {
            $params['orLike'] = [
                ['NamaSetting', $cari],
                ['Value1', $cari],
                ['Value2', $cari],
            ];
        }

        $params['where'] = [
            ['Value3', 'bank'],
        ];

        $params['pre_datatable'] = function ($datatable) {
            return $datatable->addColumn('action', function ($row) {
                $button = '';
                if ($this->akses->EditData) {
                    $button .= '<a style="padding:5px;" class="text-primary" href="#" onclick="editBank(\'' . my_encrypt($row->NoSetting) . '\', \'' . addslashes($row->NamaSetting) . '\', \'' . addslashes($row->Value2) . '\', \'' . addslashes($row->Value1) . '\')" data-bs-toggle="modal" data-bs-target="#editBankModal"><i class="bx bx-edit"></i> Edit</a>';
                }

                return $button;
            })->setRowData([
                'data-id' => function ($row) {
                    return my_encrypt($row->NoSetting);
                },
            ])->rawColumns(['action']);
        };

        return $this->serverSistem->getRows($params);
    }

    public function xgetListdataPerusahaan(Request $request)
    {
        $params = $request->all();

        $cari = Purify::clean($params['cari']) ?? '';
        unset($params['cari']);
        if ($cari != '') {
            $params['orLike'] = [
                ['NamaSetting', $cari],
                ['Value1', $cari],
            ];
        }

        $params['where'] = [
            ['Value3', 'perusahaan'],
        ];

        $params['pre_datatable'] = function ($datatable) {
            return $datatable->addColumn('action', function ($row) {
                $button = '';
                if ($this->akses->EditData) {
                    $button .= '<a style="padding:5px;" class="text-primary" href="#" onclick="editSetting(\'' . my_encrypt($row->NoSetting) . '\', \'' . addslashes($row->NamaSetting) . '\', \'' . addslashes($row->Value1) . '\', \'' . addslashes($row->Value3) . '\')" data-bs-toggle="modal" data-bs-target="#editModal"><i class="' . ($row->Value3 == 'file' ? 'bx bx-file' : 'bx bx-edit') . '"></i> Edit</a>';
                }

                return $button;
            })->addColumn('aktif', function ($row) {
                $button = '';
                if ($this->akses->EditData) {
                    $button .= '<label class="switch switch-primary">
                                    <input type="checkbox" class="switch-input" ' . ($row->Value2 == 1 ? 'checked' : '') . ' />
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on">
                                            <i class="bx bx-check"></i>
                                        </span>
                                        <span class="switch-off">
                                            <i class="bx bx-x"></i>
                                        </span>
                                    </span>
                                </label>';
                }

                return $button;
            })->setRowData([
                'data-id' => function ($row) {
                    return my_encrypt($row->NoSetting);
                },
            ])->rawColumns(['action', 'aktif']);
        };

        return $this->serverSistem->getRows($params);
    }

    public function postUpdate(Request $request)
    {
        DB::beginTransaction();
        try {
            $NoSetting = Purify::clean(my_decrypt($request->input('NoSetting')));
            $Value1 = $request->input('Value1');

            if (! $NoSetting) {
                return response()->json(['status' => false, 'message' => 'Data setting tidak ditemukan'], 200);
            }

            // Handle file upload if Value3 is 'file'
            if ($request->hasFile('Value1')) {
                $result = uploadFilePublic($request->file('Value1'), 'settings');
                if ($result['success']) {
                    $Value1 = $result['filename'];
                }
            }

            $updateData = ['Value1' => $Value1];
            $result = $this->serverSistem->updateData($updateData, ['NoSetting' => $NoSetting]);

            if ($result !== false) {
                DB::commit();

                return response()->json(['status' => true, 'message' => 'Berhasil mengubah setting'], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'Mohon maaf gagal mengubah setting'], 200);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['status' => false, 'message' => $e->getMessage()], 200);
        }
    }

    public function postStoreBank(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'nama_bank' => 'required|string|max:255',
                'no_rekening' => 'required|string|max:255',
                'nama_pemilik' => 'required|string|max:255',
            ]);

            $noSetting = $this->serverSistem->getNoSetting();

            $insertData = [
                'NoSetting' => $noSetting,
                'NamaSetting' => Purify::clean($request->input('nama_bank')),
                'Value1' => Purify::clean($request->input('nama_pemilik')),
                'Value2' => Purify::clean($request->input('no_rekening')),
                'Value3' => 'bank',
            ];

            $result = $this->serverSistem->insertData($insertData);

            if ($result !== false) {
                DB::commit();

                return response()->json(['status' => true, 'message' => 'Berhasil menambah data bank'], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'Mohon maaf gagal menambah data bank'], 200);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['status' => false, 'message' => $e->getMessage()], 200);
        }
    }

    public function postUpdateStatus(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'NoSetting' => 'required',
                'status' => 'required',
            ]);

            $NoSetting = Purify::clean(my_decrypt($request->input('NoSetting')));
            $statusInput = $request->input('status');

            if ($statusInput === true || $statusInput === 'true' || $statusInput === '1' || $statusInput === 1) {
                $status = 1;
            } else {
                $status = 0;
            }

            if (! $NoSetting) {
                return response()->json(['status' => false, 'message' => 'Data setting tidak ditemukan'], 200);
            }

            $updateData = [
                'Value2' => $status,
            ];

            $result = $this->serverSistem->updateData($updateData, ['NoSetting' => $NoSetting]);

            if ($result !== false) {
                DB::commit();

                return response()->json(['status' => true, 'message' => 'Berhasil mengubah status setting'], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'Mohon maaf gagal mengubah status setting'], 200);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['status' => false, 'message' => $e->getMessage()], 200);
        }
    }

    public function postUpdateBank(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'id' => 'required',
                'nama_bank' => 'required|string|max:255',
                'no_rekening' => 'required|string|max:255',
                'nama_pemilik' => 'required|string|max:255',
            ]);

            $NoSetting = Purify::clean(my_decrypt($request->input('id')));

            if (! $NoSetting) {
                return response()->json(['status' => false, 'message' => 'Data bank tidak ditemukan'], 200);
            }

            $updateData = [
                'NamaSetting' => Purify::clean($request->input('nama_bank')),
                'Value1' => Purify::clean($request->input('nama_pemilik')),
                'Value2' => Purify::clean($request->input('no_rekening')),
            ];

            $result = $this->serverSistem->updateData($updateData, ['NoSetting' => $NoSetting]);

            if ($result !== false) {
                DB::commit();

                return response()->json(['status' => true, 'message' => 'Berhasil mengubah data bank'], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'Mohon maaf gagal mengubah data bank'], 200);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['status' => false, 'message' => $e->getMessage()], 200);
        }
    }
}
