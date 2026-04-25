<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanan';

    protected $fillable = [
        'nama_layanan',
        'slug',
        'ikon',
        'deskripsi_singkat',
        'deskripsi',
        'fitur_layanan',
        'is_active',
        'urutan',
    ];

    protected $casts = [
        'fitur_layanan' => 'array',
        'is_active'     => 'boolean',
        'urutan'        => 'integer',
    ];
}
