<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'published_date',
        'attachment',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'published_date' => 'date',
            'is_active' => 'boolean',
        ];
    }
}
