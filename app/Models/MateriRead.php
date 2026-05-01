<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriRead extends Model
{
    protected $fillable = [
        'user_id',
        'materi_id',
        'read_at',
    ];
}
