<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    use HasFactory;

    protected $table = 'people'; // pastikan sesuai nama tabel kamu di migration

    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'foto',
        'waktu_terdeteksi',
    ];

    protected $casts = [
        'waktu_terdeteksi' => 'datetime',
    ];
}
