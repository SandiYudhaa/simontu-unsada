<?php

namespace App\Http\Controllers;

use App\Models\{Task, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Http, Log};

/**
 * Controller Asisten AI SIMONTU UNSADA.
 * Mengelola percakapan multi-arah berbasis data basis data dan panduan sistem.
 */
class AiAssistantController extends Controller
{
    /**
     * Memproses pesan pengguna dan mengembalikan balasan beserta rekomendasi pertanyaan.
     */
    public function chat(Request $request)
    {
        $data = $request->validate([
            'message'        => 'required|string|max:1000',
            'history'        => 'nullable|array|max:10',
            'history.*.role' => 'required_with:history|in:user,assistant',
            'history.*.text' => 'required_with:history|string|max:1000',
        ]);

        Task::syncOverdueTasks();

        $user     = Auth::user()->loadMissing('roleUser.role', 'roleUser.satker');
        $question = trim($data['message']);
        $history  = $data['history'] ?? [];
        $context  = $this->buildContextData($user);

        $apiKey = trim((string) (config('services.gemini.key') ?? env('GEMINI_API_KEY', '')));
        $model  = trim((string) (config('services.gemini.model') ?? env('GEMINI_MODEL', 'gemini-2.5-flash')));

        // Memanggil Gemini API jika kunci API sudah diatur di file .env
        if ($apiKey !== '') {
            $geminiReply = $this->askGemini($apiKey, $model, $user, $context, $history, $question);

            if ($geminiReply !== null) {
                return response()->json([
                    'reply'       => $geminiReply,
                    'mode'        => 'gemini',
                    'suggestions' => $this->buildSuggestions($user, $context, $question),
                ]);
            }
        }

        // Mode lokal otomatis jika offline atau kunci API belum aktif
        return response()->json([
            'reply'       => $this->localFallbackReply($question, $user, $context),
            'mode'        => 'lokal',
            'suggestions' => $this->buildSuggestions($user, $context, $question),
        ]);
    }

    /**
     * Mengirimkan riwayat obrolan dan konteks data sistem ke Gemini API.
     */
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
                "Anda adalah Asisten AI resmi SIMONTU UNSADA (Sistem Monitoring Kinerja dan Manajemen Tugas Karyawan Universitas Darma Persada).",
                "Jawab dalam bahasa Indonesia yang baku, ramah, ringkas, dan jelas.",
                "Gunakan hanya angka, nama petugas, dan daftar tugas yang tercantum pada data konteks di bawah ini. Jangan mengarang data.",
                "",
                "Panduan Fitur Aplikasi SIMONTU UNSADA:",
                "- Dashboard: ringkasan KPI total tugas, tugas selesai, sedang diproses, ketepatan waktu, dan 5 penugasan terkini.",
                "- Task Manager: membuat tugas baru, menugaskan laporan masuk ke Staff, meneruskan tiket ke unit lain (kosongkan PIC lalu pilih Unit Tujuan), memperbarui progres 4 tahap melalui tombol Update Progres (Tahap 1 sampai Tahap 4 masing-masing 25%), dan ekspor CSV.",
                "- Monitoring Kinerja: rekap nilai kinerja dengan rumus 60% rata-rata progres + 40% ketepatan waktu (Predikat A >= 85, B >= 70, C >= 55, D < 55) serta tombol Cetak Laporan Kinerja PDF.",
                "- Master Data (khusus Admin): kelola Pengguna (termasuk tombol Aktifkan akun baru), Hak Akses, dan Unit.",
                "- Portal Pelapor: mengirimkan laporan kendala ke unit tujuan dan memantau progres berdasarkan kode tiket.",
                "",
                "Identitas Pengguna Aktif:",
                "- Nama: {$user->nama}",
                "- Peran: {$user->role_name}",
                "- Unit: {$user->satker_kode}",
                "",
                "Data Aktual Sistem Saat Ini:",
                $context['summary_text'],
            ]);

            $contents = [];
            foreach (array_slice($history, -8) as $item) {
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

            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

            $http = Http::withHeaders([
                'x-goog-api-key' => $apiKey,
                'Content-Type'   => 'application/json',
            ])->timeout(25);

            // Menghindari kendala sertifikat SSL lokal pada XAMPP Windows
            if (app()->isLocal()) {
                $http = $http->withoutVerifying();
            }

            $response = $http->post($url, [
                'system_instruction' => [
                    'parts' => [['text' => $systemInstruction]],
                ],
                'contents' => $contents,
                'generationConfig' => [
                    'temperature'     => 0.5,
                    'maxOutputTokens' => 700,
                ],
            ]);

            if ($response->successful()) {
                $reply = data_get($response->json(), 'candidates.0.content.parts.0.text');
                if (!empty($reply)) {
                    return trim($reply);
                }
            } else {
                Log::warning('Gemini API mengembalikan status non-200', [
                    'status' => $response->status(),
                    'body'   => mb_substr($response->body(), 0, 300),
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Koneksi Gemini API gagal, beralih ke mode lokal', [
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }

    /**
     * Menyusun ringkasan data tugas, metrik kinerja, dan beban kerja Staff sesuai peran.
     */
    private function buildContextData(User $user): array
    {
        $query = Task::with(['pic', 'targetSatker'])->latest('id');

        if ($user->isPelapor()) {
            $query->where('pelapor_user_id', $user->id);
        } elseif ($user->isStaff()) {
            $query->where('pic_user_id', $user->id);
        } elseif ($user->isKepala()) {
            $satkerId = $user->satker_id;
            $query->where(function ($sub) use ($satkerId) {
                $sub->where('target_satker_id', $satkerId)
                    ->orWhereHas('pic.roleUser', fn ($r) => $r->where('satker_id', $satkerId));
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
        if ($user->isAdmin() || $user->isKepala()) {
            $staffUsers = User::with(['roleUser.role', 'roleUser.satker', 'tasks'])
                ->where('status', 'Aktif')
                ->get()
                ->filter(function ($u) use ($user) {
                    if (!$u->isStaff()) {
                        return false;
                    }
                    if ($user->isKepala()) {
                        return (int) $u->satker_id === (int) $user->satker_id;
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

        $lines = [
            "Ringkasan Statistik: Total {$tasks->count()} data (Selesai: {$done->count()}, Sedang Diproses/Pending: {$active->count()}, Menunggu Penugasan: {$incoming->count()}, Terlambat: {$overdue->count()}).",
            "Metrik Kinerja: Rata-rata Progres {$avgProgres}%, Ketepatan Waktu {$onTimeRate}%, Skor Kinerja {$skorKinerja} (Predikat {$predikat}).",
        ];

        if ($incoming->isNotEmpty()) {
            $lines[] = "Laporan Masuk (Belum Ditugaskan):";
            foreach ($incoming->take(8) as $t) {
                $kode = $t->kode_tiket ?? 'TKT-' . $t->id;
                $unit = $t->targetSatker->kode_satker ?? '-';
                $lines[] = "- [{$kode}] {$t->judul} | Unit Tujuan: {$unit} | Lokasi: " . ($t->lokasi ?? '-');
            }
        }

        if ($overdue->isNotEmpty()) {
            $lines[] = "Daftar Tugas Terlambat:";
            foreach ($overdue->take(8) as $t) {
                $dl = $t->deadline ? $t->deadline->format('d/m/Y') : '-';
                $lines[] = "- {$t->judul} | PIC: " . ($t->pic->nama ?? '-') . " | Progres: {$t->progres}% | Tenggat: {$dl}";
            }
        }

        if ($tasks->isNotEmpty()) {
            $lines[] = "Daftar Penugasan Terbaru:";
            foreach ($tasks->take(12) as $t) {
                $kode = $t->kode_tiket ?? 'TKT-' . $t->id;
                $unit = $t->targetSatker->kode_satker ?? '-';
                $pic  = $t->pic->nama ?? 'Belum ditentukan';
                $dl   = $t->deadline ? $t->deadline->format('d/m/Y') : 'Belum ditentukan';
                $lines[] = "- [{$kode}] {$t->judul} | Kategori: {$t->jenis} | Unit: {$unit} | PIC: {$pic} | Progres: {$t->progres}% | Status: {$t->status} | Tenggat: {$dl}";
            }
        }

        if (!empty($staffLoad)) {
            $lines[] = "Beban Kerja Aktif Staff (dari paling ringan):";
            foreach ($staffLoad as $s) {
                $lines[] = "- {$s['nama']} ({$s['unit']}): {$s['aktif']} tugas aktif, {$s['selesai']} selesai";
            }
        }

        return [
            'tasks'        => $tasks,
            'incoming'     => $incoming,
            'overdue'      => $overdue,
            'done'         => $done,
            'active'       => $active,
            'staff_load'   => $staffLoad,
            'avg_progres'  => $avgProgres,
            'on_time_rate' => $onTimeRate,
            'skor_kinerja' => $skorKinerja,
            'predikat'     => $predikat,
            'summary_text' => implode("\n", $lines),
        ];
    }

    /**
     * Menghasilkan rekomendasi pertanyaan lanjutan sesuai peran dan konteks obrolan.
     */
    private function buildSuggestions(User $user, array $ctx, string $lastQuestion = ''): array
    {
        $q = mb_strtolower($lastQuestion);
        $suggestions = [];

        if (str_contains($q, 'terlambat') || str_contains($q, 'telat')) {
            if ($user->isAdmin() || $user->isKepala()) {
                $suggestions[] = 'Buatkan pesan pengingat untuk PIC yang terlambat';
                $suggestions[] = 'Siapa Staff dengan beban tugas paling ringan?';
            } else {
                $suggestions[] = 'Bagaimana cara memperbarui progres tugas 4 tahap?';
            }
        } elseif (str_contains($q, 'masuk') || str_contains($q, 'tiket') || str_contains($q, 'menunggu')) {
            if ($user->isAdmin() || $user->isKepala()) {
                $suggestions[] = 'Rekomendasi Staff untuk laporan masuk';
                $suggestions[] = 'Cara meneruskan laporan ke unit lain';
            }
        } elseif (str_contains($q, 'kinerja') || str_contains($q, 'skor') || str_contains($q, 'predikat')) {
            $suggestions[] = 'Ringkasan evaluasi kinerja untuk laporan pimpinan';
            $suggestions[] = 'Tugas mana saja yang terlambat saat ini?';
        }

        if ($user->isPelapor()) {
            $defaults = [
                'Status tiket laporan saya saat ini',
                'Cara mengirim laporan kendala baru',
                'Berapa laporan saya yang sudah selesai?',
            ];
        } elseif ($user->isStaff()) {
            $defaults = [
                $ctx['overdue']->isNotEmpty()
                    ? 'Tugas terlambat yang perlu diprioritaskan'
                    : 'Ringkasan tugas aktif dan tenggat saya',
                'Nilai dan predikat kinerja saya saat ini',
                'Cara memperbarui progres 4 tahap di Task Manager',
            ];
        } else {
            $defaults = [];
            if ($ctx['incoming']->isNotEmpty()) {
                $defaults[] = 'Daftar laporan masuk yang belum ditugaskan';
            }
            if ($ctx['overdue']->isNotEmpty()) {
                $defaults[] = 'Tugas terlambat beserta nama PIC-nya';
            }
            $defaults[] = 'Rekomendasi Staff dengan beban paling ringan';
            $defaults[] = 'Ringkasan skor kinerja dan ketepatan waktu';
        }

        $merged   = array_values(array_unique(array_merge($suggestions, $defaults)));
        $filtered = array_values(array_filter($merged, fn ($s) => mb_strtolower($s) !== $q));

        return array_slice($filtered, 0, 3);
    }

    /**
     * Menghasilkan jawaban langsung dari basis data jika mode lokal aktif.
     */
    private function localFallbackReply(string $question, User $user, array $ctx): string
    {
        $q = mb_strtolower($question);

        if (preg_match('/^(halo|hai|hi|selamat\s+(pagi|siang|sore|malam)|assalamualaikum)/i', $q)) {
            return "Halo, {$user->nama}. Saya Asisten AI SIMONTU UNSADA. Anda dapat menanyakan kondisi penugasan, laporan masuk, tugas terlambat, skor kinerja, maupun panduan fitur aplikasi.";
        }

        if (str_contains($q, 'terima kasih') || str_contains($q, 'makasih') || str_contains($q, 'thanks')) {
            return "Sama-sama, {$user->nama}. Silakan ajukan pertanyaan lain apabila diperlukan.";
        }

        // Draf pesan pengingat PIC terlambat
        if (str_contains($q, 'pengingat') || str_contains($q, 'ingatkan')) {
            if ($ctx['overdue']->isEmpty()) {
                return "Saat ini tidak ada tugas terlambat sehingga belum perlu mengirimkan pesan pengingat.";
            }
            $first = $ctx['overdue']->first();
            $pic   = $first->pic->nama ?? 'Rekan Staff';
            return "Berikut contoh pesan pengingat yang dapat dikirimkan:\n\n"
                . "\"Yth. {$pic}, mohon tindak lanjut dan pembaruan progres pada tugas **{$first->judul}** (progres saat ini {$first->progres}%) yang telah melewati tenggat waktu. Mohon segera diperbarui melalui menu Task Manager SIMONTU UNSADA. Terima kasih.\"";
        }

        // Kinerja, skor, predikat, atau evaluasi laporan pimpinan
        if (str_contains($q, 'kinerja') || str_contains($q, 'skor') || str_contains($q, 'nilai') || str_contains($q, 'predikat') || str_contains($q, 'evaluasi') || str_contains($q, 'rumus')) {
            return "Ringkasan kinerja ruang lingkup **{$user->nama} ({$user->role_name} - {$user->satker_kode})**:\n"
                . "- Total Tugas: **{$ctx['tasks']->count()}** ({$ctx['done']->count()} selesai, {$ctx['overdue']->count()} terlambat)\n"
                . "- Rata-rata Progres: **{$ctx['avg_progres']}%**\n"
                . "- Ketepatan Waktu: **{$ctx['on_time_rate']}%**\n"
                . "- Skor Kinerja: **{$ctx['skor_kinerja']}** (Predikat **{$ctx['predikat']}**)\n\n"
                . "Rumus penilaian: **60% rata-rata progres + 40% ketepatan waktu**. Untuk mengunduh laporan resminya, buka menu **Monitoring Kinerja** lalu klik **Cetak Laporan Kinerja PDF**.";
        }

        // Tugas terlambat
        if (str_contains($q, 'terlambat') || str_contains($q, 'telat') || str_contains($q, 'overdue')) {
            if ($ctx['overdue']->isEmpty()) {
                return "Saat ini tidak ada tugas yang berstatus terlambat pada ruang lingkup Anda.";
            }
            $list = $ctx['overdue']->map(function ($t) {
                $dl = $t->deadline ? $t->deadline->format('d/m/Y') : '-';
                return "- **{$t->judul}** (PIC: " . ($t->pic->nama ?? '-') . ", Progres: {$t->progres}%, Tenggat: {$dl})";
            })->implode("\n");

            return "Terdapat **{$ctx['overdue']->count()} tugas terlambat** saat ini:\n{$list}";
        }

        // Laporan masuk / tiket
        if (str_contains($q, 'masuk') || str_contains($q, 'menunggu') || str_contains($q, 'tiket')) {
            if ($user->isPelapor()) {
                if ($ctx['tasks']->isEmpty()) {
                    return "Anda belum mengirimkan laporan. Silakan isi formulir pada Portal Pelapor untuk membuat tiket baru.";
                }
                $list = $ctx['tasks']->take(5)->map(fn ($t) => "- **" . ($t->kode_tiket ?? 'TKT-' . $t->id) . "** — {$t->judul} (Status: {$t->status}, Progres: {$t->progres}%)")->implode("\n");
                return "Berikut status tiket laporan Anda:\n{$list}";
            }

            if ($ctx['incoming']->isEmpty()) {
                return "Tidak ada laporan masuk yang menunggu penugasan saat ini.";
            }
            $list = $ctx['incoming']->map(fn ($t) => "- **" . ($t->kode_tiket ?? 'TKT-' . $t->id) . "** — {$t->judul} (Unit: " . ($t->targetSatker->kode_satker ?? '-') . ")")->implode("\n");
            return "Ada **{$ctx['incoming']->count()} laporan masuk** yang menunggu penugasan:\n{$list}\nBuka menu **Task Manager** untuk menugaskan ke Staff atau meneruskan ke unit lain.";
        }

        // Rekomendasi Staff
        if (str_contains($q, 'rekomendasi') || str_contains($q, 'siapa') || str_contains($q, 'beban') || str_contains($q, 'staff') || str_contains($q, 'pic')) {
            if (empty($ctx['staff_load'])) {
                return "Data rekomendasi penugasan Staff hanya tersedia untuk peran Admin dan Kepala Unit.";
            }
            $top  = array_slice($ctx['staff_load'], 0, 3);
            $list = collect($top)->map(fn ($s) => "- **{$s['nama']}** ({$s['unit']}) — {$s['aktif']} tugas aktif, {$s['selesai']} selesai")->implode("\n");
            return "Rekomendasi Staff dengan beban tugas aktif paling ringan saat ini:\n{$list}";
        }

        // Panduan penggunaan aplikasi
        if (str_contains($q, 'cara') || str_contains($q, 'panduan') || str_contains($q, 'tutorial') || str_contains($q, 'pdf') || str_contains($q, 'csv') || str_contains($q, 'teruskan')) {
            return "Panduan singkat fitur utama SIMONTU UNSADA:\n"
                . "- **Penugasan / Teruskan Unit**: buka **Task Manager**, pilih Staff pada panel Laporan Masuk (atau pilih *Teruskan Unit Saja* untuk memindahkan ke unit lain).\n"
                . "- **Update Progres**: buka **Task Manager**, klik **Update Progres**, lalu centang Tahap 1 sampai Tahap 4 (25% per tahap).\n"
                . "- **Ekspor Laporan**: klik **Export CSV** di Task Manager atau **Cetak Laporan Kinerja PDF** di menu **Monitoring Kinerja**.\n"
                . "- **Aktivasi Pengguna (Admin)**: buka **Master Data > Pengguna** lalu klik tombol **Aktifkan**.";
        }

        // Pencarian kata kunci pada judul tugas, kode tiket, atau PIC
        $matchedTasks = $ctx['tasks']->filter(function ($t) use ($q) {
            $judul = mb_strtolower((string) $t->judul);
            $pic   = mb_strtolower((string) ($t->pic->nama ?? ''));
            $kode  = mb_strtolower((string) ($t->kode_tiket ?? ''));
            return ($kode !== '' && str_contains($q, $kode))
                || ($pic !== '' && str_contains($q, $pic))
                || str_contains($judul, $q);
        })->take(5);

        if ($matchedTasks->isNotEmpty()) {
            $list = $matchedTasks->map(fn ($t) => "- **{$t->judul}** (PIC: " . ($t->pic->nama ?? 'Belum ditentukan') . ", Progres: {$t->progres}%, Status: {$t->status})")->implode("\n");
            return "Berikut data penugasan yang sesuai dengan pencarian Anda:\n{$list}";
        }

        return "Ringkasan data SIMONTU untuk **{$user->nama}** ({$user->role_name} - {$user->satker_kode}):\n"
            . "- Total Tugas: **{$ctx['tasks']->count()}**\n"
            . "- Selesai: **{$ctx['done']->count()}**\n"
            . "- Sedang Diproses: **{$ctx['active']->count()}**\n"
            . "- Menunggu Penugasan: **{$ctx['incoming']->count()}**\n"
            . "- Terlambat: **{$ctx['overdue']->count()}**\n"
            . "- Skor Kinerja: **{$ctx['skor_kinerja']}** (Predikat **{$ctx['predikat']}**)";
    }
}