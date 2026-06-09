<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    protected $fillable = ['title', 'slug', 'excerpt', 'content', 'image', 'author', 'category', 'is_published', 'published_at', 'views'];

    protected $casts = ['published_at' => 'datetime', 'is_published' => 'boolean'];

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('published_at', 'desc');
    }

    public function getReadTimeAttribute()
    {
        $words = str_word_count(strip_tags($this->content));
        return ceil($words / 200);
    }

    public static function boot()
    {
        parent::boot();
        static::creating(function ($news) {
            if (!$news->slug) {
                $news->slug = Str::slug($news->title);
            }
        });
    }
}

