<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table = 'gallery';

    protected $fillable = ['title', 'description', 'image', 'category', 'is_active', 'order'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }
}

