<?php

namespace App\Services;

use App\Models\AksesLevel;
use App\Models\MstUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Stevebauman\Purify\Facades\Purify;
use Yajra\DataTables\Facades\DataTables;

class UserService
{
    protected $userModel;
    protected $aksesLevelModel;

    public function __construct(
        MstUser $userModel,
        AksesLevel $aksesLevelModel
    ) {
        $this->userModel = $userModel;
        $this->aksesLevelModel = $aksesLevelModel;
    }

    /**
     * Get datatable list using Eloquent
     */
    public function getDatatableList(array $params)
    {
        $query = $this->userModel->newQuery()
            ->join('akseslevel', 'akseslevel.KodeLevel', '=', 'mstuser.KodeLevel')
            ->select('mstuser.*', 'akseslevel.NamaLevel')
            ->where('mstuser.IsAktif', 1);

        // Apply search filter
        if (!empty($params['cari'])) {
            $search = $params['cari'];
            $query->where(function ($q) use ($search) {
                $q->where('mstuser.NamaLengkap', 'like', "%{$search}%")
                    ->orWhere('mstuser.Email', 'like', "%{$search}%")
                    ->orWhere('mstuser.NoHP', 'like', "%{$search}%")
                    ->orWhere('mstuser.NIP', 'like', "%{$search}%");
            });
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $button = '';
                $button .= '<a style="padding:5px;" class="text-primary" href="' . url('manajemen-user/create/' . my_encrypt($row->IDUser)) . '"><i class="bx bx-edit"></i> </a>';
                return $button;
            })
            ->setRowData([
                'data-id' => function ($row) {
                    return my_encrypt($row->IDUser);
                },
            ])
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Find user by ID
     */
    public function findById(string $id)
    {
        $user = $this->userModel->newQuery()
            ->join('akseslevel', 'akseslevel.KodeLevel', '=', 'mstuser.KodeLevel')
            ->select('mstuser.*', 'akseslevel.NamaLevel')
            ->where('mstuser.IDUser', $id)
            ->where('mstuser.IsAktif', 1)
            ->first();

        if (!$user) {
            return [
                'status' => false,
                'message' => 'User tidak ditemukan',
                'data' => null,
            ];
        }

        return [
            'status' => true,
            'message' => 'User ditemukan',
            'data' => $user,
        ];
    }

    /**
     * Soft delete user using Eloquent
     */
    public function delete(string $id)
    {
        try {
            $user = $this->userModel->where('IDUser', $id)->first();

            if (!$user) {
                return [
                    'status' => false,
                    'message' => 'User tidak ditemukan',
                ];
            }

            $user->update(['IsAktif' => 0]);

            return [
                'status' => true,
                'message' => 'Berhasil menghapus data user',
            ];
        } catch (\Exception $e) {
            return [
                'status' => false,
                'message' => 'Gagal menghapus data user: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Save user with profile photo (private file) using Eloquent
     */
    public function saveWithPhoto(Request $request)
    {
        DB::beginTransaction();
        try {
            $IDUser = my_decrypt(Purify::clean($request->IDUser));
            $isEdit = !empty($IDUser);

            $payload = $this->sanitizeData($request->except(['_token', 'IDUser', 'FotoProfile']));

            // Handle profile photo upload (PRIVATE)
            if ($request->hasFile('FotoProfile')) {
                // Get existing user data for old photo deletion
                $existing = null;
                if ($isEdit) {
                    $existing = $this->userModel->where('IDUser', $IDUser)->first();
                }

                // Upload new photo to PRIVATE storage
                $result = uploadFilePrivate($request->file('FotoProfile'), 'user-photos');

                if ($result['success']) {
                    $payload['FotoProfile'] = $result['filename'];

                    // Delete old photo if exists
                    if ($existing && !empty($existing->FotoProfile)) {
                        deleteFilePrivate($existing->FotoProfile, 'user-photos');
                    }
                }
            }

            if (!$isEdit) {
                // Create new user
                $payload['IDUser'] = $this->userModel->getKode();
                $payload['IsAktif'] = 1;
                $payload['Username'] = $payload['NIP'];
                $payload['Password'] = Hash::make($payload['Password']);

                // Validasi NIP unik
                $nipExists = $this->userModel->where('NIP', $payload['NIP'])
                    ->where('IsAktif', 1)
                    ->exists();

                if ($nipExists) {
                    DB::rollBack();
                    return [
                        'status' => false,
                        'message' => 'NIP sudah digunakan, silakan gunakan NIP lain',
                    ];
                }

                $user = $this->userModel->create($payload);

                if (!$user) {
                    DB::rollBack();
                    return [
                        'status' => false,
                        'message' => 'Gagal menambah data user',
                    ];
                }
            } else {
                // Update existing user
                if (empty($payload['Password'])) {
                    unset($payload['Password']);
                } else {
                    $payload['Password'] = Hash::make($payload['Password']);
                }

                $user = $this->userModel->where('IDUser', $IDUser)->first();

                if (!$user) {
                    DB::rollBack();
                    return [
                        'status' => false,
                        'message' => 'User tidak ditemukan',
                    ];
                }

                $user->update($payload);
            }

            DB::commit();
            return [
                'status' => true,
                'message' => $isEdit ? 'Berhasil mengubah data user' : 'Berhasil menambah data user',
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'status' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get form data for create/edit
     */
    public function getFormData(?string $id = null)
    {
        $data = [
            'levels' => $this->aksesLevelModel->get()->pluck('NamaLevel', 'KodeLevel')->toArray(),
            'user' => null,
        ];

        if ($id) {
            $result = $this->findById($id);
            if ($result['status']) {
                $data['user'] = $result['data'];
            }
        }

        return $data;
    }

    /**
     * Check if NIP exists
     */
    public function checkNipExists(string $nip, ?string $excludeId = null)
    {
        $query = $this->userModel->where('NIP', $nip)->where('IsAktif', 1);

        if ($excludeId) {
            $query->where('IDUser', '!=', $excludeId);
        }

        return $query->count() > 0;
    }

    /**
     * Sanitize input data
     */
    protected function sanitizeData(array $data)
    {
        $sanitized = [];
        foreach ($data as $key => $value) {
            if ($key === 'Password' && empty($value)) {
                continue; // Skip empty password
            }
            $sanitized[$key] = Purify::clean($value);
        }
        return $sanitized;
    }
}
