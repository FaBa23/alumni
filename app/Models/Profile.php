<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
     protected $fillable = [
        'user_id',
        'status_karier',
        'instansi',
        'bidang_karier',
        'tahun_mulai',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
