<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Materi;

class HasilQuiz extends Model
{
    use HasFactory;

    // Sesuaikan dengan nama tabel di database
    protected $table = 'hasil_quizzes';

    // Kolom yang bisa diisi
    protected $fillable = [
        'user_id',
        'materi_id',
        'nilai',
        'status'
    ];

    // Cast biar tipe datanya aman
    protected $casts = [
        'nilai' => 'integer',
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Materi
     */
    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }

    /**
     * Accessor status otomatis
     */
    public function getStatusLabelAttribute()
    {
        return $this->nilai >= 75 ? 'Lulus' : 'Tidak Lulus';
    }
}