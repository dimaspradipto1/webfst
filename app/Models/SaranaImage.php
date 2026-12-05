<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaranaImage extends Model
{
    protected $fillable = ['sarana_id', 'path', 'caption', 'urutan'];

    protected $casts = ['urutan' => 'integer'];

    public function sarana(): BelongsTo
    {
        return $this->belongsTo(Sarana::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/'.$this->path);
    }
}
