<?php

namespace App\Http\Controllers;

use App\Models\{Absensi, Task, User};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Http, Log};

// Controller untuk menangani percakapan Asisten AI SIMONTU UNSADA, baik menggunakan integrasi Gemini AI maupun mode respons cepat lokal.
class AiAssistantController extends Controller
{
    // Menangani proses logika untuk fungsi chat
    public function chat(Request $request)
    {
        $data = $request->validate([
            'message'        => 'required|string|max:1000',
            'history'        => 'nullable|array|max:12',
            'history.*.role' => 'required_with:history|in:user,assistant',
            'history.*.text' => 'required_with:history|string|max:1500',
        ]);

        Task::syncOverdueTasks();

        $user     = Auth::user()->loadMissing('roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker', 'karyawan');
        $question = trim($data['message']);
        $history  = $data['history'] ?? [];
        $context  = $this->buildContextData($user);

        $apiKey = $this->resolveEnvValue('services.gemini.key', 'GEMINI_API_KEY');
        $model  = $this->resolveEnvValue('services.gemini.model', 'GEMINI_MODEL', 'gemini-2.5-flash');

        if ($apiKey !== '') {
            $modelsToTry = array_values(array_unique(array_filter([
                $model,
                'gemini-2.5-flash',
                'gemini-2.5-flash-lite',
                'gemini-2.0-flash',
            ])));

            foreach ($modelsToTry as $candidateModel) {
                $geminiReply = $this->askGemini($apiKey, $candidateModel, $user, $context, $history, $question);

                if ($geminiReply !== null) {
                    return response()->json([
                        'reply'       => $geminiReply,
                        'mode'        => 'gemini',
                        'suggestions' => $this->buildSuggestions($user, $context, $question),
                    ]);
                }
            }
        }

        return response()->json([
            'reply'       => $this->localFallbackReply($question, $user, $context),
            'mode'        => 'lokal',
            'suggestions' => $this->buildSuggestions($user, $context, $question),
        ]);
    }

    // Menyiapkan dan mengolah data pendukung melalui metode resolveEnvValue
    private function resolveEnvValue(string $configKey, string $envKey, string $default = ''): string
    {
        $val = config($configKey);
        if (is_string($val) && trim($val) !== '') {
            return trim($val, " \t\n\r\0\x0B\"'");
        }

        $envVal = env($envKey);
        if (is_string($envVal) && trim($envVal) !== '') {
            return trim($envVal, " \t\n\r\0\x0B\"'");
        }

        $envPath = base_path('.env');
        if (is_readable($envPath)) {
            $lines = @file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                    continue;
                }
                if (str_starts_with($trimmed, $envKey . '=')) {
                    $raw = substr($trimmed, strlen($envKey) + 1);
                    return trim($raw, " \t\n\r\0\x0B\"'");
                }
            }
        }

        return $default;
    }

    // Menangani proses logika untuk fungsi askGemini
    private function askGemini(
        string $apiKey,
        string $model,
        User $user,
        array $context,
        array $history,
        string $question
    ): ?string {
        try {
            $systemInstruction = implode("\n", [
                "Anda adalah Asisten AI SIMONTU UNSADA (Sistem Monitoring Kinerja dan Manajemen Tugas Karyawan Universitas Darma Persada).",
                "Gaya bicara: ramah, santai tapi tetap sopan dan profesional, alami seperti rekan kerja yang suportif dalam bahasa Indonesia.",
                "Anda boleh diajak mengobrol ringan, menyapa, memberi semangat, berdiskusi soal produktivitas/pekerjaan, membantu menyusun pesan pengingat, atau menjelaskan cara pakai fitur SIMONTU.",
                "Aturan data: jika pengguna bertanya tentang data aktual (jumlah tugas, tiket, progres, keterlambatan, skor kinerja, beban staff, atau status absensi), gunakan HANYA data aktual di bawah ini. Jangan pernah mengarang angka, nama, atau status yang tidak ada di data.",
                "Jika pengguna hanya menyapa atau mengajak ngobrol santai, balas dengan hangat dan natural tanpa memaksakan menampilkan seluruh tabel angka statistik kecuali diminta.",
                "Gunakan paragraf singkat atau poin seperlunya agar enak dibaca di layar HP.",
                "",
                "Modul SIMONTU UNSADA:",
                "- Dashboard: ringkasan KPI tugas, progres, dan ketepatan waktu.",
                "- Task Manager: penugasan laporan, pembaruan progres 4 tahap (25% per tahap), dan ekspor CSV.",
                "- Monitoring Kinerja: skor 60% rata-rata progres + 40% ketepatan waktu (A >= 85, B >= 70, C >= 55, D < 55) serta cetak PDF.",
                "- Absensi: presensi masuk dan pulang (WFO atau WFA), pengajuan izin atau sakit, pengaturan jadwal kerja, hari libur, serta rekap Harian, Bulanan, dan Tahunan.",
                "- Profil Saya: ubah nama, email, kata sandi, foto profil, dan lihat Detail Karyawan.",
                "- Master Data (Admin): Manajemen Pengguna dan Karyawan (termasuk detail kepegawaian dan rekening), Role, dan Unit Kerja.",
                "- Ganti Role: perpindahan peran aktif bagi akun yang memiliki lebih dari satu penugasan role atau unit.",
                "- Log Aktivitas: pemantauan riwayat aktivitas sistem dan aktivitas publik.",
                "- Tiket Laporan (Pelapor): pengajuan dan pelacakan laporan berdasarkan kode tiket.",
                "",
                "Pengguna Aktif:",
                "- Nama: {$user->nama}",
                "- Peran: {$user->role_name}",
                "- Unit: {$user->satker_kode}",
                "",
                "Data Aktual SIMONTU:",
                $context['summary_text'],
            ]);

            $contents = [];
            foreach (array_slice($history, -10) as $item) {
                $text = trim((string) ($item['text'] ?? ''));
                if ($text === '') {
                    continue;
                }
                $contents[] = [
                    'role'  => $item['role'] === 'assistant' ? 'model' : 'user',
                    'parts' => [['text' => $text]],
                ];
            }

            $contents[] = [
                'role'  => 'user',
                'parts' => [['text' => $question]],
            ];

            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . urlencode($apiKey);

            $http = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->timeout(25);

            if (app()->isLocal()) {
                $http = $http->withoutVerifying();
            }

            $response = $http->post($url, [
                'system_instruction' => [
                    'parts' => [['text' => $systemInstruction]],
                ],
                'contents' => $contents,
                'generationConfig' => [
                    'temperature'     => 0.7,
                    'maxOutputTokens' => 800,
                ],
            ]);

            if ($response->successful()) {
                $reply = data_get($response->json(), 'candidates.0.content.parts.0.text');
                if (!empty($reply)) {
                    return trim($reply);
                }
            } else {
                Log::warning('Gemini API non-200', [
                    'model'  => $model,
                    'status' => $response->status(),
                    'body'   => mb_substr($response->body(), 0, 300),
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Gemini API fallback ke mode lokal', [
                'model' => $model,
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }

    // Menyiapkan dan mengolah data pendukung melalui metode buildContextData
    private function buildContextData(User $user): array
    {
        $query = Task::with(['pic', 'targetSatker'])->latest('id');

        $isAdmin     = $user->isAdmin();
        $isKepala    = $user->isKepala() && !$isAdmin;
        $isStaffOnly = $user->isStaff() && !$isAdmin && !$user->isKepala();
        $satkerIds   = !empty($user->all_satker_ids)
            ? array_values(array_unique(array_map('intval', $user->all_satker_ids)))
            : array_values(array_filter([(int) $user->satker_id]));

        if ($user->isPelapor()) {
            $query->where('pelapor_user_id', $user->id);
        } elseif ($isStaffOnly) {
            $query->where('pic_user_id', $user->id);
        } elseif ($isKepala && !empty($satkerIds)) {
            $query->where(function ($sub) use ($satkerIds) {
                $sub->whereIn('target_satker_id', $satkerIds)
                    ->orWhereHas('pic.roleUsers', fn ($r) => $r->whereIn('satker_id', $satkerIds))
                    ->orWhereHas('pic.roleUser', fn ($r) => $r->whereIn('satker_id', $satkerIds));
            });
        }

        $tasks    = $query->get();
        $incoming = $tasks->where('status', 'Menunggu Penugasan')->values();
        $overdue  = $tasks->where('status', 'Terlambat')->values();
        $done     = $tasks->where('status', 'Selesai')->values();
        $active   = $tasks->whereIn('status', ['Pending', 'In Progress'])->values();

        $assignedTasks = $tasks->where('status', '!=', 'Menunggu Penugasan');
        $avgProgres    = $assignedTasks->count() > 0 ? round($assignedTasks->avg('progres'), 1) : 0;
        $onTimeCount   = $assignedTasks->where('status', '!=', 'Terlambat')->count();
        $onTimeRate    = $assignedTasks->count() > 0 ? round(($onTimeCount / $assignedTasks->count()) * 100, 1) : 100;
        $skorKinerja   = round((0.6 * $avgProgres) + (0.4 * $onTimeRate), 1);
        $predikat      = $skorKinerja >= 85 ? 'A' : ($skorKinerja >= 70 ? 'B' : ($skorKinerja >= 55 ? 'C' : 'D'));

        $staffLoad = [];
        if ($isAdmin || $isKepala) {
            $staffUsers = User::with(['roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker', 'tasks'])
                ->where('status', 'Aktif')
                ->get()
                ->filter(function ($u) use ($isKepala, $satkerIds) {
                    if (!$u->isStaff()) {
                        return false;
                    }
                    if ($isKepala && !empty($satkerIds)) {
                        $uSatkerIds = !empty($u->all_satker_ids)
                            ? array_map('intval', $u->all_satker_ids)
                            : array_filter([(int) $u->satker_id]);
                        return count(array_intersect($satkerIds, $uSatkerIds)) > 0;
                    }
                    return true;
                });

            foreach ($staffUsers as $s) {
                $aktifCount = $s->tasks->whereIn('status', ['Pending', 'In Progress', 'Terlambat'])->count();
                $selesai    = $s->tasks->where('status', 'Selesai')->count();
                $staffLoad[] = [
                    'nama'    => $s->nama,
                    'unit'    => $s->satker_kode,
                    'aktif'   => $aktifCount,
                    'selesai' => $selesai,
                ];
            }
            usort($staffLoad, fn ($a, $b) => $a['aktif'] <=> $b['aktif']);
        }

        $absensiHariIni = null;
        $rekapAbsenHariIni = null;
        try {
            $today = Carbon::now('Asia/Jakarta')->toDateString();
            $absensiHariIni = Absensi::where('user_id', $user->id)
                ->whereDate('tanggal', $today)
                ->first();

            if ($isAdmin || $isKepala) {
                $absQuery = Absensi::whereDate('tanggal', $today);
                if ($isKepala && !empty($satkerIds)) {
                    $absQuery->where(function ($sub) use ($satkerIds) {
                        $sub->whereHas('user.roleUsers', fn ($r) => $r->whereIn('satker_id', $satkerIds))
                            ->orWhereHas('user.roleUser', fn ($r) => $r->whereIn('satker_id', $satkerIds));
                    });
                }
                $rows = $absQuery->get();
                $rekapAbsenHariIni = [
                    'total'     => $rows->count(),
                    'hadir'     => $rows->where('status', 'Hadir')->count(),
                    'terlambat' => $rows->where('status', 'Terlambat')->count(),
                    'izin'      => $rows->where('status', 'Izin')->count(),
                    'sakit'     => $rows->where('status', 'Sakit')->count(),
                ];
            }
        } catch (\Throwable $e) {
            $absensiHariIni = null;
        }

        $lines = [
            "Waktu Server (WIB): " . Carbon::now('Asia/Jakarta')->translatedFormat('l, d F Y H:i') . " WIB.",
            "Statistik Tugas: Total {$tasks->count()} tugas (Selesai: {$done->count()}, Aktif: {$active->count()}, Menunggu Penugasan: {$incoming->count()}, Terlambat: {$overdue->count()}).",
            "Kinerja: Rata-rata Progres {$avgProgres}%, Ketepatan Waktu {$onTimeRate}%, Skor {$skorKinerja} (Predikat {$predikat}).",
        ];

        if ($absensiHariIni) {
            $jamIn  = $absensiHariIni->jam_masuk ? substr((string) $absensiHariIni->jam_masuk, 0, 5) : '-';
            $jamOut = $absensiHariIni->jam_pulang ? substr((string) $absensiHariIni->jam_pulang, 0, 5) : 'Belum pulang';
            $lines[] = "Absensi Pengguna Hari Ini: Status {$absensiHariIni->status}, Masuk {$jamIn}, Pulang {$jamOut}, Durasi {$absensiHariIni->durasi_kerja}.";
        } else {
            $lines[] = "Absensi Pengguna Hari Ini: Belum tercatat melakukan absensi.";
        }

        if ($rekapAbsenHariIni) {
            $lines[] = "Rekap Absensi Hari Ini: {$rekapAbsenHariIni['total']} tercatat (Hadir: {$rekapAbsenHariIni['hadir']}, Terlambat: {$rekapAbsenHariIni['terlambat']}, Izin: {$rekapAbsenHariIni['izin']}, Sakit: {$rekapAbsenHariIni['sakit']}).";
        }

        if ($incoming->isNotEmpty()) {
            $lines[] = "Laporan Masuk:";
            foreach ($incoming->take(8) as $t) {
                $kode = $t->kode_tiket ?? 'TKT-' . $t->id;
                $unit = $t->targetSatker->kode_satker ?? '-';
                $lines[] = "- [{$kode}] {$t->judul} | Unit: {$unit} | Lokasi: " . ($t->lokasi ?? '-');
            }
        }

        if ($overdue->isNotEmpty()) {
            $lines[] = "Tugas Terlambat:";
            foreach ($overdue->take(8) as $t) {
                $dl = $t->deadline ? $t->deadline->format('d/m/Y') : '-';
                $lines[] = "- {$t->judul} | PIC: " . ($t->pic->nama ?? '-') . " | Progres: {$t->progres}% | Tenggat: {$dl}";
            }
        }

        if ($tasks->isNotEmpty()) {
            $lines[] = "Penugasan Terbaru:";
            foreach ($tasks->take(12) as $t) {
                $kode = $t->kode_tiket ?? 'TKT-' . $t->id;
                $unit = $t->targetSatker->kode_satker ?? '-';
                $pic  = $t->pic->nama ?? 'Belum ditentukan';
                $dl   = $t->deadline ? $t->deadline->format('d/m/Y') : 'Belum ditentukan';
                $lines[] = "- [{$kode}] {$t->judul} | Kategori: {$t->jenis} | Unit: {$unit} | PIC: {$pic} | Progres: {$t->progres}% | Status: {$t->status} | Tenggat: {$dl}";
            }
        }

        if (!empty($staffLoad)) {
            $lines[] = "Beban Kerja Staff:";
            foreach ($staffLoad as $s) {
                $lines[] = "- {$s['nama']} ({$s['unit']}): {$s['aktif']} aktif, {$s['selesai']} selesai";
            }
        }

        return [
            'tasks'                => $tasks,
            'incoming'             => $incoming,
            'overdue'              => $overdue,
            'done'                 => $done,
            'active'               => $active,
            'staff_load'           => $staffLoad,
            'avg_progres'          => $avgProgres,
            'on_time_rate'         => $onTimeRate,
            'skor_kinerja'         => $skorKinerja,
            'predikat'             => $predikat,
            'absensi_hari_ini'     => $absensiHariIni,
            'rekap_absen_hari_ini' => $rekapAbsenHariIni,
            'summary_text'         => implode("\n", $lines),
        ];
    }

    // Menyiapkan dan mengolah data pendukung melalui metode buildSuggestions
    private function buildSuggestions(User $user, array $ctx, string $lastQuestion = ''): array
    {
        $q = mb_strtolower($lastQuestion);
        $suggestions = [];

        if (str_contains($q, 'terlambat') || str_contains($q, 'telat')) {
            if ($user->isAdmin() || $user->isKepala()) {
                $suggestions[] = 'Buat pesan pengingat PIC';
                $suggestions[] = 'Staff beban paling ringan';
            } else {
                $suggestions[] = 'Ringkasan tugas aktif saya';
            }
        } elseif (str_contains($q, 'absen') || str_contains($q, 'hadir')) {
            $suggestions[] = 'Ringkasan skor kinerja';
            $suggestions[] = 'Tugas terlambat saat ini';
        } elseif (str_contains($q, 'masuk') || str_contains($q, 'tiket') || str_contains($q, 'menunggu')) {
            if ($user->isAdmin() || $user->isKepala()) {
                $suggestions[] = 'Rekomendasi Staff penugasan';
                $suggestions[] = 'Tugas terlambat saat ini';
            }
        } elseif (str_contains($q, 'kinerja') || str_contains($q, 'skor') || str_contains($q, 'predikat')) {
            $suggestions[] = 'Status absensi hari ini';
            $suggestions[] = 'Laporan masuk terbaru';
        }

        if ($user->isPelapor()) {
            $defaults = [
                'Status tiket laporan saya',
                'Jumlah laporan selesai',
                'Laporan sedang diproses',
            ];
        } elseif ($user->isStaff() && !$user->isAdmin() && !$user->isKepala()) {
            $defaults = [
                $ctx['overdue']->isNotEmpty() ? 'Tugas terlambat saya' : 'Ringkasan tugas aktif saya',
                'Status absensi hari ini',
                'Skor kinerja saya',
            ];
        } else {
            $defaults = [];
            if ($ctx['incoming']->isNotEmpty()) {
                $defaults[] = 'Laporan masuk belum ditugaskan';
            }
            if ($ctx['overdue']->isNotEmpty()) {
                $defaults[] = 'Tugas terlambat dan PIC-nya';
            }
            $defaults[] = 'Status absensi hari ini';
            $defaults[] = 'Staff beban paling ringan';
            $defaults[] = 'Ringkasan skor kinerja';
        }

        $merged   = array_values(array_unique(array_merge($suggestions, $defaults)));
        $filtered = array_values(array_filter($merged, fn ($s) => mb_strtolower($s) !== $q));

        return array_slice($filtered, 0, 4);
    }

    // Menangani proses logika untuk fungsi localFallbackReply
    private function localFallbackReply(string $question, User $user, array $ctx): string
    {
        $q = mb_strtolower(trim($question));

        if (preg_match('/^(halo|hai|hi|hey|p|permisi|selamat\s+(pagi|siang|sore|malam)|assalamualaikum)/i', $q)) {
            $jam = (int) Carbon::now('Asia/Jakarta')->format('H');
            $sapaan = $jam < 11 ? 'pagi' : ($jam < 15 ? 'siang' : ($jam < 18 ? 'sore' : 'malam'));
            return "Halo, selamat {$sapaan} **{$user->nama}**! Ada yang mau kita obrolkan atau cek di SIMONTU hari ini?";
        }

        if (preg_match('/(ngobrol|obrol|curhat|cerita|bosan|bosen|capek|lelah|semangat|apa kabar|gimana kabar|lagi apa)/i', $q)) {
            return "Boleh banget, **{$user->nama}**! Cerita aja, lagi sibuk urus apa hari ini? Sambil santai, kalau butuh cek tugas, absensi, atau ide penyusunan laporan juga tinggal bilang ya.";
        }

        if (preg_match('/(siapa kamu|kamu siapa|nama kamu|tentang kamu|kamu bisa apa|bantuan|help|fitur)/i', $q)) {
            return "Saya **Asisten SIMONTU** untuk Universitas Darma Persada. Saya bisa diajak ngobrol santai sekaligus membantu kamu cek:\n"
                . "- Status tugas aktif, terlambat, dan laporan masuk\n"
                . "- Skor dan predikat monitoring kinerja\n"
                . "- Status absensi harian dan rekap kehadiran\n"
                . "- Rekomendasi beban kerja Staff dan draf pesan pengingat";
        }

        if (str_contains($q, 'terima kasih') || str_contains($q, 'makasih') || str_contains($q, 'thanks') || str_contains($q, 'oke') || str_contains($q, 'sip')) {
            return "Sama-sama, **{$user->nama}**! Kalau ada hal lain yang mau dicek atau didiskusikan, langsung tulis saja ya.";
        }

        if (str_contains($q, 'absen') || str_contains($q, 'hadir') || str_contains($q, 'izin') || str_contains($q, 'sakit') || str_contains($q, 'pulang')) {
            $abs = $ctx['absensi_hari_ini'];
            $rekap = $ctx['rekap_absen_hari_ini'];
            $parts = [];

            if ($abs) {
                $jamIn  = $abs->jam_masuk ? substr((string) $abs->jam_masuk, 0, 5) : '-';
                $jamOut = $abs->jam_pulang ? substr((string) $abs->jam_pulang, 0, 5) : 'belum absen pulang';
                $parts[] = "Absensi kamu hari ini: **{$abs->status}** (Masuk {$jamIn}, Pulang {$jamOut}, Durasi {$abs->durasi_kerja}).";
            } else {
                $parts[] = "Kamu belum tercatat melakukan absensi hari ini.";
            }

            if ($rekap) {
                $parts[] = "Rekap hari ini: **{$rekap['total']} karyawan** tercatat (Hadir: {$rekap['hadir']}, Terlambat: {$rekap['terlambat']}, Izin: {$rekap['izin']}, Sakit: {$rekap['sakit']}).";
            }

            return implode("\n\n", $parts);
        }

        if (str_contains($q, 'pengingat') || str_contains($q, 'ingatkan')) {
            if ($ctx['overdue']->isEmpty()) {
                return "Saat ini tidak ada tugas yang terlambat, jadi belum perlu kirim pesan pengingat.";
            }
            $first = $ctx['overdue']->first();
            $pic   = $first->pic->nama ?? 'Rekan Staff';
            return "Ini draf pesan pengingat yang bisa langsung kamu pakai:\n\n"
                . "\"Yth. {$pic}, mohon pembaruan progres untuk tugas **{$first->judul}** (progres {$first->progres}%) yang telah melewati tenggat di Task Manager SIMONTU. Terima kasih.\"";
        }

        if (str_contains($q, 'kinerja') || str_contains($q, 'skor') || str_contains($q, 'nilai') || str_contains($q, 'predikat') || str_contains($q, 'evaluasi') || str_contains($q, 'rumus')) {
            return "Ringkasan kinerja **{$user->nama} ({$user->role_name} - {$user->satker_kode})**:\n"
                . "- Total Tugas: **{$ctx['tasks']->count()}** ({$ctx['done']->count()} selesai, {$ctx['overdue']->count()} terlambat)\n"
                . "- Rata-rata Progres: **{$ctx['avg_progres']}%**\n"
                . "- Ketepatan Waktu: **{$ctx['on_time_rate']}%**\n"
                . "- Skor Kinerja: **{$ctx['skor_kinerja']}** (Predikat **{$ctx['predikat']}**)";
        }

        if (str_contains($q, 'terlambat') || str_contains($q, 'telat') || str_contains($q, 'overdue')) {
            if ($ctx['overdue']->isEmpty()) {
                return "Aman! Tidak ada tugas yang berstatus terlambat saat ini.";
            }
            $list = $ctx['overdue']->map(function ($t) {
                $dl = $t->deadline ? $t->deadline->format('d/m/Y') : '-';
                return "- **{$t->judul}** (PIC: " . ($t->pic->nama ?? '-') . ", Progres: {$t->progres}%, Tenggat: {$dl})";
            })->implode("\n");

            return "Terdapat **{$ctx['overdue']->count()} tugas terlambat**:\n{$list}";
        }

        if (str_contains($q, 'masuk') || str_contains($q, 'menunggu') || str_contains($q, 'tiket')) {
            if ($user->isPelapor()) {
                if ($ctx['tasks']->isEmpty()) {
                    return "Belum ada laporan yang kamu kirimkan sejauh ini.";
                }
                $list = $ctx['tasks']->take(5)->map(fn ($t) => "- **" . ($t->kode_tiket ?? 'TKT-' . $t->id) . "**: {$t->judul} ({$t->status}, {$t->progres}%)")->implode("\n");
                return "Status tiket laporan kamu:\n{$list}";
            }

            if ($ctx['incoming']->isEmpty()) {
                return "Tidak ada laporan masuk yang menunggu penugasan saat ini.";
            }
            $list = $ctx['incoming']->map(fn ($t) => "- **" . ($t->kode_tiket ?? 'TKT-' . $t->id) . "**: {$t->judul} (" . ($t->targetSatker->kode_satker ?? '-') . ")")->implode("\n");
            return "Ada **{$ctx['incoming']->count()} laporan masuk** menunggu penugasan:\n{$list}";
        }

        if (str_contains($q, 'rekomendasi') || str_contains($q, 'siapa') || str_contains($q, 'beban') || str_contains($q, 'staff') || str_contains($q, 'pic')) {
            if (empty($ctx['staff_load'])) {
                return "Data beban kerja Staff tersedia untuk Admin dan Kepala Unit.";
            }
            $top  = array_slice($ctx['staff_load'], 0, 3);
            $list = collect($top)->map(fn ($s) => "- **{$s['nama']}** ({$s['unit']}): {$s['aktif']} aktif, {$s['selesai']} selesai")->implode("\n");
            return "Staff dengan beban tugas aktif paling ringan:\n{$list}";
        }

        if (str_contains($q, 'ringkasan') || str_contains($q, 'status') || str_contains($q, 'rekap') || str_contains($q, 'tugas')) {
            return "Ringkasan **{$user->nama}** ({$user->role_name} - {$user->satker_kode}):\n"
                . "- Total Tugas: **{$ctx['tasks']->count()}**\n"
                . "- Selesai: **{$ctx['done']->count()}**\n"
                . "- Aktif: **{$ctx['active']->count()}**\n"
                . "- Menunggu Penugasan: **{$ctx['incoming']->count()}**\n"
                . "- Terlambat: **{$ctx['overdue']->count()}**\n"
                . "- Skor Kinerja: **{$ctx['skor_kinerja']}** (Predikat **{$ctx['predikat']}**)";
        }

        $matchedTasks = $ctx['tasks']->filter(function ($t) use ($q) {
            $judul = mb_strtolower((string) $t->judul);
            $pic   = mb_strtolower((string) ($t->pic->nama ?? ''));
            $kode  = mb_strtolower((string) ($t->kode_tiket ?? ''));
            return ($kode !== '' && str_contains($q, $kode))
                || ($pic !== '' && str_contains($q, $pic))
                || (mb_strlen($q) >= 3 && str_contains($judul, $q));
        })->take(5);

        if ($matchedTasks->isNotEmpty()) {
            $list = $matchedTasks->map(fn ($t) => "- **{$t->judul}** (PIC: " . ($t->pic->nama ?? 'Belum ditentukan') . ", {$t->progres}%, {$t->status})")->implode("\n");
            return "Hasil pencarian tugas:\n{$list}";
        }

        return "Siap, **{$user->nama}**! Saya bisa bantu cek tugas, laporan masuk, skor kinerja, atau absensi hari ini. Mau cek yang mana dulu?";
    }
}