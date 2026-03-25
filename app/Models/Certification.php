<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    protected $fillable = [
        'media_id', 'title', 'subtitle', 'description', 'attachment',
        'order', 'is_active', 'meta_title', 'meta_description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function image()
    {
        return $this->belongsTo(Media::class, 'media_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
