<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['question', 'answer', 'category', 'is_active', 'order'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }
}

