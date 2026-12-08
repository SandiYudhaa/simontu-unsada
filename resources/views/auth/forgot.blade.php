<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi — SIMONTU UNSADA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .login-left-bg { background: radial-gradient(circle at 18% 22%, #1e293b 0%, #0f172a 55%, #090d16 100%); }
        .btn-primary-grad { background: linear-gradient(90deg, #2563eb 0%, #7c3aed 100%); }
    </style>
</head>
<body class="min-h-screen flex flex-col lg:flex-row">
    <div class="lg:w-1/2 login-left-bg text-white p-10 lg:p-14 flex flex-col justify-between">
        <div class="flex items-center gap-3.5">
            <img src="{{ asset('images/logo-unsada.jpg') }}" onerror="this.style.display='none'" alt="Logo UNSADA" class="w-12 h-12 rounded-xl bg-white p-1 object-contain">
            <div>
                <div class="text-lg font-extrabold">Universitas Darma Persada</div>
                <div class="text-xs text-slate-400">Sistem Monitoring Tugas &amp; Kinerja (SIMONTU)</div>
            </div>
        </div>
        <div class="my-10 space-y-6 max-w-md">
            <h1 class="text-3xl lg:text-4xl font-extrabold leading-tight">Kelola Tugas dengan<br>Lebih Efisien</h1>
            <p class="text-sm text-slate-300 leading-relaxed">Sistem terintegrasi untuk mengelola penugasan, progres kerja, dan laporan kinerja secara efisien.</p>
            <div class="space-y-4 pt-2">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-blue-600/20 border border-blue-500/30 text-blue-400 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-white">Task Management</div>
                        <div class="text-xs text-slate-400">Kelola penugasan dan progres kerja dengan mudah dan terukur</div>
                    </div>
                </div>
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-purple-600/20 border border-purple-500/30 text-purple-400 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-white">Performance Monitoring</div>
                        <div class="text-xs text-slate-400">Pantau ketepatan waktu dan laporan kinerja yang terintegrasi</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-xs text-slate-500">&copy; {{ date('Y') }} Universitas Darma Persada</div>
    </div>

    <div class="lg:w-1/2 bg-[#f8fafc] flex items-center justify-center p-6 lg:p-12">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-100 p-8 space-y-5">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900">Atur Ulang Kata Sandi</h2>
                <p class="text-xs text-slate-400 mt-1">Masukkan username dan email akun terdaftar</p>
            </div>
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-xs px-4 py-3 rounded-xl font-semibold">{{ $errors->first() }}</div>
            @endif
            <form action="{{ route('password.reset.post') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                    <input type="text" name="uname" value="{{ old('uname') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email Terdaftar</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
                    <input type="password" name="password" required minlength="6" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required minlength="6" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:border-blue-500">
                </div>
                <button type="submit" class="w-full btn-primary-grad text-white font-bold text-xs py-3 rounded-xl shadow-md">Simpan Kata Sandi</button>
            </form>
            <div class="text-center text-xs text-slate-500">
                Kembali ke <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">Halaman Masuk</a>
            </div>
        </div>
    </div>
</body>
</html>