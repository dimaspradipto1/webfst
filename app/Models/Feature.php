<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $table = 'features';

    protected $fillable = [
        'icon',
        'judul',
        'deskripsi',
        'urutan',
        'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];
}
