<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, Karyawan, Role, RoleUser, Satker, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Hash, Log, Mail, RateLimiter};

// Controller autentikasi untuk menangani proses masuk (login), pemilihan role aktif, pendaftaran akun dengan verifikasi OTP email, pengaturan ulang kata sandi, pengecekan sesi aktif, dan keluar (logout).
class AuthController extends Controller
{
    private const OTP_EXPIRES_MINUTES       = 10;
    private const OTP_RESEND_SECONDS        = 60;
    private const OTP_MAX_ATTEMPTS          = 5;

    private const LOGIN_MAX_ATTEMPTS        = 3;
    private const LOGIN_LOCKOUT_SECONDS     = 60;
    private const IP_MAX_ATTEMPTS           = 100;

    private const FORGOT_MAX_ATTEMPTS       = 3;
    private const FORGOT_LOCKOUT_SECONDS    = 60;
    private const FORGOT_OTP_EXPIRES_MIN    = 10;
    private const FORGOT_OTP_RESEND_SECONDS = 60;

    // Membentuk kunci pembatasan percobaan (rate limiter) untuk metode loginThrottleKey
    private function loginThrottleKey(Request $request, string $uname): string
    {
        return 'simontu-login:' . sha1(mb_strtolower(trim($uname)) . '|' . (string) $request->ip());
    }

    // Membentuk kunci pembatasan percobaan (rate limiter) untuk metode loginIpThrottleKey
    private function loginIpThrottleKey(Request $request): string
    {
        return 'simontu-login-ip:' . sha1((string) $request->ip());
    }

    // Membentuk kunci pembatasan percobaan (rate limiter) untuk metode forgotThrottleKey
    private function forgotThrottleKey(Request $request, string $identifier): string
    {
        return 'simontu-forgot:' . sha1(mb_strtolower(trim($identifier)) . '|' . (string) $request->ip());
    }

    // Membentuk kunci pembatasan percobaan (rate limiter) untuk metode forgotIpThrottleKey
    private function forgotIpThrottleKey(Request $request): string
    {
        return 'simontu-forgot-ip:' . sha1((string) $request->ip());
    }

    // Menyamarkan sebagian karakter alamat email demi menjaga privasi pengguna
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

    // Menentukan kalimat sapaan otomatis berdasarkan waktu WIB saat ini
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

    // Menampilkan halaman masuk beserta sisa waktu kunci percobaan jika ada
    public function showLogin(Request $request)
    {
        $lockoutSeconds = (int) $request->session()->get('lockout_seconds', 0);
        $lockedUname    = (string) $request->session()->get('lockout_uname', $request->session()->get('login_lockout_uname', ''));

        if ($lockedUname !== '') {
            $key = $this->loginThrottleKey($request, $lockedUname);
            if (RateLimiter::tooManyAttempts($key, self::LOGIN_MAX_ATTEMPTS)) {
                $lockoutSeconds = max($lockoutSeconds, max(1, (int) RateLimiter::availableIn($key)));
            } elseif ($lockoutSeconds <= 0) {
                $request->session()->forget('login_lockout_uname');
                $lockedUname = '';
            }
        }

        return view('auth.login', [
            'lockoutSeconds' => $lockoutSeconds,
            'lockedUname'    => $lockedUname,
        ]);
    }

    // Memvalidasi kredensial pengguna, mencatat sesi aktif, serta menerapkan batas percobaan masuk
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'uname'    => 'required|string',
            'password' => 'required|string',
        ]);

        $uname = trim($credentials['uname']);
        $key   = $this->loginThrottleKey($request, $uname);
        $ipKey = $this->loginIpThrottleKey($request);

        if (RateLimiter::tooManyAttempts($key, self::LOGIN_MAX_ATTEMPTS)) {
            $seconds = max(1, (int) RateLimiter::availableIn($key));
            $request->session()->put('login_lockout_uname', $uname);

            ActivityLog::record(
                'Gagal Login',
                'Autentikasi',
                "Percobaan masuk gagal 3 kali berturut-turut untuk username '{$uname}' (akun dikunci sementara 1 menit).",
                $uname,
                null
            );

            return back()
                ->with('lockout_seconds', $seconds)
                ->with('lockout_uname', $uname)
                ->withErrors(['uname' => 'Terlalu banyak percobaan masuk gagal untuk akun ini. Silakan tunggu 1 menit.'])
                ->onlyInput('uname');
        }

        if (RateLimiter::tooManyAttempts($ipKey, self::IP_MAX_ATTEMPTS)) {
            $seconds = max(1, (int) RateLimiter::availableIn($ipKey));

            return back()
                ->with('lockout_seconds', $seconds)
                ->with('lockout_uname', $uname)
                ->withErrors(['uname' => 'Terlalu banyak permintaan masuk dari jaringan ini. Silakan tunggu 1 menit.'])
                ->onlyInput('uname');
        }

        // Pencocokan username secara case-sensitive (membedakan huruf besar dan kecil) untuk semua akun
        $user = User::where('uname', $uname)
            ->get()
            ->first(fn ($candidate) => (string) $candidate->uname === $uname);

        if ($user && $user->status !== 'Aktif' && Hash::check($credentials['password'], $user->password)) {
            ActivityLog::record('Gagal Login', 'Autentikasi', "Percobaan masuk ditolak karena akun {$user->nama} ({$uname}) belum aktif.", $uname, $user);

            return back()
                ->withErrors(['uname' => 'Akun belum aktif. Menunggu persetujuan Admin.'])
                ->onlyInput('uname');
        }

        if ($user && $user->status === 'Aktif' && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user);
            RateLimiter::clear($key);
            RateLimiter::clear($ipKey);
            $request->session()->regenerate();
            $request->session()->forget(['active_role_user_id', 'role_selected', 'login_lockout_uname']);

            $loggedInUser = Auth::user();
            if ($loggedInUser) {
                $loggedInUser->forceFill([
                    'active_session_id' => $request->session()->getId(),
                    'last_login_at'     => now('Asia/Jakarta'),
                    'last_login_ip'     => $request->ip(),
                ])->save();
            }

            ActivityLog::record('Login', 'Autentikasi', "Pengguna {$loggedInUser->nama} berhasil masuk ke portal SIMONTU.", $loggedInUser->uname, $loggedInUser);

            return redirect()->route('role.select');
        }

        RateLimiter::hit($key, self::LOGIN_LOCKOUT_SECONDS);
        RateLimiter::hit($ipKey, self::LOGIN_LOCKOUT_SECONDS);

        if (RateLimiter::tooManyAttempts($key, self::LOGIN_MAX_ATTEMPTS)) {
            $seconds = max(1, (int) RateLimiter::availableIn($key));
            $request->session()->put('login_lockout_uname', $uname);

            return back()
                ->with('lockout_seconds', $seconds)
                ->with('lockout_uname', $uname)
                ->withErrors(['uname' => 'Percobaan masuk gagal 3 kali. Silakan tunggu 1 menit untuk mencoba lagi.'])
                ->onlyInput('uname');
        }

        $remaining = max(1, RateLimiter::remaining($key, self::LOGIN_MAX_ATTEMPTS));

        ActivityLog::record(
            'Gagal Login',
            'Autentikasi',
            $user
                ? "Percobaan masuk gagal (kata sandi salah) untuk akun {$user->nama} ({$uname}). Sisa percobaan: {$remaining}."
                : "Percobaan masuk gagal menggunakan username tidak terdaftar: '{$uname}'.",
            $uname,
            $user
        );

        return back()
            ->withErrors(['uname' => "Username atau kata sandi tidak sesuai. Sisa percobaan masuk: {$remaining} kali."])
            ->onlyInput('uname');
    }

    // Menampilkan halaman pemilihan role aktif sesuai penugasan akun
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

            $unitLabel = $satkerNama ?: ($satkerKode ?: 'Unit belum diatur');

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
                'unit'         => $user->satker_name,
            ]]);
        }

        return view('auth.select-role', [
            'user'        => $user,
            'roleOptions' => $roleOptions,
        ]);
    }

    // Menyimpan role terpilih ke dalam sesi dan mengarahkan pengguna ke halaman utama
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

        ActivityLog::record('Ganti Role', 'Autentikasi', "Memilih dan masuk menggunakan role aktif: {$roleName}.", $roleName, $user);

        return redirect()
            ->route($target)
            ->with('success', "{$sapaan}, {$user->nama}. Selamat beraktivitas.");
    }

    // Menampilkan formulir pendaftaran akun baru beserta daftar unit kerja
    public function showRegister()
    {
        $satkers = Satker::where('kode_satker', '!=', 'EKSTERNAL')->orderBy('nama_satker')->get();
        return view('auth.register', compact('satkers'));
    }

    // Memvalidasi data pendaftaran, mengirim kode OTP ke email, dan menyimpannya sementara di sesi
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

        ActivityLog::record(
            'Daftar Akun',
            'Autentikasi',
            "Pengajuan pendaftaran akun baru ({$data['tipe_akun']}) atas nama " . trim($data['nama']) . " (" . trim($data['uname']) . "). Menunggu verifikasi OTP.",
            trim($data['uname'])
        );

        return redirect()->route('otp.form')
            ->with('success', 'Kode OTP 6 digit telah dikirim ke ' . $data['email'] . '.');
    }

    // Menampilkan halaman verifikasi kode OTP pendaftaran beserta hitung mundur masa berlaku
    public function showVerifyOtp(Request $request)
    {
        $pending = $request->session()->get('pending_registration');
        if (!$pending) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Sesi pendaftaran tidak ditemukan. Silakan isi formulir pendaftaran terlebih dahulu.']);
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

    // Memverifikasi kode OTP pendaftaran lalu membuat akun pengguna, karyawan, dan role secara transaksional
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

        $now = now()->timestamp;

        if (empty($pending['otp_hash']) || ($pending['attempts'] ?? 0) >= self::OTP_MAX_ATTEMPTS) {
            return back()->withErrors(['otp' => 'Kode OTP sebelumnya tidak berlaku. Silakan klik Kirim Ulang Kode OTP setelah jeda 1 menit.']);
        }

        if ($now > $pending['expires_at']) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode OTP baru.']);
        }

        if (!Hash::check($request->input('otp'), $pending['otp_hash'])) {
            $pending['attempts'] = ($pending['attempts'] ?? 0) + 1;
            $sisa = self::OTP_MAX_ATTEMPTS - $pending['attempts'];

            if ($sisa <= 0) {
                $pending['otp_hash']   = null;
                $pending['expires_at'] = $now;
                $pending['resend_at']  = max((int) ($pending['resend_at'] ?? 0), $now + self::OTP_RESEND_SECONDS);
                $request->session()->put('pending_registration', $pending);

                return back()->withErrors(['otp' => 'Batas percobaan OTP tercapai. Silakan minta kode OTP baru dalam 1 menit.']);
            }

            $request->session()->put('pending_registration', $pending);

            return back()->withErrors(['otp' => "Kode OTP tidak sesuai. Sisa percobaan: {$sisa} kali."]);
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

            RoleUser::firstOrCreate([
                'user_id'   => $user->id,
                'role_id'   => $role->id,
                'satker_id' => $satkerId,
            ]);
        });

        $request->session()->forget('pending_registration');

        $msg = $isPelapor
            ? 'Verifikasi berhasil. Akun Pelapor sudah aktif.'
            : 'Verifikasi berhasil. Akun Staff menunggu aktivasi Admin.';

        $newUser = User::where('uname', $pending['uname'])->first();
        ActivityLog::record(
            'Daftar Akun',
            'Autentikasi',
            "Pendaftaran akun baru {$pending['nama']} ({$pending['uname']}) selesai diverifikasi OTP. {$msg}",
            $pending['uname'],
            $newUser
        );

        return redirect()->route('login')->with('success', $msg);
    }

    // Mengirim ulang kode OTP baru untuk sesi pendaftaran setelah jeda waktu terpenuhi
    public function resendOtp(Request $request)
    {
        $pending = $request->session()->get('pending_registration');
        if (!$pending) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Sesi pendaftaran telah berakhir. Silakan ulangi proses pendaftaran.']);
        }

        $now = now()->timestamp;
        if ($now < $pending['resend_at']) {
            $sisa  = max(1, (int) ($pending['resend_at'] - $now));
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
            ->with('success', 'Kode OTP baru telah dikirim ke ' . $pending['email'] . '.');
    }

    // Menyusun dan mengirim email HTML serta teks polos berisi kode OTP 6 digit via SMTP
    private function sendOtpEmail(string $email, string $nama, string $otp, string $purpose = 'register'): void
    {
        if (config('mail.default') === 'log') {
            throw new \RuntimeException('SMTP mailer tidak aktif.');
        }

        $isReset      = $purpose === 'reset';
        $badge        = $isReset ? 'ATUR ULANG KATA SANDI' : 'VERIFIKASI PENDAFTARAN';
        $badgeBg      = $isReset ? 'rgba(251,191,36,0.18)' : 'rgba(52,211,153,0.18)';
        $badgeBorder  = $isReset ? 'rgba(251,191,36,0.40)' : 'rgba(52,211,153,0.40)';
        $badgeColor   = $isReset ? '#fde68a' : '#a7f3d0';
        $heading      = $isReset ? 'Atur Ulang Kata Sandi' : 'Verifikasi Email Akun';
        $keperluan    = $isReset ? 'Atur Ulang Kata Sandi' : 'Pendaftaran Akun';
        $safeNama     = e($nama);
        $intro        = $isReset
            ? "Halo <strong style='color:#0f172a;'>{$safeNama}</strong>, masukkan kode OTP di bawah ini untuk mengatur ulang kata sandi akun SIMONTU Anda."
            : "Halo <strong style='color:#0f172a;'>{$safeNama}</strong>, masukkan kode OTP di bawah ini untuk menyelesaikan pendaftaran akun SIMONTU Anda.";
        $subject      = $isReset
            ? 'Kode OTP Atur Ulang Kata Sandi — SIMONTU UNSADA'
            : 'Kode OTP Verifikasi Pendaftaran — SIMONTU UNSADA';
        $validMinutes = $isReset ? self::FORGOT_OTP_EXPIRES_MIN : self::OTP_EXPIRES_MINUTES;

        $bulanIndo    = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $nowWib       = now('Asia/Jakarta');
        $expWib       = $nowWib->copy()->addMinutes($validMinutes);
        $waktuWib     = $nowWib->format('d') . ' ' . $bulanIndo[(int) $nowWib->month] . ' ' . $nowWib->format('Y, H:i') . ' WIB';
        $berlakuWib   = $expWib->format('H:i') . ' WIB';
        $tahun        = $nowWib->format('Y');
        $baseUrl      = rtrim((string) config('app.url', 'https://dev.simantu.unsada.ac.id'), '/');
        $logoUrl      = $baseUrl . '/images/logo-unsada.png?v=2';
        $campusBgUrl  = $baseUrl . '/images/unsada.png';
        $preheader    = "Kode OTP SIMONTU UNSADA Anda: {$otp} (berlaku {$validMinutes} menit hingga {$berlakuWib}).";
        $plainIntro   = $isReset
            ? "Halo {$nama}, masukkan kode OTP berikut untuk mengatur ulang kata sandi akun SIMONTU Anda:"
            : "Halo {$nama}, masukkan kode OTP berikut untuk menyelesaikan pendaftaran akun SIMONTU Anda:";
        $plainText    = "SIMONTU UNSADA - Universitas Darma Persada\n\n"
            . "{$heading}\n"
            . "{$plainIntro}\n\n"
            . "Kode OTP: {$otp}\n"
            . "Berlaku {$validMinutes} menit hingga {$berlakuWib}\n"
            . "Keperluan: {$keperluan}\n"
            . "Waktu: {$waktuWib}\n\n"
            . "Jangan bagikan kode ini kepada siapa pun. Abaikan email ini jika Anda tidak merasa melakukan permintaan.";

        $html = <<<HTML
<!DOCTYPE html>
<html lang='id'>
<head>
<meta charset='UTF-8'>
<meta name='viewport' content='width=device-width, initial-scale=1.0'>
<meta name='color-scheme' content='light'>
<meta name='supported-color-schemes' content='light'>
<title>{$subject}</title>
</head>
<body style='margin:0;padding:0;background-color:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:#1e293b;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;'>
<div style='display:none;max-height:0;overflow:hidden;opacity:0;mso-hide:all;font-size:1px;line-height:1px;color:#f1f5f9;'>
    {$preheader}
</div>
<table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0' style='background-color:#f1f5f9;padding:18px 10px;'>
    <tr>
        <td align='center'>
            <table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0' style='max-width:560px;background-color:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;'>
                <tr>
                    <td background='{$campusBgUrl}' style='background-color:#0b1224;background-image:linear-gradient(135deg,rgba(11,18,36,0.86) 0%,rgba(15,23,42,0.72) 55%,rgba(29,78,216,0.78) 100%),url({$campusBgUrl});background-size:cover;background-position:center center;background-repeat:no-repeat;padding:22px;'>
                        <table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0'>
                            <tr>
                                <td width='54' valign='middle' style='padding-right:14px;'>
                                    <div style='width:44px;height:44px;background-color:#ffffff;border-radius:12px;padding:4px;box-sizing:border-box;text-align:center;'>
                                        <img src='{$logoUrl}' alt='Logo UNSADA' width='36' height='36' style='display:block;width:36px;height:36px;object-fit:contain;border:0;outline:none;text-decoration:none;margin:0 auto;'>
                                    </div>
                                </td>
                                <td valign='middle'>
                                    <div style='font-size:16px;font-weight:800;color:#ffffff;letter-spacing:-0.2px;line-height:1.25;'>
                                        SIMONTU UNSADA
                                    </div>
                                    <div style='font-size:12px;color:#cbd5e1;margin-top:2px;line-height:1.3;'>
                                        Universitas Darma Persada
                                    </div>
                                </td>
                            </tr>
                        </table>
                        <div style='margin-top:14px;'>
                            <span style='display:inline-block;padding:4px 10px;border-radius:999px;background-color:{$badgeBg};border:1px solid {$badgeBorder};color:{$badgeColor};font-size:10px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;'>
                                {$badge}
                            </span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td style='padding:22px;'>
                        <h1 style='margin:0 0 10px 0;font-size:18px;font-weight:700;color:#0f172a;line-height:1.35;'>
                            {$heading}
                        </h1>
                        <p style='margin:0 0 18px 0;font-size:13.5px;line-height:1.65;color:#475569;text-align:justify;'>
                            {$intro}
                        </p>

                        <table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0' style='margin:0 0 16px 0;'>
                            <tr>
                                <td align='center' style='background-color:#f8fafc;border:1px solid #dbeafe;border-radius:14px;padding:18px 14px;'>
                                    <div style='font-size:10.5px;font-weight:700;letter-spacing:1.1px;text-transform:uppercase;color:#64748b;margin-bottom:10px;'>
                                        Kode OTP
                                    </div>
                                    <div style='display:inline-block;background-color:#ffffff;border:1px solid #bfdbfe;border-radius:10px;padding:11px 18px;'>
                                        <span style='font-family:Consolas,"Courier New",Courier,monospace;font-size:30px;font-weight:800;letter-spacing:8px;padding-left:8px;color:#1d4ed8;line-height:1.35;display:inline-block;user-select:all;-webkit-user-select:all;'>{$otp}</span>
                                    </div>
                                    <div style='font-size:12px;color:#64748b;margin-top:10px;line-height:1.5;'>
                                        Berlaku <strong style='color:#0f172a;'>{$validMinutes} menit</strong> hingga <strong style='color:#0f172a;'>{$berlakuWib}</strong>
                                    </div>
                                </td>
                            </tr>
                        </table>

                        <table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0' style='margin:0 0 16px 0;background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;border-collapse:separate;'>
                            <tr>
                                <td style='padding:10px 12px;font-size:12px;color:#64748b;border-bottom:1px solid #e2e8f0;white-space:nowrap;vertical-align:middle;' width='28%'>Penerima</td>
                                <td style='padding:10px 12px;font-size:12px;font-weight:600;color:#0f172a;text-align:right;border-bottom:1px solid #e2e8f0;vertical-align:middle;word-break:break-word;' width='72%'>{$safeNama}</td>
                            </tr>
                            <tr>
                                <td style='padding:10px 12px;font-size:12px;color:#64748b;border-bottom:1px solid #e2e8f0;white-space:nowrap;vertical-align:middle;'>Keperluan</td>
                                <td style='padding:10px 12px;font-size:12px;font-weight:600;color:#0f172a;text-align:right;border-bottom:1px solid #e2e8f0;white-space:nowrap;vertical-align:middle;'>{$keperluan}</td>
                            </tr>
                            <tr>
                                <td style='padding:10px 12px;font-size:12px;color:#64748b;white-space:nowrap;vertical-align:middle;'>Waktu</td>
                                <td style='padding:10px 12px;font-size:12px;font-weight:600;color:#0f172a;text-align:right;white-space:nowrap;vertical-align:middle;'>{$waktuWib}</td>
                            </tr>
                        </table>

                        <table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0' style='background-color:#fffbeb;border:1px solid #fde68a;border-left:4px solid #f59e0b;border-radius:8px;'>
                            <tr>
                                <td style='padding:12px 14px;font-size:12px;line-height:1.65;color:#92400e;text-align:justify;'>
                                    <strong style='color:#78350f;'>Demi keamanan akun, jangan bagikan kode OTP ini kepada siapa pun.</strong> Apabila Anda tidak merasa mengajukan permintaan ini, silakan abaikan email ini.
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style='background-color:#f8fafc;border-top:1px solid #e2e8f0;padding:14px 20px;text-align:center;font-size:11px;color:#94a3b8;line-height:1.6;'>
                        Email otomatis dari <strong style='color:#64748b;'>SIMONTU UNSADA</strong> (mohon tidak dibalas).<br>
                        &copy; {$tahun} Universitas Darma Persada
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
HTML;

        Mail::mailer('smtp')->send([], [], function ($message) use ($email, $nama, $subject, $html, $plainText) {
            $fromAddress = (string) config('mail.from.address', 'simontu@unsada.ac.id');
            $message->to($email, $nama)
                    ->replyTo($fromAddress, 'SIMONTU UNSADA')
                    ->subject($subject)
                    ->html($html)
                    ->text($plainText);
        });
    }

    // Mengembalikan respons JSON untuk memastikan sesi pengguna masih aktif
    public function checkSession(Request $request)
    {
        return response()->json([
            'valid' => true,
        ]);
    }

    // Mengosongkan sesi aktif di database lalu mengakhiri sesi autentikasi pengguna
    public function logout(Request $request)
    {
        $user = Auth::user();
        $nama = $user?->nama;
        $role = $user?->role_name;
        $currentSessionId = $request->session()->getId();

        if ($user && $user->active_session_id === $currentSessionId) {
            $user->forceFill([
                'active_session_id' => null,
            ])->save();
        }

        if ($user) {
            ActivityLog::record('Logout', 'Autentikasi', "Pengguna {$user->nama} keluar dari portal SIMONTU.", $role ?: null, $user);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $identitas = $nama ? ($role ? "{$nama} ({$role})" : $nama) : null;
        $msg = $identitas
            ? "{$identitas} berhasil keluar dari sistem."
            : 'Anda berhasil keluar dari sistem.';

        return redirect()->route('login')->with('success', $msg);
    }

    // Menampilkan halaman atur ulang kata sandi serta status sesi OTP jika sedang berlangsung
    public function showForgot(Request $request)
    {
        $pending        = $request->session()->get('pending_password_reset');
        $now            = now()->timestamp;
        $resendWait     = $pending ? max(0, (int) ($pending['resend_at'] - $now)) : 0;
        $expiresWait    = $pending ? max(0, (int) ($pending['expires_at'] - $now)) : 0;
        $lockoutSeconds = (int) $request->session()->get('lockout_seconds', 0);
        $lockedUname    = (string) $request->session()->get('lockout_uname', '');
        $lockedEmail    = '';

        if ($pending) {
            $otpUname = (string) ($pending['uname'] ?? '');
            if ($otpUname !== '') {
                $otpKey = $this->forgotThrottleKey($request, 'reset:' . $otpUname);
                if (RateLimiter::tooManyAttempts($otpKey, self::FORGOT_MAX_ATTEMPTS)) {
                    $lockoutSeconds = max($lockoutSeconds, max(1, (int) RateLimiter::availableIn($otpKey)));
                    $lockedUname    = $otpUname;
                }
            }
        } else {
            $identity = $request->session()->get('forgot_lockout_identity');
            if (is_array($identity) && !empty($identity['uname']) && !empty($identity['email'])) {
                $idKey = $this->forgotThrottleKey($request, $identity['uname'] . '|' . $identity['email']);
                if (RateLimiter::tooManyAttempts($idKey, self::FORGOT_MAX_ATTEMPTS)) {
                    $lockoutSeconds = max($lockoutSeconds, max(1, (int) RateLimiter::availableIn($idKey)));
                    $lockedUname    = (string) $identity['uname'];
                    $lockedEmail    = (string) $identity['email'];
                } elseif ($lockoutSeconds <= 0) {
                    $request->session()->forget('forgot_lockout_identity');
                }
            }
        }

        return view('auth.forgot', [
            'lockoutSeconds' => $lockoutSeconds,
            'lockedUname'    => $lockedUname,
            'lockedEmail'    => $lockedEmail,
            'hasOtpSession'  => (bool) $pending,
            'maskedEmail'    => $pending ? $this->maskEmail($pending['email']) : null,
            'pendingUname'   => $pending['uname'] ?? null,
            'resendWait'     => $resendWait,
            'expiresWait'    => $expiresWait,
        ]);
    }

    // Memverifikasi kecocokan username dan email lalu mengirim kode OTP reset kata sandi
    public function sendForgotOtp(Request $request)
    {
        $data = $request->validate([
            'uname' => 'required|string',
            'email' => 'required|email',
        ]);

        $uname = trim($data['uname']);
        $email = trim($data['email']);
        $key   = $this->forgotThrottleKey($request, $uname . '|' . $email);
        $ipKey = $this->forgotIpThrottleKey($request);

        if (RateLimiter::tooManyAttempts($key, self::FORGOT_MAX_ATTEMPTS)) {
            $seconds = max(1, (int) RateLimiter::availableIn($key));
            $request->session()->put('forgot_lockout_identity', ['uname' => $uname, 'email' => $email]);

            return back()
                ->with('lockout_seconds', $seconds)
                ->with('lockout_uname', $uname)
                ->withErrors(['uname' => 'Terlalu banyak percobaan gagal. Silakan tunggu 1 menit.'])
                ->onlyInput('uname', 'email');
        }

        if (RateLimiter::tooManyAttempts($ipKey, self::IP_MAX_ATTEMPTS)) {
            $seconds = max(1, (int) RateLimiter::availableIn($ipKey));

            return back()
                ->with('lockout_seconds', $seconds)
                ->with('lockout_uname', $uname)
                ->withErrors(['uname' => 'Terlalu banyak permintaan dari jaringan ini. Silakan tunggu 1 menit.'])
                ->onlyInput('uname', 'email');
        }

        $user = User::where('uname', $uname)
            ->where('email', $email)
            ->get()
            ->first(fn ($candidate) => (string) $candidate->uname === $uname);

        if (!$user) {
            RateLimiter::hit($key, self::FORGOT_LOCKOUT_SECONDS);
            RateLimiter::hit($ipKey, self::FORGOT_LOCKOUT_SECONDS);

            if (RateLimiter::tooManyAttempts($key, self::FORGOT_MAX_ATTEMPTS)) {
                $seconds = max(1, (int) RateLimiter::availableIn($key));
                $request->session()->put('forgot_lockout_identity', ['uname' => $uname, 'email' => $email]);

                return back()
                    ->with('lockout_seconds', $seconds)
                    ->with('lockout_uname', $uname)
                    ->withErrors(['uname' => 'Verifikasi akun gagal 3 kali. Silakan tunggu 1 menit untuk mencoba lagi.'])
                    ->onlyInput('uname', 'email');
            }

            $remaining = max(1, RateLimiter::remaining($key, self::FORGOT_MAX_ATTEMPTS));

            return back()
                ->withErrors(['uname' => "Username dan alamat email tidak sesuai. Sisa percobaan: {$remaining} kali."])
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
        RateLimiter::clear($ipKey);
        $request->session()->forget('forgot_lockout_identity');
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

        ActivityLog::record(
            'Reset Sandi',
            'Autentikasi',
            "Meminta kode OTP untuk mengatur ulang kata sandi akun {$user->nama} ({$user->uname}).",
            $user->uname,
            $user
        );

        return redirect()->route('password.request')
            ->with('success', 'Kode OTP 6 digit telah dikirim ke ' . $this->maskEmail($user->email) . '.');
    }

    // Mengirim ulang kode OTP reset kata sandi setelah jeda waktu terpenuhi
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

        $key = $this->forgotThrottleKey($request, 'reset:' . $pending['uname']);
        RateLimiter::clear($key);

        return redirect()->route('password.request')
            ->with('success', 'Kode OTP baru telah dikirim ke ' . $this->maskEmail($pending['email']) . '.');
    }

    // Membatalkan sesi atur ulang kata sandi yang sedang berjalan
    public function cancelForgotOtp(Request $request)
    {
        $request->session()->forget('pending_password_reset');

        return redirect()->route('password.request');
    }

    // Memverifikasi kode OTP, memperbarui kata sandi baru, dan mengosongkan sesi aktif lama
    public function resetPassword(Request $request)
    {
        $pending = $request->session()->get('pending_password_reset');
        if (!$pending) {
            return redirect()->route('password.request')
                ->withErrors(['uname' => 'Sesi OTP telah berakhir. Silakan kirim ulang kode OTP.']);
        }

        $key = $this->forgotThrottleKey($request, 'reset:' . $pending['uname']);

        if (RateLimiter::tooManyAttempts($key, self::FORGOT_MAX_ATTEMPTS)) {
            $seconds = max(1, (int) RateLimiter::availableIn($key));

            return back()
                ->with('lockout_seconds', $seconds)
                ->withErrors(['otp' => 'Terlalu banyak percobaan gagal. Silakan tunggu 1 menit.']);
        }

        $data = $request->validate([
            'otp'      => 'required|digits:6',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits'   => 'Kode OTP harus terdiri dari 6 angka.',
        ]);

        if (now()->timestamp > $pending['expires_at']) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode OTP baru.']);
        }

        if (!Hash::check($data['otp'], $pending['otp_hash'])) {
            RateLimiter::hit($key, self::FORGOT_LOCKOUT_SECONDS);

            if (RateLimiter::tooManyAttempts($key, self::FORGOT_MAX_ATTEMPTS)) {
                $seconds = max(1, (int) RateLimiter::availableIn($key));

                return back()
                    ->with('lockout_seconds', $seconds)
                    ->withErrors(['otp' => 'Kode OTP salah 3 kali. Silakan tunggu 1 menit untuk mencoba lagi atau kirim ulang OTP baru.']);
            }

            $remaining = max(1, RateLimiter::remaining($key, self::FORGOT_MAX_ATTEMPTS));

            return back()->withErrors(['otp' => "Kode OTP tidak sesuai. Sisa percobaan: {$remaining} kali."]);
        }

        $user = User::find($pending['user_id']);
        if (!$user) {
            $request->session()->forget('pending_password_reset');

            return redirect()->route('password.request')
                ->withErrors(['uname' => 'Akun tidak ditemukan.']);
        }

        $user->forceFill([
            'password'          => Hash::make($data['password']),
            'active_session_id' => null,
        ])->save();
        $request->session()->forget('pending_password_reset');
        RateLimiter::clear($key);

        ActivityLog::record(
            'Reset Sandi',
            'Autentikasi',
            "Kata sandi akun {$user->nama} ({$user->uname}) berhasil diatur ulang.",
            $user->uname,
            $user
        );

        return redirect()->route('login')
            ->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru.');
    }
}