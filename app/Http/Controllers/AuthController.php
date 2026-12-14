<?php

namespace App\Http\Controllers;

use App\Models\{Karyawan, Role, RoleUser, Satker, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Hash, Log, Mail};

class AuthController extends Controller
{
    private const OTP_EXPIRES_MINUTES = 5;
    private const OTP_RESEND_SECONDS  = 180; // Jeda kirim ulang 3 menit (180 detik)
    private const OTP_MAX_ATTEMPTS    = 5;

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

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        try {
            $this->sendOtpEmail($data['email'], $data['nama'], $otp);
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email OTP saat registrasi', [
                'email' => $data['email'],
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['email' => 'Gagal mengirim email OTP: ' . $e->getMessage()])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $now = now()->timestamp;

        // Simpan data sementara di session (password & OTP sudah di-hash)
        $request->session()->put('pending_registration', [
            'tipe_akun'  => $data['tipe_akun'],
            'nama'       => $data['nama'],
            'uname'      => $data['uname'],
            'email'      => $data['email'],
            'instansi'   => $data['instansi'] ?? null,
            'jabatan'    => $data['jabatan'] ?? null,
            'satker_id'  => $data['satker_id'] ?? null,
            'password'   => Hash::make($data['password']),
            'otp_hash'   => Hash::make($otp),
            'expires_at' => $now + (self::OTP_EXPIRES_MINUTES * 60),
            'resend_at'  => $now + self::OTP_RESEND_SECONDS,
            'attempts'   => 0,
        ]);

        return redirect()->route('otp.form')
            ->with('success', 'Kode OTP 6 digit telah dikirim ke ' . $data['email'] . '. Berlaku selama 5 menit.');
    }

    public function showVerifyOtp(Request $request)
    {
        $pending = $request->session()->get('pending_registration');
        if (!$pending) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Sesi pendaftaran tidak ditemukan. Silakan daftar ulang.']);
        }

        $now = now()->timestamp;
        $resendWait  = max(0, (int) ($pending['resend_at'] - $now));
        $expiresWait = max(0, (int) ($pending['expires_at'] - $now));

        return view('auth.verify-otp', [
            'email'       => $pending['email'],
            'resendAt'    => $pending['resend_at'],
            'resendWait'  => $resendWait,
            'expiresWait' => $expiresWait,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits'   => 'Kode OTP harus terdiri dari 6 angka.',
        ]);

        $pending = $request->session()->get('pending_registration');
        if (!$pending) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Sesi pendaftaran telah berakhir. Silakan daftar ulang.']);
        }

        if (now()->timestamp > $pending['expires_at']) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode OTP baru.']);
        }

        if (($pending['attempts'] ?? 0) >= self::OTP_MAX_ATTEMPTS) {
            $request->session()->forget('pending_registration');
            return redirect()->route('register')
                ->withErrors(['email' => 'Terlalu banyak percobaan OTP gagal. Silakan daftar ulang.']);
        }

        if (!Hash::check($request->input('otp'), $pending['otp_hash'])) {
            $pending['attempts'] = ($pending['attempts'] ?? 0) + 1;
            $request->session()->put('pending_registration', $pending);
            $sisa = self::OTP_MAX_ATTEMPTS - $pending['attempts'];

            return back()->withErrors(['otp' => "Kode OTP tidak sesuai. Sisa percobaan: {$sisa} kali."]);
        }

        // Cek ulang keunikan username/email sebelum menyimpan
        if (User::where('uname', $pending['uname'])->orWhere('email', $pending['email'])->exists()) {
            $request->session()->forget('pending_registration');
            return redirect()->route('register')
                ->withErrors(['uname' => 'Username atau email sudah terdaftar.']);
        }

        $isPelapor = $pending['tipe_akun'] === 'Pelapor';

        DB::transaction(function () use ($pending, $isPelapor) {
            $user = User::create([
                'uname'    => $pending['uname'],
                'password' => $pending['password'],
                'nama'     => $pending['nama'],
                'email'    => $pending['email'],
                'status'   => $isPelapor ? 'Aktif' : 'Nonaktif',
            ]);

            if (!$isPelapor) {
                Karyawan::create([
                    'user_id' => $user->id,
                    'nama'    => $pending['nama'],
                    'jabatan' => $pending['jabatan'] ?: 'Staf Unit Kerja',
                ]);
            }

            $role = Role::where('nama_role', $isPelapor ? 'Pelapor' : 'Staff')->first() ?? Role::first();
            $satkerId = $isPelapor
                ? (Satker::where('kode_satker', 'EKSTERNAL')->value('id') ?? Satker::value('id'))
                : $pending['satker_id'];

            if ($role && $satkerId) {
                RoleUser::create([
                    'user_id'   => $user->id,
                    'role_id'   => $role->id,
                    'satker_id' => $satkerId,
                ]);
            }
        });

        $request->session()->forget('pending_registration');

        $msg = $isPelapor
            ? 'Verifikasi email berhasil! Akun Pelapor Anda sudah aktif, silakan masuk.'
            : 'Verifikasi email berhasil! Akun Staff Anda kini menunggu aktivasi Admin.';

        return redirect()->route('login')->with('success', $msg);
    }

    public function resendOtp(Request $request)
    {
        $pending = $request->session()->get('pending_registration');
        if (!$pending) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Sesi pendaftaran berakhir. Silakan daftar ulang.']);
        }

        $now = now()->timestamp;
        if ($now < $pending['resend_at']) {
            $sisa  = $pending['resend_at'] - $now;
            $menit = intdiv($sisa, 60);
            $detik = $sisa % 60;
            $label = $menit > 0 ? "{$menit} menit {$detik} detik" : "{$detik} detik";

            return back()->withErrors(['otp' => "Tunggu {$label} sebelum mengirim ulang kode OTP."]);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        try {
            $this->sendOtpEmail($pending['email'], $pending['nama'], $otp);
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim ulang email OTP', [
                'email' => $pending['email'],
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['otp' => 'Gagal mengirim ulang email OTP: ' . $e->getMessage()]);
        }

        $pending['otp_hash']   = Hash::make($otp);
        $pending['expires_at'] = $now + (self::OTP_EXPIRES_MINUTES * 60);
        $pending['resend_at']  = $now + self::OTP_RESEND_SECONDS;
        $pending['attempts']   = 0;
        $request->session()->put('pending_registration', $pending);

        return redirect()->route('otp.form')
            ->with('success', 'Kode OTP baru telah dikirim ke ' . $pending['email'] . '.');
    }

    private function sendOtpEmail(string $email, string $nama, string $otp): void
    {
        // Cegah pengiriman diam-diam ke log ketika seharusnya mengirim email sungguhan via SMTP
        if (config('mail.default') === 'log') {
            throw new \RuntimeException(
                'MAIL_MAILER masih terbaca sebagai "log". Jalankan "php artisan optimize:clear" lalu restart "php artisan serve".'
            );
        }

        $html = "
            <div style='font-family: Arial, sans-serif; max-width: 480px; margin: auto; padding: 24px; border: 1px solid #e5e7eb; border-radius: 12px; background: #ffffff;'>
                <h2 style='color: #0f172a; margin-top: 0;'>Verifikasi Email SIMONTU UNSADA</h2>
                <p style='color: #334155;'>Halo <strong>" . e($nama) . "</strong>,</p>
                <p style='color: #334155;'>Gunakan kode OTP berikut untuk menyelesaikan pendaftaran akun Anda:</p>
                <div style='font-size: 32px; font-weight: bold; letter-spacing: 8px; text-align: center; padding: 16px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; color: #1d4ed8; margin: 20px 0;'>
                    {$otp}
                </div>
                <p style='color: #64748b; font-size: 13px;'>Kode ini berlaku selama <strong>5 menit</strong>. Jangan bagikan kode ini kepada siapa pun.</p>
            </div>
        ";

        Mail::mailer('smtp')->html($html, function ($message) use ($email, $nama) {
            $message->to($email, $nama)
                    ->subject('Kode OTP Pendaftaran Akun — SIMONTU UNSADA');
        });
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