<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Harga extends Model
{
    use HasFactory;

    protected $table = 'harga';

    protected $fillable = [
        'nama_paket',
        'slug',
        'deskripsi',
        'harga',
        'durasi_pengerjaan',
        'jumlah_revisi',
        'fitur_detail',
        'is_populer',
        'is_active',
        'urutan',
    ];

    protected $casts = [
        'fitur_detail'  => 'array',
        'harga'         => 'integer',
        'jumlah_revisi' => 'integer',
        'is_populer'    => 'boolean',
        'is_active'     => 'boolean',
        'urutan'        => 'integer',
    ];
}
