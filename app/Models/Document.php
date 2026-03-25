<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Document extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'category_id', 'media_id', 'title', 'subtitle', 'content',
        'slug', 'attachment', 'status', 'is_featured', 'published_at',
        'meta_title', 'meta_description', 'og_title', 'og_description', 'og_image', 'no_index',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'no_index' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function featuredImage()
    {
        return $this->belongsTo(Media::class, 'media_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getMetaTitleAttribute($value): string
    {
        return $value ?: $this->title;
    }
}
