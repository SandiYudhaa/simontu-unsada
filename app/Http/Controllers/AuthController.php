<?php

namespace App\Http\Controllers;

use App\Models\{Karyawan, Role, RoleUser, Satker, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Hash};

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'uname'    => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('uname', $credentials['uname'])->first();
        if ($user && $user->status !== 'Aktif' && Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['uname' => 'Akun belum aktif. Menunggu persetujuan Admin.'])->onlyInput('uname');
        }

        if (Auth::attempt(['uname' => $credentials['uname'], 'password' => $credentials['password'], 'status' => 'Aktif'])) {
            $request->session()->regenerate();
            $target = Auth::user()->isPelapor() ? 'pelapor.index' : 'dashboard';
            return redirect()->route($target)->with('success', 'Selamat datang, ' . Auth::user()->nama);
        }

        return back()->withErrors(['uname' => 'Username atau password salah.'])->onlyInput('uname');
    }

    public function showRegister()
    {
        $satkers = Satker::where('kode_satker', '!=', 'EKSTERNAL')->orderBy('nama_satker')->get();
        return view('auth.register', compact('satkers'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'tipe_akun' => 'required|in:Pelapor,Staff',
            'nama'      => 'required|string|max:120',
            'uname'     => 'required|string|max:60|alpha_dash|unique:users,uname',
            'email'     => 'required|email|unique:users,email',
            'instansi'  => 'required_if:tipe_akun,Pelapor|nullable|string|max:150',
            'jabatan'   => 'required_if:tipe_akun,Staff|nullable|string|max:150',
            'satker_id' => 'required_if:tipe_akun,Staff|nullable|exists:satkers,id',
            'password'  => 'required|string|min:6|confirmed',
        ]);

        $isPelapor = $data['tipe_akun'] === 'Pelapor';

        DB::transaction(function () use ($data, $isPelapor) {
            $user = User::create([
                'uname'    => $data['uname'],
                'password' => Hash::make($data['password']),
                'nama'     => $data['nama'],
                'email'    => $data['email'],
                'status'   => $isPelapor ? 'Aktif' : 'Nonaktif',
            ]);

            if (!$isPelapor) {
                Karyawan::create([
                    'user_id' => $user->id,
                    'nama'    => $data['nama'],
                    'jabatan' => $data['jabatan'] ?: 'Staf Unit Kerja',
                ]);
            }

            $role = Role::where('nama_role', $isPelapor ? 'Pelapor' : 'Staff')->first() ?? Role::first();
            $satkerId = $isPelapor
                ? (Satker::where('kode_satker', 'EKSTERNAL')->value('id') ?? Satker::value('id'))
                : $data['satker_id'];

            if ($role && $satkerId) {
                RoleUser::create([
                    'user_id'   => $user->id,
                    'role_id'   => $role->id,
                    'satker_id' => $satkerId,
                ]);
            }
        });

        $msg = $isPelapor
            ? 'Pendaftaran Pelapor berhasil. Silakan masuk menggunakan akun Anda.'
            : 'Pendaftaran berhasil. Akun menunggu aktivasi Admin.';

        return redirect()->route('login')->with('success', $msg);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'uname'    => 'required|string',
            'email'    => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::where('uname', $data['uname'])->where('email', $data['email'])->first();
        if (!$user) {
            return back()->withErrors(['uname' => 'Username dan email tidak ditemukan.'])->onlyInput('uname', 'email');
        }

        $user->update(['password' => Hash::make($data['password'])]);
        return redirect()->route('login')->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk.');
    }
}
