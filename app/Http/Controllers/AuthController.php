<?php

namespace App\Http\Controllers;

use App\Models\{Karyawan, Role, RoleUser, Satker, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Hash, Log, Mail, RateLimiter};

class AuthController extends Controller
{
    private const OTP_EXPIRES_MINUTES       = 5;
    private const OTP_RESEND_SECONDS        = 180;
    private const OTP_MAX_ATTEMPTS          = 5;

    private const LOGIN_MAX_ATTEMPTS        = 3;
    private const LOGIN_LOCKOUT_SECONDS     = 60;

    private const FORGOT_MAX_ATTEMPTS       = 3;
    private const FORGOT_LOCKOUT_SECONDS    = 60;
    private const FORGOT_OTP_EXPIRES_MIN    = 5;
    private const FORGOT_OTP_RESEND_SECONDS = 60;

    private function loginThrottleKey(Request $request): string
    {
        return 'simontu-login:' . sha1((string) $request->ip());
    }

    private function forgotThrottleKey(Request $request): string
    {
        return 'simontu-forgot:' . sha1((string) $request->ip());
    }

    private function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return $email;
        }
        [$local, $domain] = $parts;
        $visible = mb_substr($local, 0, min(2, mb_strlen($local)));

        return $visible . str_repeat('*', max(3, mb_strlen($local) - mb_strlen($visible))) . '@' . $domain;
    }

    private function greetingByTime(): string
    {
        $hour = (int) now('Asia/Jakarta')->format('G');
        if ($hour >= 4 && $hour < 11) {
            return 'Selamat pagi';
        }
        if ($hour >= 11 && $hour < 15) {
            return 'Selamat siang';
        }
        if ($hour >= 15 && $hour < 18) {
            return 'Selamat sore';
        }

        return 'Selamat malam';
    }

    public function showLogin(Request $request)
    {
        $key = $this->loginThrottleKey($request);
        $lockoutSeconds = RateLimiter::tooManyAttempts($key, self::LOGIN_MAX_ATTEMPTS)
            ? max(0, (int) RateLimiter::availableIn($key))
            : 0;

        return view('auth.login', [
            'lockoutSeconds' => $lockoutSeconds,
        ]);
    }

    public function login(Request $request)
    {
        $key = $this->loginThrottleKey($request);

        if (RateLimiter::tooManyAttempts($key, self::LOGIN_MAX_ATTEMPTS)) {
            $seconds = max(1, (int) RateLimiter::availableIn($key));

            return back()
                ->with('lockout_seconds', $seconds)
                ->withErrors(['uname' => 'Terlalu banyak percobaan masuk gagal. Silakan tunggu hingga timer selesai.'])
                ->onlyInput('uname');
        }

        $credentials = $request->validate([
            'uname'    => 'required|string',
            'password' => 'required|string',
        ]);

        $uname = trim($credentials['uname']);
        $user  = User::where('uname', $uname)->first();

        if ($user && $user->status !== 'Aktif' && Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors(['uname' => 'Akun belum aktif. Menunggu persetujuan Admin.'])
                ->onlyInput('uname');
        }

        if (Auth::attempt(['uname' => $uname, 'password' => $credentials['password'], 'status' => 'Aktif'])) {
            RateLimiter::clear($key);
            $request->session()->regenerate();
            $request->session()->forget(['active_role_user_id', 'role_selected']);

            return redirect()->route('role.select');
        }

        RateLimiter::hit($key, self::LOGIN_LOCKOUT_SECONDS);

        if (RateLimiter::tooManyAttempts($key, self::LOGIN_MAX_ATTEMPTS)) {
            $seconds = max(1, (int) RateLimiter::availableIn($key));

            return back()
                ->with('lockout_seconds', $seconds)
                ->withErrors(['uname' => 'Percobaan masuk gagal 3 kali. Silakan tunggu 1 menit untuk mencoba lagi.'])
                ->onlyInput('uname');
        }

        $remaining = max(1, RateLimiter::remaining($key, self::LOGIN_MAX_ATTEMPTS));

        return back()
            ->withErrors(['uname' => "Username atau kata sandi salah. Sisa percobaan: {$remaining}."])
            ->onlyInput('uname');
    }

    public function showSelectRole(Request $request)
    {
        $user = Auth::user()->load(['roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker']);

        if ($request->boolean('ganti')) {
            $request->session()->forget('role_selected');
        } elseif ($request->session()->get('role_selected')) {
            return redirect()->route($user->isPelapor() ? 'pelapor.index' : 'dashboard');
        }
        $assignments = $user->roleUsers;

        if ($assignments->isEmpty() && $user->roleUser) {
            $assignments = collect([$user->roleUser]);
        }

        $roleOptions = $assignments->map(function ($ru) {
            $rawRole = $ru->role?->nama_role ?? 'Staff';
            $satkerKode = $ru->satker?->kode_satker;
            $satkerNama = $ru->satker?->nama_satker;

            if ($satkerKode && $satkerNama && strcasecmp($satkerKode, $satkerNama) !== 0) {
                $unitLabel = "{$satkerKode} — {$satkerNama}";
            } else {
                $unitLabel = $satkerNama ?: ($satkerKode ?: 'Unit belum diatur');
            }

            $isEksternal = $rawRole === 'Pelapor' || strtoupper((string) $satkerKode) === 'EKSTERNAL';

            $displayLabel = match ($rawRole) {
                'Admin'   => 'Administrator',
                'Kepala'  => 'Kepala Unit',
                'Staff'   => 'Staff Internal',
                'Pelapor' => 'Pelapor',
                default   => $rawRole,
            };

            $kategori = $isEksternal ? 'Eksternal' : 'Internal';
            $badgeClass = $isEksternal
                ? 'bg-amber-50 text-amber-700 border-amber-200'
                : 'bg-blue-50 text-blue-700 border-blue-200';

            return [
                'role_user_id' => $ru->id,
                'raw_role'     => $rawRole,
                'label'        => $displayLabel,
                'kategori'     => $kategori,
                'badge_class'  => $badgeClass,
                'unit'         => $unitLabel,
            ];
        })->values();

        if ($roleOptions->isEmpty()) {
            $roleOptions = collect([[
                'role_user_id' => 0,
                'raw_role'     => $user->role_name,
                'label'        => $user->isPelapor() ? 'Pelapor' : 'Staff Internal',
                'kategori'     => $user->isPelapor() ? 'Eksternal' : 'Internal',
                'badge_class'  => $user->isPelapor()
                    ? 'bg-amber-50 text-amber-700 border-amber-200'
                    : 'bg-blue-50 text-blue-700 border-blue-200',
                'unit'         => $user->satker_kode,
            ]]);
        }

        return view('auth.select-role', [
            'user'        => $user,
            'roleOptions' => $roleOptions,
        ]);
    }

    public function enterRole(Request $request)
    {
        $user = Auth::user()->load(['roleUsers.role', 'roleUser.role']);
        $roleUserId = (int) $request->input('role_user_id', 0);

        $selected = null;
        if ($roleUserId > 0) {
            $selected = $user->roleUsers->firstWhere('id', $roleUserId);
            if (!$selected) {
                return redirect()->route('role.select')
                    ->with('error', 'Role tidak valid untuk akun Anda.');
            }
            $request->session()->put('active_role_user_id', $selected->id);
        } elseif ($user->roleUser) {
            $selected = $user->roleUser;
            $request->session()->put('active_role_user_id', $selected->id);
        }

        $request->session()->put('role_selected', true);

        $roleName = $selected?->role?->nama_role ?? $user->role_name;
        $target   = $roleName === 'Pelapor' ? 'pelapor.index' : 'dashboard';
        $sapaan   = $this->greetingByTime();

        return redirect()
            ->route($target)
            ->with('success', "{$sapaan}, {$user->nama}.");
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
            $this->sendOtpEmail($data['email'], $data['nama'], $otp, 'register');
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email OTP saat registrasi', [
                'email' => $data['email'],
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['email' => 'Gagal mengirim email OTP. Silakan coba lagi atau hubungi Admin.'])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $now = now()->timestamp;

        $request->session()->put('pending_registration', [
            'tipe_akun'  => $data['tipe_akun'],
            'nama'       => trim($data['nama']),
            'uname'      => trim($data['uname']),
            'email'      => trim($data['email']),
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
            ->with('success', 'Kode OTP 6 digit telah dikirim ke ' . $data['email'] . '.');
    }

    public function showVerifyOtp(Request $request)
    {
        $pending = $request->session()->get('pending_registration');
        if (!$pending) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Sesi pendaftaran tidak ditemukan.']);
        }

        $now         = now()->timestamp;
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
                ->withErrors(['email' => 'Sesi pendaftaran telah berakhir.']);
        }

        if (now()->timestamp > $pending['expires_at']) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa.']);
        }

        if (($pending['attempts'] ?? 0) >= self::OTP_MAX_ATTEMPTS) {
            $request->session()->forget('pending_registration');
            return redirect()->route('register')
                ->withErrors(['email' => 'Batas percobaan OTP tercapai. Silakan daftar ulang.']);
        }

        if (!Hash::check($request->input('otp'), $pending['otp_hash'])) {
            $pending['attempts'] = ($pending['attempts'] ?? 0) + 1;
            $request->session()->put('pending_registration', $pending);
            $sisa = self::OTP_MAX_ATTEMPTS - $pending['attempts'];

            return back()->withErrors(['otp' => "Kode OTP tidak sesuai. Sisa percobaan: {$sisa}."]);
        }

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
                    'user_id'            => $user->id,
                    'nama'               => $pending['nama'],
                    'jabatan'            => $pending['jabatan'] ?: 'Staf Unit Kerja',
                    'status_kepegawaian' => 'Tetap',
                ]);
            }

            $role = Role::firstOrCreate([
                'nama_role' => $isPelapor ? 'Pelapor' : 'Staff',
            ]);

            if ($isPelapor) {
                $satkerId = Satker::firstOrCreate(
                    ['kode_satker' => 'EKSTERNAL'],
                    ['nama_satker' => 'Eksternal']
                )->id;
            } else {
                $satkerId = $pending['satker_id']
                    ?: Satker::where('kode_satker', '!=', 'EKSTERNAL')->value('id')
                    ?: Satker::firstOrCreate(
                        ['kode_satker' => 'UPT IJK'],
                        ['nama_satker' => 'UPT IJK']
                    )->id;
            }

            RoleUser::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'role_id'   => $role->id,
                    'satker_id' => $satkerId,
                ]
            );
        });

        $request->session()->forget('pending_registration');

        $msg = $isPelapor
            ? 'Verifikasi berhasil. Akun Pelapor sudah aktif.'
            : 'Verifikasi berhasil. Akun Staff menunggu aktivasi Admin.';

        return redirect()->route('login')->with('success', $msg);
    }

    public function resendOtp(Request $request)
    {
        $pending = $request->session()->get('pending_registration');
        if (!$pending) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Sesi pendaftaran berakhir.']);
        }

        $now = now()->timestamp;
        if ($now < $pending['resend_at']) {
            $sisa  = $pending['resend_at'] - $now;
            $menit = intdiv($sisa, 60);
            $detik = $sisa % 60;
            $label = $menit > 0 ? "{$menit} menit {$detik} detik" : "{$detik} detik";

            return back()->withErrors(['otp' => "Tunggu {$label} untuk mengirim ulang OTP."]);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        try {
            $this->sendOtpEmail($pending['email'], $pending['nama'], $otp, 'register');
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim ulang email OTP', [
                'email' => $pending['email'],
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['otp' => 'Gagal mengirim ulang email OTP. Silakan coba lagi.']);
        }

        $pending['otp_hash']   = Hash::make($otp);
        $pending['expires_at'] = $now + (self::OTP_EXPIRES_MINUTES * 60);
        $pending['resend_at']  = $now + self::OTP_RESEND_SECONDS;
        $pending['attempts']   = 0;
        $request->session()->put('pending_registration', $pending);

        return redirect()->route('otp.form')
            ->with('success', 'Kode OTP baru dikirim ke ' . $pending['email'] . '.');
    }

    private function sendOtpEmail(string $email, string $nama, string $otp, string $purpose = 'register'): void
    {
        if (config('mail.default') === 'log') {
            throw new \RuntimeException('SMTP mailer tidak aktif.');
        }

        $isReset      = $purpose === 'reset';
        $badge        = $isReset ? 'ATUR ULANG KATA SANDI' : 'VERIFIKASI AKUN BARU';
        $heading      = $isReset ? 'Kode Verifikasi Atur Ulang Kata Sandi' : 'Verifikasi Alamat Email Anda';
        $intro        = $isReset
            ? 'Kami menerima permintaan untuk mengatur ulang kata sandi akun SIMONTU UNSADA Anda. Masukkan kode OTP berikut untuk melanjutkan:'
            : 'Terima kasih telah mendaftar di SIMONTU UNSADA. Masukkan kode OTP berikut untuk menyelesaikan verifikasi email akun Anda:';
        $subject      = $isReset
            ? 'Kode OTP Atur Ulang Kata Sandi — SIMONTU UNSADA'
            : 'Kode OTP Verifikasi Email — SIMONTU UNSADA';
        $validMinutes = $isReset ? self::FORGOT_OTP_EXPIRES_MIN : self::OTP_EXPIRES_MINUTES;
        $waktuWib     = now('Asia/Jakarta')->format('d M Y, H:i') . ' WIB';
        $tahun        = now('Asia/Jakarta')->format('Y');
        $safeNama     = e($nama);

        $html = "<!DOCTYPE html>
<html lang='id'>
<head>
<meta charset='UTF-8'>
<meta name='viewport' content='width=device-width, initial-scale=1.0'>
<title>{$subject}</title>
</head>
<body style='margin:0;padding:0;background-color:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,\"Segoe UI\",Roboto,Helvetica,Arial,sans-serif;color:#1e293b;'>
<table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0' style='background-color:#f1f5f9;padding:32px 16px;'>
    <tr>
        <td align='center'>
            <table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0' style='max-width:520px;background-color:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;box-shadow:0 4px 16px rgba(15,23,42,0.06);'>
                <tr>
                    <td style='background:linear-gradient(135deg,#0f172a 0%,#1d4ed8 100%);background-color:#0f172a;padding:28px 32px;text-align:left;'>
                        <div style='display:inline-block;padding:4px 10px;border-radius:999px;background-color:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.22);color:#bfdbfe;font-size:10px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;margin-bottom:12px;'>
                            {$badge}
                        </div>
                        <div style='font-size:20px;font-weight:800;color:#ffffff;letter-spacing:-0.2px;line-height:1.3;'>
                            SIMONTU UNSADA
                        </div>
                        <div style='font-size:12px;color:#cbd5e1;margin-top:4px;'>
                            Sistem Monitoring Kinerja &amp; Manajemen Tugas &bull; Universitas Darma Persada
                        </div>
                    </td>
                </tr>
                <tr>
                    <td style='padding:32px;'>
                        <h1 style='margin:0 0 12px 0;font-size:18px;font-weight:700;color:#0f172a;line-height:1.4;'>
                            {$heading}
                        </h1>
                        <p style='margin:0 0 10px 0;font-size:14px;line-height:1.65;color:#334155;'>
                            Halo <strong style='color:#0f172a;'>{$safeNama}</strong>,
                        </p>
                        <p style='margin:0 0 24px 0;font-size:14px;line-height:1.65;color:#475569;'>
                            {$intro}
                        </p>
                        <table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0' style='margin:0 0 22px 0;'>
                            <tr>
                                <td align='center' style='background-color:#f8fafc;border:1.5px dashed #93c5fd;border-radius:14px;padding:22px 16px;'>
                                    <div style='font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#64748b;margin-bottom:8px;'>
                                        Kode OTP Anda
                                    </div>
                                    <div style='font-family:\"Courier New\",Courier,monospace;font-size:36px;font-weight:800;letter-spacing:10px;color:#1d4ed8;line-height:1.2;padding-left:10px;'>
                                        {$otp}
                                    </div>
                                    <div style='font-size:12px;color:#64748b;margin-top:10px;'>
                                        Berlaku selama <strong style='color:#0f172a;'>{$validMinutes} menit</strong> &bull; Diminta pada {$waktuWib}
                                    </div>
                                </td>
                            </tr>
                        </table>
                        <table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0' style='background-color:#fffbeb;border:1px solid #fde68a;border-radius:12px;'>
                            <tr>
                                <td style='padding:14px 16px;font-size:12px;line-height:1.6;color:#92400e;'>
                                    <strong>Demi keamanan akun Anda:</strong> jangan bagikan kode ini kepada siapa pun, termasuk pihak yang mengatasnamakan admin atau kampus. Abaikan email ini jika Anda tidak merasa melakukan permintaan ini.
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style='background-color:#f8fafc;border-top:1px solid #e2e8f0;padding:18px 32px;text-align:center;font-size:11px;color:#94a3b8;line-height:1.6;'>
                        Email ini dikirim otomatis oleh sistem <strong style='color:#64748b;'>SIMONTU UNSADA</strong>.<br>
                        &copy; {$tahun} Universitas Darma Persada &bull; Jakarta
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>";

        Mail::mailer('smtp')->html($html, function ($message) use ($email, $nama, $subject) {
            $message->to($email, $nama)
                    ->subject($subject);
        });
    }

    public function logout(Request $request)
    {
        $nama = Auth::user()?->nama;

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $msg = $nama
            ? "{$nama}. Anda telah keluar dari sistem."
            : 'Anda telah keluar dari sistem.';

        return redirect()->route('login')->with('success', $msg);
    }

    public function showForgot(Request $request)
    {
        $key = $this->forgotThrottleKey($request);
        $lockoutSeconds = RateLimiter::tooManyAttempts($key, self::FORGOT_MAX_ATTEMPTS)
            ? max(0, (int) RateLimiter::availableIn($key))
            : 0;

        $pending     = $request->session()->get('pending_password_reset');
        $now         = now()->timestamp;
        $resendWait  = $pending ? max(0, (int) ($pending['resend_at'] - $now)) : 0;
        $expiresWait = $pending ? max(0, (int) ($pending['expires_at'] - $now)) : 0;

        return view('auth.forgot', [
            'lockoutSeconds' => $lockoutSeconds,
            'hasOtpSession'  => (bool) $pending,
            'maskedEmail'    => $pending ? $this->maskEmail($pending['email']) : null,
            'pendingUname'   => $pending['uname'] ?? null,
            'resendWait'     => $resendWait,
            'expiresWait'    => $expiresWait,
        ]);
    }

    public function sendForgotOtp(Request $request)
    {
        $key = $this->forgotThrottleKey($request);

        if (RateLimiter::tooManyAttempts($key, self::FORGOT_MAX_ATTEMPTS)) {
            $seconds = max(1, (int) RateLimiter::availableIn($key));

            return back()
                ->with('lockout_seconds', $seconds)
                ->withErrors(['uname' => 'Terlalu banyak percobaan gagal. Silakan tunggu hingga timer selesai.'])
                ->onlyInput('uname', 'email');
        }

        $data = $request->validate([
            'uname' => 'required|string',
            'email' => 'required|email',
        ]);

        $user = User::where('uname', trim($data['uname']))
            ->where('email', trim($data['email']))
            ->first();

        if (!$user) {
            RateLimiter::hit($key, self::FORGOT_LOCKOUT_SECONDS);

            if (RateLimiter::tooManyAttempts($key, self::FORGOT_MAX_ATTEMPTS)) {
                $seconds = max(1, (int) RateLimiter::availableIn($key));

                return back()
                    ->with('lockout_seconds', $seconds)
                    ->withErrors(['uname' => 'Verifikasi akun gagal 3 kali. Silakan tunggu 1 menit untuk mencoba lagi.'])
                    ->onlyInput('uname', 'email');
            }

            $remaining = max(1, RateLimiter::remaining($key, self::FORGOT_MAX_ATTEMPTS));

            return back()
                ->withErrors(['uname' => "Username dan email tidak sesuai. Sisa percobaan: {$remaining}"])
                ->onlyInput('uname', 'email');
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        try {
            $this->sendOtpEmail($user->email, $user->nama, $otp, 'reset');
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email OTP reset sandi', [
                'email' => $user->email,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['email' => 'Gagal mengirim email OTP. Silakan coba lagi atau hubungi Admin.'])
                ->onlyInput('uname', 'email');
        }

        RateLimiter::clear($key);
        $now = now()->timestamp;

        $request->session()->put('pending_password_reset', [
            'user_id'    => $user->id,
            'uname'      => $user->uname,
            'nama'       => $user->nama,
            'email'      => $user->email,
            'otp_hash'   => Hash::make($otp),
            'expires_at' => $now + (self::FORGOT_OTP_EXPIRES_MIN * 60),
            'resend_at'  => $now + self::FORGOT_OTP_RESEND_SECONDS,
        ]);

        return redirect()->route('password.request')
            ->with('success', 'Kode OTP 6 digit telah dikirim ke ' . $this->maskEmail($user->email) . '.');
    }

    public function resendForgotOtp(Request $request)
    {
        $pending = $request->session()->get('pending_password_reset');
        if (!$pending) {
            return redirect()->route('password.request')
                ->withErrors(['uname' => 'Sesi atur ulang kata sandi tidak ditemukan.']);
        }

        $now = now()->timestamp;
        if ($now < $pending['resend_at']) {
            $sisa = max(1, (int) ($pending['resend_at'] - $now));

            return back()->withErrors(['otp' => "Tunggu {$sisa} detik untuk mengirim ulang kode OTP."]);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        try {
            $this->sendOtpEmail($pending['email'], $pending['nama'], $otp, 'reset');
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim ulang email OTP reset sandi', [
                'email' => $pending['email'],
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['otp' => 'Gagal mengirim ulang email OTP. Silakan coba lagi.']);
        }

        $pending['otp_hash']   = Hash::make($otp);
        $pending['expires_at'] = $now + (self::FORGOT_OTP_EXPIRES_MIN * 60);
        $pending['resend_at']  = $now + self::FORGOT_OTP_RESEND_SECONDS;
        $request->session()->put('pending_password_reset', $pending);

        return redirect()->route('password.request')
            ->with('success', 'Kode OTP baru telah dikirim ke ' . $this->maskEmail($pending['email']) . '.');
    }

    public function cancelForgotOtp(Request $request)
    {
        $request->session()->forget('pending_password_reset');

        return redirect()->route('password.request');
    }

    public function resetPassword(Request $request)
    {
        $key = $this->forgotThrottleKey($request);

        if (RateLimiter::tooManyAttempts($key, self::FORGOT_MAX_ATTEMPTS)) {
            $seconds = max(1, (int) RateLimiter::availableIn($key));

            return back()
                ->with('lockout_seconds', $seconds)
                ->withErrors(['otp' => 'Terlalu banyak percobaan gagal. Silakan tunggu hingga timer selesai.']);
        }

        $pending = $request->session()->get('pending_password_reset');
        if (!$pending) {
            return redirect()->route('password.request')
                ->withErrors(['uname' => 'Sesi OTP telah berakhir. Silakan kirim ulang kode OTP.']);
        }

        $data = $request->validate([
            'otp'      => 'required|digits:6',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits'   => 'Kode OTP harus terdiri dari 6 angka.',
        ]);

        if (now()->timestamp > $pending['expires_at']) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode OTP.']);
        }

        if (!Hash::check($data['otp'], $pending['otp_hash'])) {
            RateLimiter::hit($key, self::FORGOT_LOCKOUT_SECONDS);

            if (RateLimiter::tooManyAttempts($key, self::FORGOT_MAX_ATTEMPTS)) {
                $seconds = max(1, (int) RateLimiter::availableIn($key));

                return back()
                    ->with('lockout_seconds', $seconds)
                    ->withErrors(['otp' => 'Kode OTP salah 3 kali. Silakan tunggu 1 menit untuk mencoba lagi.']);
            }

            $remaining = max(1, RateLimiter::remaining($key, self::FORGOT_MAX_ATTEMPTS));

            return back()->withErrors(['otp' => "Kode OTP tidak sesuai. Sisa percobaan: {$remaining}."]);
        }

        $user = User::find($pending['user_id']);
        if (!$user) {
            $request->session()->forget('pending_password_reset');

            return redirect()->route('password.request')
                ->withErrors(['uname' => 'Akun tidak ditemukan.']);
        }

        $user->update(['password' => Hash::make($data['password'])]);
        $request->session()->forget('pending_password_reset');
        RateLimiter::clear($key);

        return redirect()->route('login')
            ->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru.');
    }
}