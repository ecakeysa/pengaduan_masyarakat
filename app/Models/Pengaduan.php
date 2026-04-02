<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [
        'tg_pengaduan',
        'isi_laporan',
        'foto',
        'status',
        'user_id'
    ];

    // Casting agar tanggal otomatis jadi objek Carbon (mudah diformat)
    protected $casts = [
        'tg_pengaduan' => 'datetime',
    ];

    public function tanggapans()
    {
        return $this->hasMany(Tanggapan::class, 'pengaduan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function tanggapan()
    {
        // Satu pengaduan memiliki satu tanggapan (atau hasMany jika boleh berkali-kali)
        return $this->hasOne(Tanggapan::class, 'pengaduan_id');
    }
}