<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    protected $fillable = ['name', 'designation', 'batch', 'quote', 'photo_url', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
