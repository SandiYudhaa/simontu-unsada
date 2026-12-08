<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';
    protected $fillable = ['user_id', 'nama', 'jabatan'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
