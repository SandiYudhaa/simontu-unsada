<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor Aktivitas &amp; Status Online — SIMONTU UNSADA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
        .btn-primary-grad {
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
        }
        .btn-primary-grad:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #4338ca 100%);
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-5 sm:py-8 space-y-5">
        {{-- Header --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1 min-w-0">
                    <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200/80 text-[11px] font-bold">
                        <span>SIMONTU UNSADA</span>
                        <span class="text-blue-300">|</span>
                        <span>Monitor Publik</span>
                    </div>
                    <h1 class="font-display text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-snug">
                        Monitor Pengguna Online &amp; Aktivitas
                    </h1>
                    <p class="text-xs text-slate-500">
                        Sistem Monitoring Kinerja dan Tugas (SIMONTU) Universitas Darma Persada
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <div class="px-3 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold tabular-nums">
                        <span id="liveWibClock">--:--:-- WIB</span>
                    </div>
                    <button
                        type="button"
                        onclick="window.location.reload()"
                        class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold transition"
                    >
                        Muat Ulang (<span id="refreshCountdown" class="tabular-nums">30</span>d)
                    </button>
                    <a
                        href="{{ route('login') }}"
                        class="px-4 py-2 rounded-xl btn-primary-grad text-white text-xs font-semibold shadow-sm transition"
                    >
                        Masuk SIMONTU
                    </a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        {{-- Kartu Ringkasan --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
            <div class="bg-white rounded-2xl border border-emerald-200/80 shadow-sm p-4 sm:p-5">
                <div class="text-[11px] font-bold uppercase tracking-wide text-emerald-700">Pengguna Online</div>
                <div class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums">{{ $summary['aktor_aktif'] }}</div>
                <div class="mt-1 text-[11px] text-slate-500">Sesi login aktif saat ini</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-5">
                <div class="text-[11px] font-bold uppercase tracking-wide text-blue-700">Aktivitas Hari Ini</div>
                <div class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums">{{ $summary['hari_ini'] }}</div>
                <div class="mt-1 text-[11px] text-slate-500">Tercatat 24 Jam</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-5">
                <div class="text-[11px] font-bold uppercase tracking-wide text-violet-700">Aktivitas Minggu Ini</div>
                <div class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums">{{ $summary['minggu_ini'] }}</div>
                <div class="mt-1 text-[11px] text-slate-500">Tercatat setiap hari</div>
            </div>
        </div>

        {{-- Panel Daftar Pengguna Sedang Online --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-slate-800">Daftar Pengguna Sedang Online</h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Menampilkan akun dengan sesi aktif beserta tombol untuk mengakhiri sesi.</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold tabular-nums">
                    {{ $onlineRows->count() }} Online
                </span>
            </div>

            @if($onlineRows->isEmpty())
                <div class="px-6 py-10 text-center text-xs text-slate-400">
                    Saat ini tidak ada pengguna yang sedang login aktif.
                </div>
            @else
                {{-- Tampilan Mobile --}}
                <div class="divide-y divide-slate-100 md:hidden">
                    @foreach($onlineRows as $row)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-800 text-sm break-words">{{ $row['nama'] }}</div>
                                    <div class="text-[11px] text-slate-500 break-all">{{ $row['nidn_nip'] }}</div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold shrink-0">
                                    Online
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold">{{ $row['unit'] }}</span>
                                <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 font-semibold">{{ $row['role'] }}</span>
                            </div>

                            <div class="flex items-center justify-between gap-2 pt-1">
                                <span class="text-[11px] text-slate-400">{{ $row['last_active'] }}</span>
                                <button
                                    type="button"
                                    data-action="{{ route('activity.publik.logout', $row['id']) }}"
                                    data-nama="{{ $row['nama'] }}"
                                    onclick="openLogoutConfirmModal(this)"
                                    class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 text-xs font-semibold transition shrink-0"
                                >
                                    Logout
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Tampilan Desktop --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50/90 text-[11px] uppercase tracking-wide text-slate-500 border-b border-slate-100">
                            <tr>
                                <th class="px-5 py-3 font-bold">Pengguna</th>
                                <th class="px-5 py-3 font-bold">Unit Kerja</th>
                                <th class="px-5 py-3 font-bold">Role</th>
                                <th class="px-5 py-3 font-bold">Aktivitas Sesi</th>
                                <th class="px-5 py-3 font-bold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($onlineRows as $row)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-5 py-3.5">
                                        <div class="font-bold text-slate-800 break-words">{{ $row['nama'] }}</div>
                                        <div class="text-[11px] text-slate-400 break-all">{{ $row['nidn_nip'] }}</div>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold text-[11px]">{{ $row['unit'] }}</span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 font-semibold text-[11px]">{{ $row['role'] }}</span>
                                    </td>
                                    <td class="px-5 py-3.5 text-slate-600 tabular-nums">
                                        {{ $row['last_active'] }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <button
                                            type="button"
                                            data-action="{{ route('activity.publik.logout', $row['id']) }}"
                                            data-nama="{{ $row['nama'] }}"
                                            onclick="openLogoutConfirmModal(this)"
                                            class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 text-xs font-semibold transition"
                                        >
                                            Logout
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Panel 30 Aktivitas Terbaru --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-slate-800">Aktivitas Terbaru</h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Menampilkan 30 catatan aktivitas terakhir pada sistem.</p>
                </div>
            </div>

            @if($recentLogs->isEmpty())
                <div class="px-6 py-10 text-center text-xs text-slate-400">
                    Belum ada catatan aktivitas.
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($recentLogs as $log)
                        @php
                            $act = (string) $log->aktivitas;
                            $badgeClass = match (true) {
                                str_contains($act, 'Gagal') || str_contains($act, 'Hapus') => 'bg-rose-50 text-rose-700 border-rose-200',
                                str_contains($act, 'Login') || str_contains($act, 'Tambah') => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                str_contains($act, 'Logout') => 'bg-amber-50 text-amber-700 border-amber-200',
                                default => 'bg-blue-50 text-blue-700 border-blue-200',
                            };
                        @endphp
                        <div class="px-4 sm:px-6 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="font-bold text-slate-800">{{ $log->actor_name }}</span>
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-semibold">{{ $log->modul }}</span>
                                    <span class="px-2 py-0.5 rounded-md border text-[10px] font-semibold {{ $badgeClass }}">{{ $log->aktivitas }}</span>
                                </div>
                                <div class="text-slate-600 leading-relaxed break-words">{{ $log->rincian }}</div>
                            </div>
                            <div class="text-[11px] text-slate-400 tabular-nums shrink-0">
                                {{ optional($log->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Konfirmasi Logout --}}
    <div id="logoutConfirmModal" onclick="if(event.target === this) closeLogoutConfirmModal()" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/55 backdrop-blur-xs p-4">
        <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Akhiri Sesi Pengguna</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Apakah Anda yakin ingin mengeluarkan sesi aktif <span id="logoutTargetName" class="font-bold text-slate-800">-</span>?
                </p>
            </div>
            <form id="logoutConfirmForm" method="POST" class="px-5 py-4 bg-slate-50 flex items-center justify-end gap-2">
                @csrf
                <button type="button" onclick="closeLogoutConfirmModal()" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 text-xs font-semibold transition">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition">
                    Ya, Logout Sekarang
                </button>
            </form>
        </div>
    </div>

    <script>
        function updateClock() {
            const el = document.getElementById('liveWibClock');
            if (!el) return;
            const now = new Date();
            const fmt = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            });
            el.textContent = fmt.format(now).replace(/\./g, ':') + ' WIB';
        }
        updateClock();
        setInterval(updateClock, 1000);

        let secondsLeft = 30;
        setInterval(() => {
            const modal = document.getElementById('logoutConfirmModal');
            if (modal && !modal.classList.contains('hidden')) return;
            secondsLeft--;
            const el = document.getElementById('refreshCountdown');
            if (el) el.textContent = String(Math.max(0, secondsLeft));
            if (secondsLeft <= 0) {
                window.location.reload();
            }
        }, 1000);

        function openLogoutConfirmModal(btn) {
            const modal = document.getElementById('logoutConfirmModal');
            const form  = document.getElementById('logoutConfirmForm');
            const name  = document.getElementById('logoutTargetName');
            if (!modal || !form) return;
            form.action = btn.dataset.action || '';
            if (name) name.textContent = btn.dataset.nama || 'pengguna ini';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeLogoutConfirmModal() {
            const modal = document.getElementById('logoutConfirmModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeLogoutConfirmModal();
        });
    </script>
</body>
</html>