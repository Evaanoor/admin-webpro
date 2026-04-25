<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    use HasFactory;

    protected $table = 'testimoni';

    protected $fillable = [
        'nama_klien',
        'jabatan_perusahaan',
        'foto_klien',
        'rating',
        'isi_testimoni',
        'is_active',
        'urutan',
    ];

    protected $casts = [
        'rating'    => 'integer',
        'is_active' => 'boolean',
        'urutan'    => 'integer',
    ];
}
