<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Task extends Model
{
    protected $fillable = [
        'tanggal', 'jenis', 'sub_kategori', 'judul', 'deskripsi', 'lokasi',
        'target_satker_id', 'kode_tiket', 'pic_user_id', 'pelapor_user_id',
        'instansi_pelapor', 'deadline', 'prioritas', 'poin', 'progres', 'status',
        'completed_date', 'catatan', 'foto_keluhan', 'berkas_pendukung', 'berkas_pendukung_nama', 'foto_selesai', 'dibaca_at',
    ];

    protected $casts = [
        'tanggal'        => 'date',
        'deadline'       => 'date',
        'completed_date' => 'date',
        'dibaca_at'      => 'datetime',
        'progres'        => 'integer',
        'poin'           => 'integer',
    ];

    protected $appends = ['foto_keluhan_url', 'berkas_pendukung_url', 'foto_selesai_url', 'pic_names', 'poin_per_pic'];

    public function getFotoKeluhanUrlAttribute(): ?string
    {
        return $this->foto_keluhan ? asset('storage/' . ltrim($this->foto_keluhan, '/')) : null;
    }

    public function getBerkasPendukungUrlAttribute(): ?string
    {
        return $this->berkas_pendukung ? asset('storage/' . ltrim($this->berkas_pendukung, '/')) : null;
    }

    public function getFotoSelesaiUrlAttribute(): ?string
    {
        return $this->foto_selesai ? asset('storage/' . ltrim($this->foto_selesai, '/')) : null;
    }

    public function targetSatker()
    {
        return $this->belongsTo(Satker::class, 'target_satker_id');
    }

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'pelapor_user_id');
    }

    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_user_id');
    }

    public function pics()
    {
        return $this->belongsToMany(User::class, 'task_pics', 'task_id', 'user_id')->withTimestamps();
    }

    public function allPics(): Collection
    {
        $list = $this->relationLoaded('pics') ? $this->pics : $this->pics()->get();
        if ($list->isNotEmpty()) {
            return $list;
        }
        if ($this->pic) {
            return collect([$this->pic]);
        }
        return collect();
    }

    public function picIds(): array
    {
        $ids = $this->allPics()->pluck('id')->map(fn ($id) => (int) $id)->unique()->values()->all();
        if (empty($ids) && $this->pic_user_id) {
            return [(int) $this->pic_user_id];
        }
        return $ids;
    }

    public function hasPic(int $userId): bool
    {
        return in_array($userId, $this->picIds(), true);
    }

    public function getPicNamesAttribute(): string
    {
        $names = $this->allPics()->pluck('nama')->filter()->values()->all();
        return !empty($names) ? implode(', ', $names) : 'Belum ditugaskan';
    }

    public function getPoinPerPicAttribute(): float
    {
        $base = (int) ($this->poin ?? 10);
        $count = max(1, count($this->picIds()));
        return round($base / $count, 1);
    }

    public static function syncOverdueTasks(): int
    {
        return static::whereNotIn('status', ['Selesai', 'Terlambat', 'Menunggu Penugasan'])
            ->whereNotNull('deadline')
            ->whereDate('deadline', '<', now('Asia/Jakarta')->toDateString())
            ->update(['status' => 'Terlambat']);
    }
}