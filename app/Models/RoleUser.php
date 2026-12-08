<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleUser extends Model
{
    protected $fillable = ['user_id', 'role_id', 'satker_id'];

    public function user()   { return $this->belongsTo(User::class); }
    public function role()   { return $this->belongsTo(Role::class); }
    public function satker() { return $this->belongsTo(Satker::class); }
}