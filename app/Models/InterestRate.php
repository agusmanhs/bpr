<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterestRate extends Model
{
    protected $fillable = ['type', 'name', 'period', 'rate', 'description', 'is_active', 'order'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }
}

