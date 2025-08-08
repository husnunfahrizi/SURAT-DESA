<?php

// app/Models/PengajuanSurat.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengajuanSurat extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'judul_surat', 'isi', 'file'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
