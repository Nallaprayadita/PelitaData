<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materis'; // ← HARUS pakai 'materis'

    protected $fillable = [
        'judul',
        'kategori',
        'deskripsi',
        'gambar',
        'file',
        'link_video',
    ];
}
