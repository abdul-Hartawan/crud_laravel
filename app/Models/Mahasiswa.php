<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'nim',
        'nama',
        'email',
        'jenis_kelamin',
        'program_studi',
        'angkatan',
        'alamat',
    ];
}