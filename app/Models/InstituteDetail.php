<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstituteDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'institute_id',
        'description',
        'established_date',
        'registration_number',
    ];

    protected function casts(): array
    {
        return [
            'established_date' => 'date',
        ];
    }

    public function institute(): BelongsTo
    {
        return $this->belongsTo(Institute::class);
    }
}
