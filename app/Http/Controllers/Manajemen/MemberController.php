<?php

namespace App\Http\Controllers\Manajemen;

use App\Http\Controllers\Controller;
use App\Models\MstDesa;
use App\Models\MstKabupaten;
use App\Models\MstKecamatan;
use App\Models\MstPerson;
use App\Models\MstProvinsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Stevebauman\Purify\Facades\Purify;

class MemberController extends Controller
{
    private $menu = 'Manajemen Member';

    private $member;

    private $akses;

    public function __construct()
    {
        View::share('menu', $this->menu);
        View::share('title', $this->menu);
        $this->member = new MstPerson;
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
                'data' => 'IDPerson',
                'name' => 'Kode Member',
                'cetak' => true,
            ],
            [
                'data' => 'TglRegistrasi',
                'name' => 'Tanggal Registrasi',
                'cetak' => true,
            ],
            [
                'data' => 'TglVerifikasi',
                'name' => 'Tanggal Verifikasi',
                'cetak' => true,
            ],
            [
                'data' => 'NamaUsaha',
                'name' => 'Nama Usaha',
                'cetak' => true,
            ],
            [
                'data' => 'NamaPIC',
                'name' => 'Nama PIC',
                'cetak' => true,
            ],
            [
                'data' => 'NPWP',
                'name' => 'NPWP',
                'cetak' => true,
            ],
            [
                'data' => 'NoHP',
                'name' => 'No HP',
                'cetak' => true,
            ],
            [
                'data' => 'Status',
                'name' => 'Status',
                'cetak' => false,
            ],
            [
                'orderable' => false,
                'class' => 'text-center',
                'data' => 'action',
                'name' => '#',
                'cetak' => false,
                'width' => '13%',
            ],
        ];

        $buttons = [];

        if ($this->akses->AddData) {
            $buttons[] = [
                'type' => 'add',
                'label' => 'Tambah Data',
                'url' => url('manajemen-member/create'),
            ];
        }
        if ($this->akses->DeleteData) {
            $buttons[] = [
                'type' => 'delete',
                'param' => ['id'],
                'url' => url('manajemen-member/delete'),
            ];
        }
        if ($this->akses->PrintData) {
            $buttons[] = [
                'type' => 'excel',
                'label' => 'Export Data',
                'class' => 'btn btn-success',
                'icon' => 'bx bx-download',
                'url' => url('manajemen-member/export'),
            ];
        }

        $config = [
            'ajaxUrl' => url('manajemen-member/listdata'),
            'columns' => $columns,
            'buttons' => $buttons,
            'title' => 'Manajemen Member',
        ];

        return view('manajemen.member.index', [
            'config' => $config,
            'title' => 'Manajemen Member',
        ]);
    }

    public function xgetListdata(Request $request)
    {
        $params = $request->all();

        $cari = Purify::clean($params['cari']) ?? '';
        unset($params['cari']);
        if ($cari != '') {
            $params['orLike'] = [
                ['NamaUsaha', $cari],
                ['NamaPIC', $cari],
                ['NoHP', $cari],
            ];
        }

        $IsVerified = Purify::clean($params['IsVerified']) ?? '';
        unset($params['IsVerified']);
        if ($IsVerified != '') {
            $params['where'][] = ['IsVerified', '=', $IsVerified];
        }

        $params['where'][] = ['IsSupplier', '=', 0];

        $params['pre_datatable'] = function ($datatable) {
            return $datatable
                ->addColumn('Status', function ($row) {
                    return (@$row->IsVerified ?? 0) > 0 ? '<span class="badge rounded-pill bg-label-success">Terverifikasi</span>' : '<span class="badge rounded-pill bg-label-danger">Belum Terverifikasi</span>';
                })
                ->addColumn('action', function ($row) {
                    $button = '';
                    if ($this->akses->EditData) {
                        $button .= '<a style="padding:5px;" title="Verifikasi" class="text-warning" href="' . url('manajemen-member/detail/' . my_encrypt($row->IDPerson)) . '"><i class="bx bx-check-shield"></i> </a>';

                        $button .= '<a style="padding:5px;" title="Edit" class="text-primary" href="' . url('manajemen-member/create/' . my_encrypt($row->IDPerson)) . '"><i class="bx bx-edit"></i> </a>';
                    }

                    return $button;
                })
                ->editColumn('TglRegistrasi', function ($row) {
                    return date('d/m/Y', strtotime($row->TglRegistrasi));
                })
                ->editColumn('TglVerifikasi', function ($row) {
                    return $row->TglVerifikasi != null ? date('d/m/Y', strtotime($row->TglVerifikasi)) : '-';
                })
                ->setRowData([
                    'data-id' => function ($row) {
                        return my_encrypt($row->IDPerson);
                    },
                ])
                ->rawColumns(['action', 'Status']);
        };

        return $this->member->getRows($params);
    }

    public function getDetail(Request $request, ?string $kode = null)
    {
        $x = [];
        if (isset($kode)) {
            $IDPerson = Purify::clean(my_decrypt($kode));
            $x['data'] = $this->member->getRow([
                'join' => [
                    [
                        'table' => 'mstdesa',
                        'on' => function ($join) {
                            $join->on('mstperson.IDDesa', '=', 'mstdesa.IDDesa')
                                ->on('mstperson.IDKec', '=', 'mstdesa.IDKec')
                                ->on('mstperson.IDKab', '=', 'mstdesa.IDKab')
                                ->on('mstperson.IDProv', '=', 'mstdesa.IDProv');
                        },
                        'param' => 'left',
                    ],
                    [
                        'table' => 'mstkecamatan',
                        'on' => function ($join) {
                            $join->on('mstdesa.IDKec', '=', 'mstkecamatan.IDKec');
                        },
                        'param' => 'left',
                    ],
                    [
                        'table' => 'mstkabupaten',
                        'on' => function ($join) {
                            $join->on('mstdesa.IDKab', '=', 'mstkabupaten.IDKab');
                        },
                        'param' => 'left',
                    ],
                    [
                        'table' => 'mstprovinsi',
                        'on' => function ($join) {
                            $join->on('mstdesa.IDProv', '=', 'mstprovinsi.IDProv');
                        },
                        'param' => 'left',
                    ],
                ],
                'where' => [
                    'IDPerson' => $IDPerson,
                ],
            ])['data'];
        }

        return view('manajemen.member.detail', $x);
    }

    public function getCreate(Request $request, ?string $kode = null)
    {
        $x = [];
        if (isset($kode)) {
            $IDPerson = Purify::clean(my_decrypt($kode));
            $x['data'] = $this->member->getRow([
                'join' => [
                    [
                        'table' => 'mstdesa',
                        'on' => function ($join) {
                            $join->on('mstperson.IDDesa', '=', 'mstdesa.IDDesa')
                                ->on('mstperson.IDKec', '=', 'mstdesa.IDKec')
                                ->on('mstperson.IDKab', '=', 'mstdesa.IDKab')
                                ->on('mstperson.IDProv', '=', 'mstdesa.IDProv');
                        },
                        'param' => 'left',
                    ],
                    [
                        'table' => 'mstkecamatan',
                        'on' => function ($join) {
                            $join->on('mstdesa.IDKec', '=', 'mstkecamatan.IDKec');
                        },
                        'param' => 'left',
                    ],
                    [
                        'table' => 'mstkabupaten',
                        'on' => function ($join) {
                            $join->on('mstdesa.IDKab', '=', 'mstkabupaten.IDKab');
                        },
                        'param' => 'left',
                    ],
                    [
                        'table' => 'mstprovinsi',
                        'on' => function ($join) {
                            $join->on('mstdesa.IDProv', '=', 'mstprovinsi.IDProv');
                        },
                        'param' => 'left',
                    ],
                ],
                'where' => [
                    'IDPerson' => $IDPerson,
                ],
            ])['data'];
        }

        $x['provinsi'] = MstProvinsi::all();

        return view('manajemen.member.create', $x);
    }

    public function postStore(Request $request)
    {
        $insertdata = request()->except(['_token', 'UlangiPassword']);
        $uploadedFiles = [];
        DB::beginTransaction();
        try {
            $IDPerson = my_decrypt(Purify::clean($request->input('IDPerson')));
            $edit = ! empty($IDPerson);

            // Validasi password hanya untuk insert
            if (! $edit) {
                if ($request->input('Password') !== $request->input('UlangiPassword')) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Password dan Ulangi Password tidak sama.',
                    ], 200);
                }

                if (empty($request->input('Password'))) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Password wajib diisi.',
                    ], 200);
                }

                // Hash password
                $insertdata['Password'] = Hash::make($request->input('Password'));
                $IDPerson = $this->member->getKodeMember();
            } else {
                // Hapus password dari data update
                unset($insertdata['Password']);
            }

            // Handle TglRegistrasi conversion
            if (isset($insertdata['TglRegistrasi']) && ! empty($insertdata['TglRegistrasi'])) {
                try {
                    $insertdata['TglRegistrasi'] = \Carbon\Carbon::createFromFormat('d/m/Y', $insertdata['TglRegistrasi'])->format('Y-m-d');
                } catch (\Exception $e) {
                    $insertdata['TglRegistrasi'] = now();
                }
            } else {
                $insertdata['TglRegistrasi'] = now();
            }

            $fileFields = ['FileNPWP', 'FileKTP', 'FileSIA', 'FileSIPA', 'FileCDOB', 'FileSpesimen'];

            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $result = uploadFilePublic($request->file($field), 'filemember');
                    if ($result['success']) {
                        $insertdata[$field] = $result['filename'];
                        $uploadedFiles[] = 'public/filemember/' . $result['filename'];
                    }
                } else {
                    if ($edit) {
                        unset($insertdata[$field]);
                    }
                }
            }

            if (! $edit) {
                $pesan = 'menambah data';
                $insertdata['IDPerson'] = $IDPerson;
                $insertdata['IsSupplier'] = 0;
                $insertdata['TglVerifikasi'] = now();
                $insertdata['IsVerified'] = 1;
                $result = $this->member->insertData($insertdata);
            } else {
                $pesan = 'mengubah data';
                unset($insertdata['IDPerson']);
                $result = $this->member->updateData($insertdata, ['IDPerson' => $IDPerson]);
            }

            if ($result !== false) {
                DB::commit();

                return response()->json(['status' => true, 'message' => "Berhasil $pesan"], 200);
            } else {
                $this->rollbackUploadedFiles($uploadedFiles);
                DB::rollBack();

                Log::error('Database operation failed for member', [
                    'operation' => $edit ? 'update' : 'insert',
                    'IDPerson' => $IDPerson,
                    'user_id' => Auth::id() ?? 'guest',
                ]);

                return response()->json([
                    'status' => false,
                    'message' => "Mohon maaf gagal $pesan. Silakan coba lagi atau hubungi administrator.",
                ], 200);
            }
        } catch (\Exception $e) {
            $this->rollbackUploadedFiles($uploadedFiles);
            DB::rollBack();

            Log::error('Exception in member store operation', [
                'exception' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id() ?? 'guest',
                'request_data' => $request->except(['_token', 'FileNPWP', 'FileKTP', 'FileSIA', 'FileSIPA', 'FileCDOB', 'FileSpesimen']),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan sistem. Silakan coba lagi atau hubungi administrator.',
                'debug_message' => config('app.debug') ? $e->getMessage() : null,
            ], 200);
        }
    }

    public function postDelete(Request $request)
    {
        DB::beginTransaction();
        try {
            $deleteParams = Purify::clean($request->all());

            $IDPerson = isset($deleteParams['id']) ? Purify::clean(my_decrypt($deleteParams['id'])) : null;

            if (! $IDPerson) {
                return response()->json([
                    'status' => false,
                    'message' => 'Mohon maaf data tidak ditemukan.',
                ]);
            }

            $result = $this->member->deleteData(['IDPerson' => $IDPerson]);
            if ($result) {
                DB::commit();

                return response()->json([
                    'status' => true,
                    'message' => 'Berhasil menghapus data.',
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Mohon maaf gagal menghapus data.',
                ]);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ]);
        }
    }

    public function getExport(Request $request)
    {
        $params = $request->all();

        $cari = Purify::clean(@$params['cari']) ?? '';
        if ($cari != '') {
            $params['orLike'] = [
                ['NamaUsaha', $cari],
                ['NamaPIC', $cari],
                ['NoHP', $cari],
            ];
        }

        $params['where'][] = ['IsSupplier', '=', 0];
        $params['join'] = [
            [
                'table' => 'mstdesa',
                'on' => function ($join) {
                    $join->on('mstperson.IDDesa', '=', 'mstdesa.IDDesa')
                        ->on('mstperson.IDKec', '=', 'mstdesa.IDKec')
                        ->on('mstperson.IDKab', '=', 'mstdesa.IDKab')
                        ->on('mstperson.IDProv', '=', 'mstdesa.IDProv');
                },
                'param' => 'left',
            ],
            [
                'table' => 'mstkecamatan',
                'on' => function ($join) {
                    $join->on('mstdesa.IDKec', '=', 'mstkecamatan.IDKec');
                },
                'param' => 'left',
            ],
            [
                'table' => 'mstkabupaten',
                'on' => function ($join) {
                    $join->on('mstdesa.IDKab', '=', 'mstkabupaten.IDKab');
                },
                'param' => 'left',
            ],
            [
                'table' => 'mstprovinsi',
                'on' => function ($join) {
                    $join->on('mstdesa.IDProv', '=', 'mstprovinsi.IDProv');
                },
                'param' => 'left',
            ],
        ];

        $response = $this->member->getRows($params, false);
        $data = $response['data'] ?? [];

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();

        $spreadsheet->getProperties()
            ->setCreator('System')
            ->setLastModifiedBy('System')
            ->setTitle('Data Member')
            ->setSubject('Export Data Member')
            ->setDescription('Data Member yang diekspor dari sistem');

        $headers = [
            'A1' => 'No',
            'B1' => 'ID Person',
            'C1' => 'Nama Usaha',
            'D1' => 'Nama PIC',
            'E1' => 'No HP',
            'F1' => 'Email',
            'G1' => 'Alamat',
            'H1' => 'Provinsi',
            'I1' => 'Kabupaten',
            'J1' => 'Kecamatan',
            'K1' => 'Desa',
            'L1' => 'Tanggal Registrasi',
            'M1' => 'Status Verifikasi',
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ];

        $sheet->getStyle('A1:M1')->applyFromArray($headerStyle);

        $row = 2;
        $no = 1;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $item->IDPerson ?? '');
            $sheet->setCellValue('C' . $row, $item->NamaUsaha ?? '');
            $sheet->setCellValue('D' . $row, $item->NamaPIC ?? '');
            $sheet->setCellValue('E' . $row, $item->NoHP ?? '');
            $sheet->setCellValue('F' . $row, $item->Email ?? '');
            $sheet->setCellValue('G' . $row, $item->Alamat ?? '');
            $sheet->setCellValue('H' . $row, $item->NamaProv ?? '');
            $sheet->setCellValue('I' . $row, $item->NamaKab ?? '');
            $sheet->setCellValue('J' . $row, $item->NamaKec ?? '');
            $sheet->setCellValue('K' . $row, $item->NamaDesa ?? '');
            $sheet->setCellValue('L' . $row, $item->TglRegistrasi ? date('d/m/Y H:i', strtotime($item->TglRegistrasi)) : '');
            $sheet->setCellValue('M' . $row, $item->IsVerified ? 'Terverifikasi' : 'Belum Verifikasi');
            $row++;
        }

        foreach (range('A', 'M') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ];

        $sheet->getStyle('A1:M' . ($row - 1))->applyFromArray($styleArray);

        $filename = 'Data_Member_' . date('Y-m-d_H-i-s') . '.xlsx';

        $writer = new Xlsx($spreadsheet);

        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ];

        $callback = function () use ($writer) {
            $writer->save('php://output');
        };

        return response()->stream($callback, 200, $headers);
    }

    public function getKabupaten(Request $request)
    {
        $idProv = $request->input('id_prov');
        $kabupaten = MstKabupaten::where('IDProv', $idProv)->get();

        return response()->json($kabupaten);
    }

    public function getKecamatan(Request $request)
    {
        $idKab = $request->input('id_kab');
        $idProv = $request->input('id_prov');
        $kecamatan = MstKecamatan::where('IDKab', $idKab)->where('IDProv', $idProv)->get();

        return response()->json($kecamatan);
    }

    public function getDesa(Request $request)
    {
        $idKec = $request->input('id_kec');
        $idKab = $request->input('id_kab');
        $idProv = $request->input('id_prov');
        $desa = MstDesa::where('IDKec', $idKec)->where('IDKab', $idKab)->where('IDProv', $idProv)->get();

        return response()->json($desa);
    }

    public function postVerifikasi(Request $request)
    {
        try {
            $IDPerson = Purify::clean(my_decrypt($request->input('IDPerson')));

            $member = $this->member->getRow([
                'where' => [
                    'IDPerson' => $IDPerson,
                ],
            ]);

            if (! $member['status']) {
                return response()->json([
                    'status' => false,
                    'message' => 'Member tidak ditemukan',
                ]);
            }

            $update = $this->member->updateData([
                'IsVerified' => 1,
                'TglVerifikasi' => date('Y-m-d H:i:s'),
                'UserVerifikasi' => Auth::id(),
            ], ['IDPerson' => $IDPerson]);

            if ($update) {
                return response()->json([
                    'status' => true,
                    'message' => 'Member berhasil diverifikasi',
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Gagal memverifikasi member',
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error verifikasi member: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan sistem',
            ]);
        }
    }

    /**
     * Rollback uploaded files in case of error
     *
     * @param  array  $uploadedFiles  Array of file paths to delete
     * @return void
     */
    private function rollbackUploadedFiles(array $uploadedFiles)
    {
        foreach ($uploadedFiles as $filePath) {
            try {
                if (Storage::exists($filePath)) {
                    Storage::delete($filePath);
                    Log::info("Rolled back uploaded file: {$filePath}");
                }
            } catch (\Exception $e) {
                Log::error("Failed to rollback uploaded file: {$filePath}", [
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
