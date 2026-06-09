<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['title', 'subtitle', 'description', 'button_text', 'button_url', 'image', 'is_active', 'order'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }
}

