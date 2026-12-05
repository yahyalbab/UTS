<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Biodata extends Model
{
    protected $fillable = [
        'user_id', 'nim', 'nama_lengkap', 'program_studi',
        'jenis_kelamin', 'tanggal_lahir', 'no_hp', 'alamat', 'foto',
    ];
}