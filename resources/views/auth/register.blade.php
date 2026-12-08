<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — SIMONTU UNSADA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; -webkit-font-smoothing: antialiased; }
        h1, h2, .font-display { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; letter-spacing: -0.02em; }
        .login-left-bg { background: radial-gradient(circle at 18% 22%, #1e293b 0%, #0f172a 55%, #090d16 100%); }
        .btn-primary-grad { background: linear-gradient(90deg, #2563eb 0%, #4f46e5 100%); }
    </style>
</head>
<body class="min-h-screen flex flex-col lg:flex-row">
    {{-- Panel kiri: identitas institusi --}}
    <div class="lg:w-1/2 login-left-bg text-white p-10 lg:p-14 flex flex-col justify-between">
        <div class="flex items-center gap-3.5">
            <img src="{{ asset('images/logo-unsada.png') }}" onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}'" alt="Logo UNSADA" class="w-12 h-12 rounded-xl bg-white p-1 object-contain">
            <div>
                <div class="font-display text-lg font-extrabold">Universitas Darma Persada</div>
                <div class="text-xs text-slate-400">Sistem Monitoring Tugas &amp; Kinerja (SIMONTU)</div>
            </div>
        </div>
        <div class="my-10 space-y-5 max-w-md">
            <h1 class="text-3xl lg:text-4xl font-extrabold leading-tight">Pendaftaran Akun<br>Pengguna Baru</h1>
            <p class="text-sm text-slate-300 leading-relaxed">Pilih tipe akun Pelapor untuk mengirim laporan layanan secara langsung, atau Staf Internal untuk akses pengelolaan tugas unit kerja.</p>
        </div>
        <div class="text-xs text-slate-500">&copy; {{ date('Y') }} Universitas Darma Persada</div>
    </div>

    {{-- Panel kanan: formulir pendaftaran --}}
    <div class="lg:w-1/2 bg-[#f4f6fb] flex items-center justify-center p-6 lg:p-10">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-100 p-8 space-y-5">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900">Daftar Akun</h2>
                <p class="text-xs text-slate-500 mt-1">Lengkapi data diri Anda sesuai peran yang diajukan</p>
            </div>

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs px-4 py-3 rounded-xl font-medium">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-3.5">
                @csrf
                {{-- Pemilihan tipe akun --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tipe Akun</label>
                    <select id="regTipe" name="tipe_akun" onchange="toggleRegFields()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="Pelapor" @selected(old('tipe_akun', 'Pelapor') === 'Pelapor')>Pelapor (Aktif Otomatis)</option>
                        <option value="Staff" @selected(old('tipe_akun') === 'Staff')>Staf Internal (Menunggu Persetujuan Admin)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Nama lengkap sesuai identitas" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                        <input type="text" name="uname" value="{{ old('uname') }}" required placeholder="Tanpa spasi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>
                </div>

                {{-- Input khusus Pelapor --}}
                <div id="fieldPelapor">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Asal Instansi</label>
                    <input type="text" name="instansi" value="{{ old('instansi') }}" placeholder="Contoh: PT Mitra Teknologi Nusantara" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>

                {{-- Input khusus Staf Internal --}}
                <div id="fieldStaff" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan</label>
                        <input type="text" name="jabatan" value="{{ old('jabatan') }}" placeholder="Contoh: Staf Jaringan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Unit Kerja</label>
                        <select name="satker_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @foreach($satkers as $s)
                                <option value="{{ $s->id }}" @selected(old('satker_id') == $s->id)>{{ $s->kode_satker }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                        <input type="password" name="password" required minlength="6" placeholder="Min. 6 karakter" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Sandi</label>
                        <input type="password" name="password_confirmation" required minlength="6" placeholder="Ulangi kata sandi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>
                </div>

                <button type="submit" class="w-full btn-primary-grad text-white font-semibold text-sm py-3 rounded-xl shadow-md hover:opacity-95 transition">
                    Daftar Akun
                </button>
            </form>

            <div class="text-center text-xs text-slate-500">
                Sudah memiliki akun? <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">Masuk</a>
            </div>
        </div>
    </div>

    <script>
        function toggleRegFields() {
            const tipe = document.getElementById('regTipe').value;
            document.getElementById('fieldPelapor').classList.toggle('hidden', tipe !== 'Pelapor');
            document.getElementById('fieldStaff').classList.toggle('hidden', tipe !== 'Staff');
        }
        toggleRegFields();
    </script>
</body>
</html>