<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['title', 'instructor', 'price', 'discount_price', 'thumbnail_url', 'starts_at', 'is_active'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'is_active' => 'boolean',
        ];
    }
}
