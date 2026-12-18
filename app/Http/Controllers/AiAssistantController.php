<?php

namespace App\Http\Controllers;

use App\Models\{Task, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Http, Log};

class AiAssistantController extends Controller
{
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

        return response()->json([
            'reply'       => $this->localFallbackReply($question, $user, $context),
            'mode'        => 'lokal',
            'suggestions' => $this->buildSuggestions($user, $context, $question),
        ]);
    }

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
                "Jawab dalam bahasa Indonesia yang ringkas, jelas, dan langsung ke inti.",
                "Gunakan hanya data dari konteks berikut. Jangan mengarang angka atau nama.",
                "",
                "Modul SIMONTU UNSADA:",
                "- Dashboard: ringkasan KPI tugas dan ketepatan waktu.",
                "- Task Manager: penugasan laporan, pembaruan progres 4 tahap (25% per tahap), dan ekspor CSV.",
                "- Monitoring Kinerja: skor 60% rata-rata progres + 40% ketepatan waktu (A >= 85, B >= 70, C >= 55, D < 55) serta cetak PDF.",
                "- Absensi: absen masuk/pulang, pengajuan izin/sakit, serta rekap Harian, Bulanan, dan Tahunan.",
                "- Master Data (Admin): Pengguna, Role, dan Unit.",
                "- Portal Pelapor: pengajuan dan pelacakan laporan berdasarkan kode tiket.",
                "",
                "Pengguna Aktif:",
                "- Nama: {$user->nama}",
                "- Peran: {$user->role_name}",
                "- Unit: {$user->satker_kode}",
                "",
                "Data Aktual:",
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
                Log::warning('Gemini API non-200', [
                    'status' => $response->status(),
                    'body'   => mb_substr($response->body(), 0, 300),
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Gemini API fallback ke mode lokal', [
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }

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
            "Statistik: Total {$tasks->count()} tugas (Selesai: {$done->count()}, Aktif: {$active->count()}, Menunggu Penugasan: {$incoming->count()}, Terlambat: {$overdue->count()}).",
            "Kinerja: Rata-rata Progres {$avgProgres}%, Ketepatan Waktu {$onTimeRate}%, Skor {$skorKinerja} (Predikat {$predikat}).",
        ];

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

    private function buildSuggestions(User $user, array $ctx, string $lastQuestion = ''): array
    {
        $q = mb_strtolower($lastQuestion);
        $suggestions = [];

        if (str_contains($q, 'terlambat') || str_contains($q, 'telat')) {
            if ($user->isAdmin() || $user->isKepala()) {
                $suggestions[] = 'Buat pesan pengingat PIC terlambat';
                $suggestions[] = 'Staff dengan beban paling ringan';
            } else {
                $suggestions[] = 'Ringkasan tugas aktif saya';
            }
        } elseif (str_contains($q, 'masuk') || str_contains($q, 'tiket') || str_contains($q, 'menunggu')) {
            if ($user->isAdmin() || $user->isKepala()) {
                $suggestions[] = 'Rekomendasi Staff untuk laporan masuk';
                $suggestions[] = 'Tugas terlambat saat ini';
            }
        } elseif (str_contains($q, 'kinerja') || str_contains($q, 'skor') || str_contains($q, 'predikat')) {
            $suggestions[] = 'Tugas terlambat saat ini';
            $suggestions[] = 'Ringkasan laporan masuk';
        }

        if ($user->isPelapor()) {
            $defaults = [
                'Status tiket laporan saya',
                'Jumlah laporan selesai',
                'Laporan yang sedang diproses',
            ];
        } elseif ($user->isStaff()) {
            $defaults = [
                $ctx['overdue']->isNotEmpty()
                    ? 'Tugas terlambat saya'
                    : 'Ringkasan tugas aktif saya',
                'Skor dan predikat kinerja saya',
                'Tugas yang mendekati tenggat',
            ];
        } else {
            $defaults = [];
            if ($ctx['incoming']->isNotEmpty()) {
                $defaults[] = 'Laporan masuk belum ditugaskan';
            }
            if ($ctx['overdue']->isNotEmpty()) {
                $defaults[] = 'Tugas terlambat dan PIC-nya';
            }
            $defaults[] = 'Staff dengan beban paling ringan';
            $defaults[] = 'Ringkasan skor kinerja';
        }

        $merged   = array_values(array_unique(array_merge($suggestions, $defaults)));
        $filtered = array_values(array_filter($merged, fn ($s) => mb_strtolower($s) !== $q));

        return array_slice($filtered, 0, 3);
    }

    private function localFallbackReply(string $question, User $user, array $ctx): string
    {
        $q = mb_strtolower($question);

        if (preg_match('/^(halo|hai|hi|selamat\s+(pagi|siang|sore|malam)|assalamualaikum)/i', $q)) {
            return "Halo, {$user->nama}. Ada data tugas, kinerja, atau laporan yang ingin dicek?";
        }

        if (str_contains($q, 'terima kasih') || str_contains($q, 'makasih') || str_contains($q, 'thanks')) {
            return "Sama-sama, {$user->nama}.";
        }

        if (str_contains($q, 'pengingat') || str_contains($q, 'ingatkan')) {
            if ($ctx['overdue']->isEmpty()) {
                return "Tidak ada tugas terlambat saat ini.";
            }
            $first = $ctx['overdue']->first();
            $pic   = $first->pic->nama ?? 'Rekan Staff';
            return "Draf pengingat:\n\n"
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
                return "Tidak ada tugas yang berstatus terlambat saat ini.";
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
                    return "Belum ada laporan yang dikirimkan.";
                }
                $list = $ctx['tasks']->take(5)->map(fn ($t) => "- **" . ($t->kode_tiket ?? 'TKT-' . $t->id) . "** — {$t->judul} ({$t->status}, {$t->progres}%)")->implode("\n");
                return "Status tiket laporan Anda:\n{$list}";
            }

            if ($ctx['incoming']->isEmpty()) {
                return "Tidak ada laporan masuk yang menunggu penugasan.";
            }
            $list = $ctx['incoming']->map(fn ($t) => "- **" . ($t->kode_tiket ?? 'TKT-' . $t->id) . "** — {$t->judul} (" . ($t->targetSatker->kode_satker ?? '-') . ")")->implode("\n");
            return "Ada **{$ctx['incoming']->count()} laporan masuk** menunggu penugasan:\n{$list}";
        }

        if (str_contains($q, 'rekomendasi') || str_contains($q, 'siapa') || str_contains($q, 'beban') || str_contains($q, 'staff') || str_contains($q, 'pic')) {
            if (empty($ctx['staff_load'])) {
                return "Data beban kerja Staff tersedia untuk Admin dan Kepala Unit.";
            }
            $top  = array_slice($ctx['staff_load'], 0, 3);
            $list = collect($top)->map(fn ($s) => "- **{$s['nama']}** ({$s['unit']}) — {$s['aktif']} aktif, {$s['selesai']} selesai")->implode("\n");
            return "Staff dengan beban tugas aktif paling ringan:\n{$list}";
        }

        $matchedTasks = $ctx['tasks']->filter(function ($t) use ($q) {
            $judul = mb_strtolower((string) $t->judul);
            $pic   = mb_strtolower((string) ($t->pic->nama ?? ''));
            $kode  = mb_strtolower((string) ($t->kode_tiket ?? ''));
            return ($kode !== '' && str_contains($q, $kode))
                || ($pic !== '' && str_contains($q, $pic))
                || str_contains($judul, $q);
        })->take(5);

        if ($matchedTasks->isNotEmpty()) {
            $list = $matchedTasks->map(fn ($t) => "- **{$t->judul}** (PIC: " . ($t->pic->nama ?? 'Belum ditentukan') . ", {$t->progres}%, {$t->status})")->implode("\n");
            return "Hasil pencarian tugas:\n{$list}";
        }

        return "Ringkasan **{$user->nama}** ({$user->role_name} - {$user->satker_kode}):\n"
            . "- Total Tugas: **{$ctx['tasks']->count()}**\n"
            . "- Selesai: **{$ctx['done']->count()}**\n"
            . "- Aktif: **{$ctx['active']->count()}**\n"
            . "- Menunggu Penugasan: **{$ctx['incoming']->count()}**\n"
            . "- Terlambat: **{$ctx['overdue']->count()}**\n"
            . "- Skor Kinerja: **{$ctx['skor_kinerja']}** (Predikat **{$ctx['predikat']}**)";
    }
}