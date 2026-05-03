<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobVacancy extends Model
{
    protected $fillable = [
    'user_id',
    'posisi',
    'perusahaan',
    'deskripsi',
    'kontak',
    'status'
];

public function user()
{
    return $this->belongsTo(User::class);
}
}
