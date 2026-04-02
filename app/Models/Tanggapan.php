<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    use HasFactory;

    // Nama tabel (jika Laravel tidak otomatis mendeteksi jamak)
    protected $table = 'tanggapans';

    // Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'pengaduan_id',
        'tg_tanggapan',
        'isi_tanggapan',
        'user_id'
    ];

    // Relasi ke Pengaduan
    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class, 'pengaduan_id');
    }

    // Relasi ke User (Petugas)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}