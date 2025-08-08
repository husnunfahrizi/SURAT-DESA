<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'nik',
        'alamat',
        'rt_rw',
    ];

    // Relasi ke User (setiap penduduk dimiliki oleh satu user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
