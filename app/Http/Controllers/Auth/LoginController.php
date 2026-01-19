<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\SendMail;
use App\Models\AksesLevel;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Stevebauman\Purify\Facades\Purify;

class LoginController extends Controller
{
    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    private $akses;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->akses = new AksesLevel;
    }

    public function index()
    {
        $x = [];

        return view('auth.login', $x);
    }

    public function proses_login(Request $request)
    {
        $request->validate([
            'UserName' => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ]);

        $credentials = [
            'UserName' => Purify::clean($request->input('UserName')),
            'password' => $request->input('password'),
        ];
        $user = User::with('aksesLevel')->where('UserName', $credentials['UserName'])->first();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan.',
            ]);
        }

        if (! Hash::check($credentials['password'], $user->Password, [])) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan.',
            ]);
        }

        if ($user->IsAktif == 0) {
            return response()->json([
                'success' => false,
                'message' => 'Akun yang kamu gunakan sudah Tidak Aktif !',
            ]);
        }

        $allAksesLevel = $this->akses->get_server_fitur();
        $akseslevel = $this->akses->get_fitur($user->KodeLevel);
        session()->put('user', $user);
        session()->put('akses_user', $akseslevel);
        Cache::forever('all_akses', $allAksesLevel);

        if (Auth::attempt($credentials)) {
            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'redirect' => route('home'),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Login details are not valid',
        ]);
    }

    protected function authenticated()
    {
        cache()->flush();
        if (Auth::User()->IsAktif == 0) {
            Auth::logout();
            Session::flash('error', 'Akun yang kamu gunakan sudah Tidak Aktif !');

            return redirect('login');
        }
    }

    public function username()
    {
        return 'Username';
    }

    public function logout(Request $request)
    {
        if (Auth::guard()->check()) {
            Auth::guard()->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Cache::forget('all_akses');

        return redirect('/');
    }

    public function lupa_password()
    {
        return view('auth.lupa-password');
    }

    public function proses_lupa_password(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        // Sanitasi input setelah validasi
        $email = Purify::clean($request->input('email'));

        $user = User::where([
            ['Email', $email],
            ['IsAktif', 1],
        ])->first();

        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'Email tidak ditemukan dalam sistem',
            ]);
        }

        try {
            $tanggal = md5(date('Y-m-d'));
            $id = $user->IDUser;
            $url = url('reset').'/'.my_encrypt($id).'/'.$tanggal;

            $details = [
                'nama' => $user->NamaLengkap,
                'url' => $url,
            ];

            Mail::to($user->Email)->send(new SendMail($details));

            return response()->json([
                'status' => true,
                'message' => 'Link reset password telah dikirim ke email Anda. Silakan periksa kotak masuk atau folder spam.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat mengirim email. Silakan coba lagi.'.$e->getMessage(),
            ]);
        }
    }

    public function reset($id, $tanggal)
    {
        if (empty($id) || empty($tanggal)) {
            abort(404);
        }

        $id = Purify::clean($id);
        $tanggal = Purify::clean($tanggal);

        if (! preg_match('/^[a-f0-9]{32}$/', $tanggal)) {
            abort(404);
        }

        if (! preg_match('/^[A-Za-z0-9+\/]+=*$/', $id)) {
            abort(404);
        }

        try {
            $decryptedId = my_decrypt($id);
            if (empty($decryptedId)) {
                abort(404);
            }
        } catch (\Exception $e) {
            abort(404);
        }

        $x = [];
        $token = $tanggal == md5(date('Y-m-d')) ? 'berlaku' : 'expired';
        $x['token'] = $token;
        $x['user'] = $id;

        return view('auth.reset-pass', $x);
    }

    public function proses_reset(Request $request)
    {
        $request->validate([
            'user' => 'required|string',
            'newpassword' => 'required|min:6|max:50',
            'confirmpassword' => 'required|same:newpassword',
        ]);

        try {
            // Sanitasi input setelah validasi
            $userEncrypted = Purify::clean($request->input('user'));
            $user = my_decrypt($userEncrypted);
            $pass = $request->input('newpassword'); // Password tidak perlu di-purify karena akan di-hash
            $pass_baru = Hash::make($pass);

            $result = User::where([
                ['IDUser', $user],
                ['IsAktif', 1],
            ])->update(['Password' => $pass_baru]);

            if ($result) {
                return response()->json([
                    'status' => true,
                    'msg' => 'Password berhasil direset. Silakan login dengan password baru Anda.',
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'msg' => 'Gagal mereset password. User tidak ditemukan atau tidak aktif.',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'msg' => 'Terjadi kesalahan saat mereset password. Silakan coba lagi.',
            ]);
        }
    }
}
