<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'actor_name',
        'actor_role',
        'aktivitas',
        'modul',
        'objek',
        'rincian',
        'ip_address',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Catat aktivitas pengguna secara aman (tidak mengganggu proses utama jika gagal).
     */
    public static function record(
        string $aktivitas,
        string $modul,
        string $rincian,
        ?string $objek = null,
        ?User $actor = null
    ): void {
        try {
            $user = $actor ?? Auth::user();
            $actorName = $user?->nama ?: 'Sistem';
            $actorRole = $user ? ($user->role_name ?: null) : null;

            $ip = null;
            if (function_exists('request') && request()) {
                $forwarded = request()->header('X-Forwarded-For');
                if ($forwarded) {
                    $ip = trim(explode(',', $forwarded)[0]);
                } else {
                    $ip = request()->ip();
                }
            }

            self::create([
                'user_id'    => $user?->id,
                'actor_name' => mb_substr($actorName, 0, 150),
                'actor_role' => $actorRole ? mb_substr($actorRole, 0, 80) : null,
                'aktivitas'  => mb_substr($aktivitas, 0, 60),
                'modul'      => mb_substr($modul, 0, 80),
                'objek'      => $objek ? mb_substr($objek, 0, 180) : null,
                'rincian'    => $rincian,
                'ip_address' => $ip ? mb_substr($ip, 0, 45) : null,
                'created_at' => now('Asia/Jakarta'),
            ]);
        } catch (\Throwable $e) {
            // Abaikan error logging agar transaksi utama tetap berjalan normal
        }
    }
}