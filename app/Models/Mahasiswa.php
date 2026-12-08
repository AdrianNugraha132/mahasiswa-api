<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;
    protected $table = 'mahasiswa';

    // Pastikan Primary Key-nya sesuai dengan tabel
    protected $primaryKey = 'nim_mahasiswa';
    public $incrementing = false;
    protected $keyType = 'string';

    // Izinkan mass assignment untuk kolom-kolom ini
    protected $fillable = [
        'nim_mahasiswa',
        'nama_mahasiswa',
        'angkatan_mahasiswa',
        'kd_prodi',
    ];
}
