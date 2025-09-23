<?php

namespace App\Http\Controllers;

use App\Models\MstUser;
use App\Models\MstProvinsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;
use Stevebauman\Purify\Facades\Purify;

class ProfileController extends Controller
{
    private $user;

    public function __construct()
    {
        View::share('title', "Profil");
        $this->user = new MstUser();
    }

    public function index()
    {
        $user = session()->get('user');
        $x = [];

        if ($user) {
            $x['data'] = $this->user->getRow([
                'where' => [
                    'IDUser' => $user->IDUser
                ]
            ])['data'];
        }

        return view('profile.edit', $x);
    }

    public function update(Request $request)
    {
        $insertdata = request()->except(['_token']);
        DB::beginTransaction();
        try {
            $user = session()->get('user');
            $IDUser = $user->IDUser;

            if (isset($insertdata['NIP']) && $insertdata['NIP'] != $user->NIP) {
                $nipExists = MstUser::where('NIP', $insertdata['NIP'])
                    ->where('IsAktif', 1)
                    ->where('IDUser', '!=', $IDUser)
                    ->count();
                if ($nipExists > 0) {
                    return response()->json(['status' => false, 'message' => 'NIP sudah digunakan, silakan gunakan NIP lain'], 200);
                }
            }

            $pesan = 'mengubah profil';

            foreach ($insertdata as $key => $value) {
                if ($key !== 'Password') {
                    $insertdata[$key] = Purify::clean($value);
                }
            }

            if (empty($insertdata['Password'])) {
                unset($insertdata['Password']);
            } else {
                $insertdata['Password'] = Hash::make($insertdata['Password']);
            }

            $result = $this->user->updateData($insertdata, ['IDUser' => $IDUser]);

            if ($result !== false) {
                $updatedUser = MstUser::with('aksesLevel')->find($IDUser);
                session()->put('user', $updatedUser);

                DB::commit();
                return response()->json(['status' => true, 'message' => "Berhasil $pesan"], 200);
            } else {
                return response()->json(['status' => false, 'message' => "Mohon maaf gagal $pesan"], 200);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 200);
        }
    }
}
