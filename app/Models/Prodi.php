<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $table = 'prodis';

    protected $primaryKey = 'kd_prodi';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kd_prodi',
        'nama_prodi',
    ];
}
